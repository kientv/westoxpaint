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
add_action('init', function () {
    $mo = WP_LANG_DIR . '/plugins/woocommerce-vi.mo';
    if (is_readable($mo)) load_textdomain('woocommerce', $mo);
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
add_action('woocommerce_before_single_product_summary', function () {
    $id = get_the_ID();
    $tds = get_post_meta($id, 'tds_url', true);
    $msds = get_post_meta($id, 'msds_url', true);
    if (!$tds || !$msds) {
        $content = (string) get_post_field('post_content', $id);
        if (preg_match_all('/<a[^>]+href="([^"]+)"[^>]*>(.*?)<\/a>/is', $content, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $txt = wp_strip_all_tags($m[2]);
                if (!$tds && stripos($txt, 'TDS') !== false) $tds = $m[1];
                if (!$msds && stripos($txt, 'MSDS') !== false) $msds = $m[1];
            }
        }
    }
    $ico = '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 10.6 2.3-2.3 1.4 1.4-4.7 4.7-4.7-4.7 1.4-1.4 2.3 2.3V7h2z"/></svg>';
    $btns = '';
    if ($tds) $btns .= sprintf('<a class="sp-doc-btn sp-doc-tds" href="%s" target="_blank" rel="noopener"><span>Tài liệu kỹ thuật (TDS)</span>%s</a>', esc_url($tds), $ico);
    if ($msds) $btns .= sprintf('<a class="sp-doc-btn sp-doc-msds" href="%s" target="_blank" rel="noopener"><span>Dữ liệu an toàn (MSDS)</span>%s</a>', esc_url($msds), $ico);
    if ($btns) echo '<div class="sp-docs">' . $btns . '</div>';
}, 24);
