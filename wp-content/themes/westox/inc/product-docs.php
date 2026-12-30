<?php
defined('ABSPATH') || exit;

/** Product TDS / MSDS Documents Meta Box (WP Media Uploader) + Frontend buttons. */
function wx_get_product_docs($post_id) {
    $tds  = trim((string) get_post_meta($post_id, 'tds_url', true));
    $msds = trim((string) get_post_meta($post_id, 'msds_url', true));
    if ($tds === '' && function_exists('wx'))  $tds  = trim((string) wx('tds_url'));
    if ($msds === '' && function_exists('wx')) $msds = trim((string) wx('msds_url'));
    return ['tds' => $tds, 'msds' => $msds];
}

add_action('add_meta_boxes', function () {
    add_meta_box(
        'wx_product_docs',
        'Tài liệu sản phẩm (TDS / MSDS)',
        'wx_product_docs_metabox',
        'product',
        'normal',
        'high'
    );
});

add_action('admin_enqueue_scripts', function ($hook) {
    if (!in_array($hook, ['post.php', 'post-new.php'], true)) return;
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'product') return;
    wp_enqueue_media();
});

function wx_product_docs_metabox($post) {
    wp_nonce_field('wx_save_product_docs', 'wx_docs_nonce');
    $tds  = trim((string) get_post_meta($post->ID, 'tds_url', true));
    $msds = trim((string) get_post_meta($post->ID, 'msds_url', true));
    ?>
    <style>
        .wx-doc-row{display:flex;align-items:center;gap:8px;margin-bottom:12px;flex-wrap:wrap}
        .wx-doc-row label{min-width:190px;font-weight:600}
        .wx-doc-row input[type="url"]{flex:1;min-width:260px}
    </style>
    <div class="wx-doc-row">
        <label for="wx_tds_url">Tài liệu kỹ thuật (TDS)</label>
        <input type="url" id="wx_tds_url" name="wx_tds_url" value="<?php echo esc_attr($tds); ?>" placeholder="Chọn hoặc tải file từ Media Library, hoặc dán URL...">
        <button type="button" class="button button-secondary wx-doc-pick" data-target="#wx_tds_url" data-title="Chọn / Tải tài liệu TDS">Chọn / Tải file</button>
        <button type="button" class="button wx-doc-clear" data-target="#wx_tds_url">Xóa</button>
    </div>
    <div class="wx-doc-row">
        <label for="wx_msds_url">Dữ liệu an toàn (MSDS)</label>
        <input type="url" id="wx_msds_url" name="wx_msds_url" value="<?php echo esc_attr($msds); ?>" placeholder="Chọn hoặc tải file từ Media Library, hoặc dán URL...">
        <button type="button" class="button button-secondary wx-doc-pick" data-target="#wx_msds_url" data-title="Chọn / Tải tài liệu MSDS">Chọn / Tải file</button>
        <button type="button" class="button wx-doc-clear" data-target="#wx_msds_url">Xóa</button>
    </div>
    <p class="description">Tải file (PDF, DOC...) hoặc chọn file có sẵn trong Thư viện Media của WordPress. Để trống nếu không hiển thị nút tài liệu.</p>
    <script>
    jQuery(function($){
        $('.wx-doc-pick').on('click', function(e){
            e.preventDefault();
            var target = $($(this).data('target'));
            var frame = wp.media({
                title: $(this).data('title') || 'Chọn tài liệu',
                button: { text: 'Sử dụng file này' },
                multiple: false
            });
            frame.on('select', function(){
                var att = frame.state().get('selection').first().toJSON();
                if (att && att.url) target.val(att.url).trigger('change');
            });
            frame.open();
        });
        $('.wx-doc-clear').on('click', function(e){
            e.preventDefault();
            $($(this).data('target')).val('').trigger('change');
        });
    });
    </script>
    <?php
}

add_action('save_post_product', function ($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (empty($_POST['wx_docs_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wx_docs_nonce'])), 'wx_save_product_docs')) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $tds  = isset($_POST['wx_tds_url'])  ? esc_url_raw(trim(wp_unslash($_POST['wx_tds_url'])))  : '';
    $msds = isset($_POST['wx_msds_url']) ? esc_url_raw(trim(wp_unslash($_POST['wx_msds_url']))) : '';

    if ($tds !== '') update_post_meta($post_id, 'tds_url', $tds); else delete_post_meta($post_id, 'tds_url');
    if ($msds !== '') update_post_meta($post_id, 'msds_url', $msds); else delete_post_meta($post_id, 'msds_url');
});

add_action('woocommerce_before_single_product_summary', function () {
    $docs = wx_get_product_docs(get_the_ID());
    $tds_label  = trim((string) wx('tds_label'))  ?: 'Tài liệu kỹ thuật (TDS)';
    $msds_label = trim((string) wx('msds_label')) ?: 'Dữ liệu an toàn (MSDS)';
    $ico = '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 10.6 2.3-2.3 1.4 1.4-4.7 4.7-4.7-4.7 1.4-1.4 2.3 2.3V7h2z"/></svg>';
    $btns = '';
    if ($docs['tds'])  $btns .= sprintf('<a class="sp-doc-btn sp-doc-tds" href="%s" target="_blank" rel="noopener"><span>%s</span>%s</a>', esc_url($docs['tds']), esc_html($tds_label), $ico);
    if ($docs['msds']) $btns .= sprintf('<a class="sp-doc-btn sp-doc-msds" href="%s" target="_blank" rel="noopener"><span>%s</span>%s</a>', esc_url($docs['msds']), esc_html($msds_label), $ico);
    if ($btns) echo '<div class="sp-docs">' . $btns . '</div>';
}, 24);
