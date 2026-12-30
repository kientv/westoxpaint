<?php
defined('ABSPATH') || exit;

/** Admin Code Snippets (Appearance > Code Snippets) for Head / Body / Footer injection. */
add_action('admin_menu', function () {
    add_theme_page(
        'Code Snippets',
        'Code Snippets',
        'manage_options',
        'wx-snippets',
        'wx_snippets_render_page'
    );
});

add_action('admin_init', function () {
    register_setting('wx_snippets_group', 'wx_snippets', [
        'type'              => 'array',
        'default'           => ['head' => '', 'body' => '', 'footer' => ''],
        'sanitize_callback' => function ($input) {
            if (!current_user_can('manage_options') || !current_user_can('unfiltered_html')) {
                return get_option('wx_snippets', ['head' => '', 'body' => '', 'footer' => '']);
            }
            $input = is_array($input) ? $input : [];
            return [
                'head'   => isset($input['head'])   ? (string) $input['head']   : '',
                'body'   => isset($input['body'])   ? (string) $input['body']   : '',
                'footer' => isset($input['footer']) ? (string) $input['footer'] : '',
            ];
        },
    ]);
});

add_action('admin_enqueue_scripts', function ($hook) {
    if ($hook !== 'appearance_page_wx-snippets') return;
    $settings = wp_enqueue_code_editor(['type' => 'text/html']);
    if ($settings) {
        wp_add_inline_script('code-editor', sprintf(
            'jQuery(function($){ $(".wx-code-editor").each(function(){ wp.codeEditor.initialize(this, %s); }); });',
            wp_json_encode($settings)
        ));
        wp_add_inline_style('code-editor', '.wx-snippets-wrap .CodeMirror{border:1px solid #c3c4c7;border-radius:4px;min-height:180px;height:auto;}');
    }
});

function wx_snippets_render_page()
{
    if (!current_user_can('manage_options')) return;
    $opts = wp_parse_args((array) get_option('wx_snippets', []), ['head' => '', 'body' => '', 'footer' => '']);
    $can_edit = current_user_can('unfiltered_html');
?>
    <div class="wrap wx-snippets-wrap">
        <h1>Westox — Code Snippets</h1>
        <p class="description">Chèn mã HTML, CSS hoặc JavaScript vào <code>&lt;head&gt;</code>, ngay sau <code>&lt;body&gt;</code> hoặc trước <code>&lt;/body&gt;</code> ngoài giao diện người dùng. Với JavaScript, hãy bọc trong thẻ <code>&lt;script&gt;...&lt;/script&gt;</code>.</p>
        <?php if (!$can_edit) : ?>
            <div class="notice notice-warning">
                <p>Tài khoản của bạn không có quyền <code>unfiltered_html</code> nên không thể lưu mã script.</p>
            </div>
        <?php endif; ?>
        <?php settings_errors('wx_snippets'); ?>
        <form method="post" action="options.php">
            <?php settings_fields('wx_snippets_group'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="wx_snippet_head">Header (<code>&lt;head&gt;</code>)</label></th>
                    <td>
                        <textarea id="wx_snippet_head" name="wx_snippets[head]" rows="8" class="large-text code wx-code-editor" <?php disabled(!$can_edit); ?>><?php echo esc_textarea($opts['head']); ?></textarea>
                        <p class="description">Chèn trước thẻ <code>&lt;/head&gt;</code> (ví dụ: Google Analytics, Meta Pixel, GTM head, meta xác minh...).</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="wx_snippet_body">Body (đầu <code>&lt;body&gt;</code>)</label></th>
                    <td>
                        <textarea id="wx_snippet_body" name="wx_snippets[body]" rows="8" class="large-text code wx-code-editor" <?php disabled(!$can_edit); ?>><?php echo esc_textarea($opts['body']); ?></textarea>
                        <p class="description">Chèn ngay sau thẻ mở <code>&lt;body&gt;</code> (ví dụ: Google Tag Manager <code>&lt;noscript&gt;</code>).</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="wx_snippet_footer">Footer (cuối <code>&lt;body&gt;</code>)</label></th>
                    <td>
                        <textarea id="wx_snippet_footer" name="wx_snippets[footer]" rows="8" class="large-text code wx-code-editor" <?php disabled(!$can_edit); ?>><?php echo esc_textarea($opts['footer']); ?></textarea>
                        <p class="description">Chèn trước thẻ đóng <code>&lt;/body&gt;</code> (ví dụ: khung chat Zalo/Messenger, script tùy chỉnh...).</p>
                    </td>
                </tr>
            </table>
            <?php if ($can_edit) submit_button('Lưu Code Snippets'); ?>
        </form>
    </div>
<?php
}

function wx_snippet_output($key)
{
    if (is_admin()) return;
    $opts = get_option('wx_snippets', []);
    $code = isset($opts[$key]) ? trim((string) $opts[$key]) : '';
    if ($code !== '') {
        echo "\n" . $code . "\n";
    }
}

add_action('wp_head', function () {
    wx_snippet_output('head');
}, 99);
add_action('wp_body_open', function () {
    wx_snippet_output('body');
}, 1);
add_action('wp_footer', function () {
    wx_snippet_output('footer');
}, 99);
