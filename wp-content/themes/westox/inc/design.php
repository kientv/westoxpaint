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
function wx_chips($p) {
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

function wx_product_short_name($name) {
    if (preg_match('/\b(WestColor(?:\.[A-Za-z]+)?|WestFlex(?:\.[A-Za-z]+)?|PC\s*Resin|PRI[\s-]*Primer|FC\s*M-?111PA|WX\s*-\s*[A-Z0-9-]+|CR\s*-\s*\d+|Hy-?Tech\s+(?:Roof\s+Coat|Incellcoat|[A-Za-z]+))\b/iu', $name, $m)) {
        return preg_replace('/\s*-\s*/', '-', trim($m[1]));
    }
    return wp_trim_words($name, 4, '');
}

function wx_product_volume_label($name) {
    if (preg_match('/(\d+(?:[.,]\d+)?)\s*(lít|lit|kg)/iu', $name, $m)) {
        $num = (float) str_replace(',', '.', $m[1]);
        $unit = mb_strtolower($m[2], 'UTF-8');
        $box = $num >= 15 ? 'thùng' : ($num >= 4 ? 'can' : 'lon');
        return "Giá tham khảo $box {$m[1]} $unit";
    }
    return 'Giá tham khảo';
}

function wx_product_finish_badge($name) {
    if (preg_match('/(Siêu bóng|Bán bóng|Bóng vừa|Bóng mờ|Mờ mịn)/iu', $name, $m)) {
        return mb_strtoupper(mb_substr($m[1], 0, 1, 'UTF-8'), 'UTF-8') . mb_strtolower(mb_substr($m[1], 1, null, 'UTF-8'), 'UTF-8');
    }
    return '';
}

function wx_render_pcard($p) {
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
        <a class="pcard-img" href="<?php echo esc_url($p->get_permalink()); ?>"><?php echo $p->get_image('woocommerce_thumbnail'); ?></a>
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
          <a class="pcard-btn pcard-add<?php echo $is_simple ? ' add_to_cart_button ajax_add_to_cart' : ''; ?>" href="<?php echo esc_url($is_simple ? $p->add_to_cart_url() : $p->get_permalink()); ?>"<?php if ($is_simple) : ?> data-product_id="<?php echo esc_attr($id); ?>" data-quantity="1"<?php endif; ?>>+ Thêm vào giỏ</a>
        </div>
      </div>
    </article>
    <?php
}

add_action('woocommerce_single_product_summary', function () { global $product; wx_chips($product); }, 4);
add_action('woocommerce_after_add_to_cart_button', function () {
    echo '<button type="submit" class="button alt wx-buy">Đặt mua ngay</button>';
});
add_filter('woocommerce_add_to_cart_redirect', function ($url) {
    return !empty($_POST['wx_buy']) ? wc_get_checkout_url() : $url;
});
add_action('woocommerce_single_product_summary', function () { ?>
    <div class="boxes"><div><strong>Quyền lợi bảo hành Westox</strong><ul><?php wx_list('warranty'); ?></ul></div>
    <div><strong>Giao hàng &amp; hỗ trợ tư vấn</strong><ul><?php wx_list('delivery'); ?></ul><?php wx_phones(); ?></div></div><?php
}, 45);

// Stacked sections replace WooCommerce tabs.
remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10);
add_action('woocommerce_after_single_product_summary', function () {
    global $product;
    echo '<div class="sections"><nav><a href="#mo-ta">Mô tả sản phẩm</a><a href="#huong-dan">Hướng dẫn sử dụng</a><a href="#faq">Câu hỏi thường gặp</a></nav>';
    echo '<section id="mo-ta" class="overview"><div><h2>Tổng quan</h2>';
    the_content();
    echo '</div><div><h3>Thông số kỹ thuật cốt lõi</h3>';
    wc_display_product_attributes($product);
    echo '</div></section><section id="huong-dan"><h2>Hướng dẫn thi công 5 bước</h2>';
    $custom = get_post_meta($product->get_id(), 'huong_dan', true);
    if ($custom) echo wp_kses_post(wpautop($custom));
    else {
        echo '<ol class="steps">';
        foreach (wx_lines('steps') as $l) {
            [$t, $d] = array_pad(explode('|', $l, 2), 2, '');
            echo '<li><strong>' . esc_html($t) . '</strong><p>' . esc_html($d) . '</p></li>';
        }
        echo '</ol>';
    }
    echo '</section><section id="faq"><h2>Câu hỏi thường gặp</h2>';
    // Custom field "faq": one "Question | Answer" per line.
    foreach (preg_split('/\R/u', (string) get_post_meta($product->get_id(), 'faq', true)) as $row) {
        [$q, $a] = array_pad(explode('|', $row, 2), 2, '');
        if (trim($q)) echo '<details><summary>' . esc_html($q) . '</summary><p>' . esc_html($a) . '</p></details>';
    }
    echo '</section></div>';
}, 10);

// Selected-items summary under the add to cart form (live WooCommerce cart).
add_action('woocommerce_single_product_summary', function () {
    if (!WC()->cart || WC()->cart->is_empty()) return;
    echo '<div class="mini"><strong>Tóm tắt giỏ hàng đã chọn</strong><ul>';
    foreach (WC()->cart->get_cart() as $key => $item) {
        echo '<li>' . esc_html($item['data']->get_name()) . wc_get_formatted_cart_item_data($item) . ' × ' . (int) $item['quantity']
            . ' — ' . wp_kses_post(WC()->cart->get_product_subtotal($item['data'], $item['quantity']))
            . ' <a href="' . esc_url(wc_get_cart_remove_url($key)) . '" aria-label="Xóa">×</a></li>';
    }
    echo '</ul><p>Tổng tạm tính: ' . wp_kses_post(WC()->cart->get_cart_subtotal()) . '</p><a class="button" href="' . esc_url(wc_get_cart_url()) . '">Cập nhật giỏ hàng</a> <a class="button" href="' . esc_url(wc_get_checkout_url()) . '">Thanh toán</a></div>';
}, 40);

// Product video from the "video_url" custom field.
add_action('woocommerce_before_single_product_summary', function () {
    $url = get_post_meta(get_the_ID(), 'video_url', true);
    if ($url) echo '<div class="video">' . wp_oembed_get(esc_url($url)) . '</div>';
}, 25);
