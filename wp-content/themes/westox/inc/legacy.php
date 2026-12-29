<?php
defined('ABSPATH') || exit;

// Old content was built with Divi: hide its shortcodes at display time (the database is not modified).
function wx_undivi($html) {
    $html = (string) $html;
    if (strpos($html, '[et_pb_') !== false) {
        $html = preg_replace('/\[et_pb_image[^\]]*?\ssrc="([^"]+)"[^\]]*\]/', '<img src="$1" alt="">', $html);
        $html = preg_replace('/\[et_pb_text[^\]]*?\slink_option_url="([^"]+)"[^\]]*\](.*?)\[\/et_pb_text\]/is', '<a href="$1" target="_blank" rel="noopener">$2</a>', $html);
        $html = preg_replace('/\[\/?et_pb_[^\]]*\]/', '', $html);
    }
    // Replace broken "?" from legacy DB emoji encoding (utf8 vs utf8mb4).
    $html = preg_replace('/(>\s*)\?+(?:\s|&nbsp;|&#160;)*(Dữ liệu an toàn|Tài liệu kỹ thuật)/u', '$1📄 $2', $html);
    $html = preg_replace('/<(strong|b|span)[^>]*>(?:\s|&nbsp;|&#160;)*\?+(?:\s|&nbsp;|&#160;)*<\/\1>/iu', '', $html);
    return preg_replace('/((?:^|<(?:h[1-6]|p|li|a|strong|b|span|div)[^>]*>)(?:\s|&nbsp;|&#160;)*)\?+(?:\s|&nbsp;|&#160;)+(?=\S)/imu', '$1', $html);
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
