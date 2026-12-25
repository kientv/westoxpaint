<?php
defined('ABSPATH') || exit;
require __DIR__ . '/inc/colors.php';
require __DIR__ . '/inc/design.php';
require __DIR__ . '/inc/options.php';
require __DIR__ . '/inc/legacy.php';

add_action('after_setup_theme', function () {
    foreach (['title-tag', 'post-thumbnails', 'woocommerce', 'wc-product-gallery-slider', 'custom-logo'] as $f) add_theme_support($f);
    register_nav_menus(['main' => 'Menu chính', 'policy' => 'Chính sách & Hỗ trợ']);
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('wx-font', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap', [], null);
    wp_enqueue_style('westox', get_stylesheet_uri(), [], '1.6.9');
    wp_enqueue_script('wx-ui', get_theme_file_uri('assets/ui.js'), ['jquery'], '1.6.9', true);
});
add_filter('template_include', function ($template) {
    if (is_front_page()) {
        $front = locate_template('front-page.php');
        if ($front) return $front;
    }
    return $template;
}, 99);
add_filter('woocommerce_add_to_cart_fragments', function ($fragments) {
    $count = function_exists('WC') && WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0;
    $fragments['span.wx-cart-count'] = '<span class="wx-cart-count">' . $count . '</span>';
    return $fragments;
});
add_action('woocommerce_single_product_summary', function () {
    foreach (['tds_url' => 'Tài liệu kỹ thuật (TDS)', 'msds_url' => 'Dữ liệu an toàn (MSDS)'] as $k => $l) {
        $u = get_post_meta(get_the_ID(), $k, true);
        if ($u) printf('<a class="btn alt" href="%s" target="_blank" rel="noopener">%s</a> ', esc_url($u), esc_html($l));
    }
}, 35);
