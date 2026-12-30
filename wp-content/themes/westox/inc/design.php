<?php
defined('ABSPATH') || exit;

add_filter('woocommerce_sale_flash', function ($html, $post, $p) {
    $reg = (float) ($p->is_type('variable') ? $p->get_variation_regular_price('max') : $p->get_regular_price());
    $sale = (float) ($p->is_type('variable') ? $p->get_variation_sale_price('max') : $p->get_sale_price());
    return $reg > 0 && $sale > 0 ? '<span class="onsale">Giảm ' . round(100 - $sale / $reg * 100) . '%</span>' : $html;
}, 10, 3);

// Product cards: category, short description, attribute chips, quick view.
add_action('woocommerce_shop_loop_item_title', function () {
    echo '<small class="cat">' . wp_strip_all_tags(wc_get_product_category_list(get_the_ID())) . '</small>';
}, 5);
function wx_chips($p)
{
    echo '<div class="chips">';
    foreach ($p->get_attributes() as $a) if (!$a->get_variation()) echo '<span>' . esc_html($p->get_attribute($a->get_name())) . '</span>';
    echo '</div>';
}
add_action('woocommerce_after_shop_loop_item_title', function () {
    global $product;
    echo '<p class="desc">' . esc_html(wp_trim_words($product->get_short_description(), 18)) . '</p>';
    wx_chips($product);
}, 5);
add_action('woocommerce_after_shop_loop_item', function () {
    echo '<a class="button quick" href="' . esc_url(get_permalink()) . '">Xem nhanh</a> ';
}, 8);
add_filter('woocommerce_product_add_to_cart_text', function ($text, $product) {
    return $product->is_type('simple') ? 'Thêm vào giỏ' : 'Chọn tùy chọn';
}, 10, 2);
add_filter('woocommerce_product_single_add_to_cart_text', function () {
    return 'Thêm vào giỏ hàng';
});
add_filter('woocommerce_breadcrumb_defaults', function ($args) {
    $args['home'] = 'Trang chủ';
    return $args;
});
add_filter('gettext', function ($translated, $text, $domain) {
    if ($domain === 'woocommerce' && $text === 'Product') return 'Sản phẩm';
    return $translated;
}, 20, 3);

function wx_product_short_name($name)
{
    if (preg_match('/\b(WestColor(?:\.[A-Za-z]+)?|WestFlex(?:\.[A-Za-z]+)?|PC\s*Resin|PRI[\s-]*Primer|FC\s*M-?111PA|WX\s*-\s*[A-Z0-9-]+|CR\s*-\s*\d+|Hy-?Tech\s+(?:Roof\s+Coat|Incellcoat|[A-Za-z]+))\b/iu', $name, $m)) {
        return preg_replace('/\s*-\s*/', '-', trim($m[1]));
    }
    return rtrim(wp_trim_words($name, 4, ''), " \t\n\r\0\x0B-–—");
}

function wx_product_volume_label($name)
{
    if (preg_match('/(\d+(?:[.,]\d+)?)\s*(lít|lit|kg)/iu', $name, $m)) {
        $num = (float) str_replace(',', '.', $m[1]);
        $unit = mb_strtolower($m[2], 'UTF-8');
        $box = $num >= 15 ? 'thùng' : ($num >= 4 ? 'can' : 'lon');
        return "Giá tham khảo $box {$m[1]} $unit";
    }
    return 'Giá tham khảo';
}

function wx_product_finish_badge($name)
{
    if (preg_match('/(Siêu bóng|Bán bóng|Bóng vừa|Bóng mờ|Mờ mịn)/iu', $name, $m)) {
        return mb_strtoupper(mb_substr($m[1], 0, 1, 'UTF-8'), 'UTF-8') . mb_strtolower(mb_substr($m[1], 1, null, 'UTF-8'), 'UTF-8');
    }
    return '';
}

function wx_render_pcard($p)
{
    if (!$p || !is_a($p, 'WC_Product')) return;
    $id = $p->get_id();
    $name = $p->get_name();
    $terms = get_the_terms($id, 'product_cat');
    $cat = ($terms && !is_wp_error($terms)) ? $terms[0]->name : '';
    $short = wx_product_short_name($name);
    $finish = wx_product_finish_badge($name);
    $desc_raw = $p->get_short_description() ?: $name;
    $desc = wp_trim_words(wp_strip_all_tags(wx_undivi($desc_raw)), 18, '...');

    $reg = (float) ($p->is_type('variable') ? $p->get_variation_regular_price('max') : $p->get_regular_price());
    $sale = (float) ($p->is_type('variable') ? $p->get_variation_sale_price('max') : $p->get_sale_price());
    $pct = ($reg > 0 && $sale > 0 && $sale < $reg) ? round(100 - $sale / $reg * 100) : 0;

    $cur_price = $p->get_price();
    $cur_html = $cur_price !== '' ? number_format((float) $cur_price, 0, ',', '.') . ' VNĐ' : 'Liên hệ';
    $reg_html = ($pct > 0) ? number_format($reg, 0, ',', '.') . ' VNĐ' : '';

    $chips = [];
    foreach ($p->get_attributes() as $a) {
        if (!$a->get_variation()) {
            $val = trim((string) $p->get_attribute($a->get_name()));
            if ($val !== '') $chips[] = $val;
        }
    }
    $chips = array_slice($chips, 0, 4);
    $is_simple = $p->is_type('simple') && $p->is_purchasable() && $p->is_in_stock();
?>
    <article class="pcard">
        <div class="pcard-top">
            <?php if ($pct > 0) : ?><span class="pcard-badge pcard-sale">Giảm <?php echo (int) $pct; ?>%</span><?php endif; ?>
            <?php if ($finish) : ?><span class="pcard-badge pcard-finish"><?php echo esc_html($finish); ?></span><?php endif; ?>
            <a class="pcard-img" href="<?php echo esc_url($p->get_permalink()); ?>"><?php echo $p->get_image('medium'); ?></a>
        </div>
        <div class="pcard-body">
            <?php if ($cat) : ?><div class="pcard-cat"><?php echo esc_html($cat); ?></div><?php endif; ?>
            <h3 class="pcard-title"><a href="<?php echo esc_url($p->get_permalink()); ?>"><?php echo esc_html($short); ?></a></h3>
            <p class="pcard-desc"><?php echo esc_html($desc); ?></p>
            <?php if ($chips) : ?>
                <div class="pcard-chips"><?php foreach ($chips as $c) echo '<span>' . esc_html($c) . '</span>'; ?></div>
            <?php endif; ?>
        </div>
        <div class="pcard-foot">
            <div class="pcard-note"><?php echo esc_html(wx_product_volume_label($name)); ?></div>
            <div class="pcard-prices">
                <strong class="pcard-price"><?php echo esc_html($cur_html); ?></strong>
                <?php if ($reg_html) : ?><del class="pcard-old"><?php echo esc_html($reg_html); ?></del><?php endif; ?>
            </div>
            <div class="pcard-actions">
                <a class="pcard-btn pcard-quick" href="<?php echo esc_url($p->get_permalink()); ?>">Xem nhanh</a>
                <a class="pcard-btn pcard-add<?php echo $is_simple ? ' add_to_cart_button ajax_add_to_cart' : ''; ?>" href="<?php echo esc_url($is_simple ? $p->add_to_cart_url() : $p->get_permalink()); ?>" <?php if ($is_simple) : ?> data-product_id="<?php echo esc_attr($id); ?>" data-quantity="1" <?php endif; ?>>+ Thêm vào giỏ</a>
            </div>
        </div>
    </article>
<?php
}

// Reorder short description right below title (before Step 1).
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20);
add_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 8);

add_action('woocommerce_single_product_summary', function () {
    global $product;
    echo '<div class="sp-chips-row"><span class="sp-hot-badge">Bán chạy nhất</span>';
    wx_chips($product);
    echo '</div>';
}, 4);
add_action('woocommerce_single_product_summary', function () {
    global $product;
    echo '<hr class="sp-divider"><div class="sp-step-head sp-step-price"><strong>1. Chọn quy cách &amp; bảng giá tham khảo:</strong><span>Đã bao gồm VAT</span></div>';

    $cur_id = $product->get_id();
    $group_id = (int) get_post_meta($cur_id, 'linked_variation_id', true);
    $ids = $group_id ? (array) get_post_meta($group_id, 'linked_variation_products', true) : [];
    $items = [];
    foreach ($ids as $pid) {
        $lp = wc_get_product((int) $pid);
        if (!$lp || $lp->get_status() !== 'publish') continue;
        $lname = $lp->get_name();
        $num = 0;
        $label = '';
        if (preg_match('/(\d+(?:[.,]\d+)?)\s*(lít|lit|kg)/iu', $lname, $m)) {
            $num = (float) str_replace(',', '.', $m[1]);
            $unit = mb_strtolower($m[2], 'UTF-8') === 'kg' ? 'Kg' : 'Lít';
            $prefix = $num >= 18 ? 'Thùng' : 'Lon';
            $label = "$prefix {$m[1]} $unit";
        } else {
            $label = $lp->get_attribute('dung-tich') ?: $lname;
        }
        $items[] = ['product' => $lp, 'id' => (int) $pid, 'num' => $num, 'label' => $label];
    }
    if (count($items) >= 2) {
        usort($items, function ($a, $b) {
            return $a['num'] <=> $b['num'];
        });
        $max_num = max(array_column($items, 'num'));
        echo '<div class="sp-sizes sp-has-linked">';
        foreach ($items as $it) {
            $lp = $it['product'];
            $active = $it['id'] === $cur_id ? ' is-active' : '';
            $price = $lp->get_price();
            $reg = (float) $lp->get_regular_price();
            $sale = (float) $lp->get_sale_price();
            $cur_html = $price !== '' ? number_format((float) $price, 0, ',', '.') . ' VNĐ' : 'Liên hệ';
            $old_html = ($reg > 0 && $sale > 0 && $sale < $reg) ? number_format($reg, 0, ',', '.') . ' VNĐ' : '';
            $tag = '';
            if ($it['num'] > 0 && $it['num'] <= 0.5) $tag = '<span class="sp-size-note">Mẫu thử màu</span>';
            elseif ($max_num >= 15 && $it['num'] === $max_num) $tag = '<span class="sp-size-best">Tiết kiệm nhất</span>';
            printf(
                '<a class="sp-size-card%s" href="%s"><div class="sp-size-top"><strong>%s</strong>%s</div><div class="sp-size-prices"><span class="sp-size-cur">%s</span>%s</div></a>',
                $active,
                esc_url($lp->get_permalink()),
                esc_html($it['label']),
                $tag,
                esc_html($cur_html),
                $old_html ? '<del class="sp-size-old">' . esc_html($old_html) . '</del>' : ''
            );
        }
        echo '</div>';
    }
}, 9);
add_action('woocommerce_after_add_to_cart_button', function () {
    echo '<button type="submit" class="button alt wx-buy">Đặt mua ngay</button>';
});
add_filter('woocommerce_add_to_cart_redirect', function ($url) {
    return !empty($_POST['wx_buy']) ? wc_get_checkout_url() : $url;
});
add_action('woocommerce_single_product_summary', function () { ?>
    <div class="boxes">
        <div>
            <h4><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    <polyline points="9 12 11 14 15 10" />
                </svg>Quyền lợi bảo hành Westox</h4>
            <ul><?php wx_list('warranty'); ?></ul>
        </div>
        <div>
            <h4><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <rect x="1" y="3" width="15" height="13" />
                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8" />
                    <circle cx="5.5" cy="18.5" r="2.5" />
                    <circle cx="18.5" cy="18.5" r="2.5" />
                </svg>Giao hàng &amp; Hỗ trợ tư vấn</h4>
            <ul><?php wx_list('delivery'); ?></ul>
            <div class="box-contact"><?php wx_phones(); ?><div>Email: <?php echo esc_html(wx('email')); ?></div>
            </div>
        </div>
    </div><?php
        }, 45);

        // Stacked sections replace WooCommerce tabs.
        remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10);
        remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);
        remove_action('woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15);
        add_action('woocommerce_after_single_product_summary', function () {
            global $product;
            $features = [];
            foreach ($product->get_attributes() as $a) {
                if (!$a->get_variation()) {
                    $v = trim((string) $product->get_attribute($a->get_name()));
                    if ($v !== '') $features[] = $v;
                }
            }
            if (count($features) < 3) {
                $features = [
                    'Tuổi thọ màng sơn bền đẹp trên 12 năm',
                    'Bề mặt tinh tế, ít bám bụi, dễ lau chùi',
                    'Chống thấm nước & kháng kiềm hiệu quả',
                    'Chống rêu mốc & bền màu trước tia UV',
                    'Hệ thống 3.293 màu pha vi tính Westox',
                ];
            }
            echo '<div class="sections">';
            echo '<nav role="tablist" aria-label="Điều hướng chi tiết"><a class="sp-tab is-active" role="tab" aria-selected="true" href="#mo-ta">Mô tả sản phẩm</a><span>|</span><a class="sp-tab" role="tab" aria-selected="false" href="#tinh-nang">Tính năng chính &amp; nổi bật</a><span>|</span><a class="sp-tab" role="tab" aria-selected="false" href="#huong-dan">Hướng dẫn sử dụng</a><span>|</span><a class="sp-tab" role="tab" aria-selected="false" href="#faq">Câu hỏi thường gặp (FAQ)</a></nav>';

            echo '<section id="mo-ta" role="tabpanel" class="overview sp-panel is-active"><div class="overview-text"><h2>TỔNG QUAN</h2>';
            the_content();
            echo '</div><div class="overview-specs"><h3>Thông số kỹ thuật cốt lõi</h3>';
            wc_display_product_attributes($product);
            echo '</div></section>';

            echo '<section id="tinh-nang" role="tabpanel" class="sp-sec sp-panel"><h2>CÁC TÍNH NĂNG CHÍNH &amp; NỔI BẬT</h2><ul class="sp-features">';
            foreach (array_slice($features, 0, 5) as $f) {
                echo '<li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11 14 15 10"/></svg><span>' . esc_html($f) . '</span></li>';
            }
            echo '</ul></section>';

            echo '<section id="huong-dan" role="tabpanel" class="sp-sec sp-panel"><h2>HƯỚNG DẪN SỬ DỤNG &amp; THI CÔNG 5 BƯỚC</h2>';
            $custom = get_post_meta($product->get_id(), 'huong_dan', true);
            if ($custom) echo wp_kses_post(wpautop($custom));
            else {
                echo '<ol class="steps">';
                foreach (array_values(wx_lines('steps')) as $idx => $l) {
                    [$t, $d] = array_pad(explode('|', $l, 2), 2, '');
                    echo '<li><span class="step-num">Bước ' . ($idx + 1) . '</span><strong>' . esc_html($t) . '</strong><p>' . esc_html($d) . '</p></li>';
                }
                echo '</ol>';
            }
            echo '</section>';

            echo '<section id="faq" role="tabpanel" class="sp-sec sp-faq sp-panel"><h2>CÂU HỎI THƯỜNG GẶP (FAQ)</h2>';
            $faq_rows = array_filter(array_map('trim', preg_split('/\R/u', (string) get_post_meta($product->get_id(), 'faq', true))));
            if (!$faq_rows) {
                $faq_rows = [
                    '1. Nên chọn lon 0.5L, 1L, 5L hay thùng 18L?|Chọn 0.5 Lít hoặc 1 Lít nếu bạn muốn thử màu thực tế hoặc dặm vá chi tiết nhỏ. Chọn 5 Lít cho hạng mục vừa, và chọn Thùng 18 Lít để tối ưu chi phí cho nhà phố, biệt thự hoặc diện tích lớn.',
                    '2. 1 thùng 18 Lít sơn được bao nhiêu mét vuông?|Tùy bề mặt tường và tay nghề thợ, định mức tham khảo khoảng 0,09 – 0,12 kg/m²/lớp (tương đương khoảng 80 – 100 m² cho 2 lớp hoàn thiện).',
                    '3. Có cần dùng sơn lót trước khi sơn phủ không?|Nên thi công 1–2 lớp sơn lót kháng kiềm Westox trước khi sơn phủ để tăng độ bám dính, ngăn kiềm hóa và giúp màu sơn lên chuẩn đều.',
                    '4. Sau khi bấm đặt mua hoặc thay đổi số lượng/màu sắc, giỏ hàng cập nhật thế nào?|Mỗi sản phẩm kèm mã màu đã chọn được lưu riêng trong giỏ hàng; bạn có thể kiểm tra ngay ở mục Tóm tắt giỏ hàng hoặc nhấn Thanh toán để hoàn tất đơn hàng.',
                ];
            }
            foreach (array_values($faq_rows) as $i => $row) {
                [$q, $a] = array_pad(explode('|', $row, 2), 2, '');
                if (trim($q)) echo '<details' . ($i === 0 ? ' open' : '') . '><summary>' . esc_html($q) . '</summary><p>' . esc_html($a) . '</p></details>';
            }
            echo '</section></div>';
        }, 10);

        // Handle inline quantity updates from the mini cart summary on single product page.
        add_action('template_redirect', function () {
            if (empty($_POST['wx_mini_update']) || !function_exists('WC') || !WC()->cart) return;
            if (empty($_POST['wx_mini_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wx_mini_nonce'])), 'wx_mini_update')) return;
            if (!empty($_POST['wx_qty']) && is_array($_POST['wx_qty'])) {
                foreach ($_POST['wx_qty'] as $key => $qty) {
                    $k = sanitize_text_field($key);
                    if (isset(WC()->cart->cart_contents[$k])) {
                        WC()->cart->set_quantity($k, max(0, (int) $qty), false);
                    }
                }
                WC()->cart->calculate_totals();
            }
            wp_safe_redirect(wp_get_referer() ?: get_permalink());
            exit;
        });

        // Selected-items summary under the add to cart form (live WooCommerce cart).
        add_action('woocommerce_single_product_summary', function () {
            if (!WC()->cart || WC()->cart->is_empty()) return;
            echo '<form method="post" class="mini">' . wp_nonce_field('wx_mini_update', 'wx_mini_nonce', true, false);
            echo '<div class="mini-head"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg><strong>Tóm tắt giỏ hàng đã chọn</strong></div><ul>';
            foreach (WC()->cart->get_cart() as $key => $item) {
                $pname = $item['data']->get_name();
                $color = !empty($item['wx_color']) ? $item['wx_color'] : 'Màu trắng (White)';
                $hex = !empty($item['wx_hex']) ? $item['wx_hex'] : (function_exists('wx_find_info') ? wx_find_info($color)['hex'] : '#ffffff');
                $short_label = preg_match('/(\d+(?:[.,]\d+)?)\s*(lít|lit|kg)/iu', $pname, $m)
                    ? (((float) str_replace(',', '.', $m[1]) >= 18 ? 'Thùng ' : 'Lon ') . $m[1] . ' ' . (mb_strtolower($m[2], 'UTF-8') === 'kg' ? 'Kg' : 'Lít'))
                    : wx_product_short_name($pname);
                echo '<li>'
                    . '<span class="mini-swatch" style="background:' . esc_attr($hex) . '" title="' . esc_attr($color) . '"></span>'
                    . '<span class="mini-name">' . esc_html($short_label) . ' — Màu: <strong>' . esc_html($color) . '</strong></span>'
                    . '<label class="mini-qty">SL <input type="number" name="wx_qty[' . esc_attr($key) . ']" value="' . (int) $item['quantity'] . '" min="0" step="1"></label>'
                    . '<strong class="mini-sub">' . wp_kses_post(WC()->cart->get_product_subtotal($item['data'], $item['quantity'])) . '</strong>'
                    . '<a class="mini-del" href="' . esc_url(wc_get_cart_remove_url($key)) . '" aria-label="Xóa">×</a></li>';
            }
            echo '</ul><div class="mini-foot"><span>Tổng tạm tính: <strong>' . wp_kses_post(WC()->cart->get_cart_subtotal()) . '</strong></span><div class="mini-btns"><button type="submit" name="wx_mini_update" value="1" class="button mini-upd">Cập nhật giỏ hàng</button><a class="button mini-pay" href="' . esc_url(wc_get_checkout_url()) . '">Thanh toán →</a></div></div></form>';
        }, 40);

        // Product video from the "video_url" custom field or theme default.
        add_action('woocommerce_before_single_product_summary', function () {
            $url = trim((string) (get_post_meta(get_the_ID(), 'video_url', true) ?: wx('product_video')));
            if (!$url) return;
            if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/))([A-Za-z0-9_-]{11})/', $url, $m)) {
                printf(
                    '<div class="video"><iframe src="https://www.youtube.com/embed/%s?rel=0" title="Video giới thiệu Sơn Westox" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>',
                    esc_attr($m[1])
                );
            } else {
                $embed = wp_oembed_get(esc_url($url));
                if ($embed) echo '<div class="video">' . $embed . '</div>';
            }
        }, 25);
