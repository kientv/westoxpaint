<?php
defined('ABSPATH') || exit;

// Old content was built with Divi: hide its shortcodes at display time (the database is not modified).
function wx_undivi($html) {
    if (strpos((string) $html, '[et_pb_') === false) return $html;
    $html = preg_replace('/\[et_pb_image[^\]]*?\ssrc="([^"]+)"[^\]]*\]/', '<img src="$1" alt="">', $html);
    return preg_replace('/\[\/?et_pb_[^\]]*\]/', '', $html);
}
foreach (['the_content', 'get_the_excerpt', 'woocommerce_short_description', 'woocommerce_product_get_short_description', 'term_description'] as $hook) {
    add_filter($hook, 'wx_undivi', 5);
}
function wx_img($name) { return get_theme_file_uri("assets/img/$name.webp"); }
// Design photo when a product has no image in the media library (matched by slug).
add_filter('woocommerce_product_get_image', function ($html, $product) {
    if ($product->get_image_id()) return $html;
    foreach (glob(get_theme_file_path('assets/img/products/*.webp')) as $f) {
        $key = basename($f, '.webp');
        if (strpos($product->get_slug(), $key) !== false) return '<img src="' . esc_url(wx_img("products/$key")) . '" alt="' . esc_attr($product->get_name()) . '">';
    }
    return $html;
}, 10, 2);
