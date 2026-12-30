<?php
defined('ABSPATH') || exit;
require __DIR__ . '/inc/colors.php';
require __DIR__ . '/inc/design.php';
require __DIR__ . '/inc/options.php';
require __DIR__ . '/inc/snippets.php';
require __DIR__ . '/inc/search.php';
require __DIR__ . '/inc/product-docs.php';
require __DIR__ . '/inc/legacy.php';

add_action('after_setup_theme', function () {
    foreach (['title-tag', 'post-thumbnails', 'woocommerce', 'wc-product-gallery-slider', 'custom-logo'] as $f) add_theme_support($f);
    register_nav_menus(['main' => 'Menu chính', 'policy' => 'Chính sách & Hỗ trợ']);
});
add_action('init', function () {
    $mo = WP_LANG_DIR . '/plugins/woocommerce-vi.mo';
    if (is_readable($mo)) load_textdomain('woocommerce', $mo);
    add_rewrite_rule('^san-pham/page/([0-9]+)/?$', 'index.php?pagename=san-pham&paged=$matches[1]', 'top');
    if (get_option('wx_rewrite_ver') !== '1') {
        flush_rewrite_rules(false);
        update_option('wx_rewrite_ver', '1');
    }
}, 20);
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('wx-font', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap', [], null);
    wp_enqueue_style('westox', get_stylesheet_uri(), [], '1.6.10');
    wp_enqueue_script('wx-ui', get_theme_file_uri('assets/ui.js'), ['jquery'], '1.6.10', true);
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
add_filter('the_title', function ($title, $id = 0) {
    if (!is_admin() && function_exists('wc_get_page_id') && (int) $id === (int) wc_get_page_id('checkout') && strcasecmp(trim($title), 'Checkout') === 0) {
        return 'Thanh toán';
    }
    return $title;
}, 10, 2);
add_filter('document_title_parts', function ($parts) {
    if (function_exists('is_checkout') && is_checkout() && !is_wc_endpoint_url() && isset($parts['title']) && strcasecmp(trim($parts['title']), 'Checkout') === 0) {
        $parts['title'] = 'Thanh toán';
    }
    return $parts;
});
