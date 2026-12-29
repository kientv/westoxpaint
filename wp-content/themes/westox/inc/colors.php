<?php
defined('ABSPATH') || exit;

/** Colours are read only from this theme: assets/colors/. */
function wx_read_json($path) {
    return is_readable($path) ? (array) json_decode(preg_replace('/^\xEF\xBB\xBF/', '', file_get_contents($path)), true) : [];
}
function wx_add(&$out, $group, $rows, $hex_key, $name_key, $code_key) {
    foreach ((array) $rows as $c) {
        $hex = '#' . ltrim($c[$hex_key] ?? '', '#');
        if (preg_match('/^#?rgb\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)\s*\)$/i', $hex, $m)) $hex = sprintf('#%02X%02X%02X', $m[1], $m[2], $m[3]);
        if (preg_match('/^#[0-9a-f]{6}$/i', $hex)) $out[$group][$c[$code_key] . $c[$name_key]] = [$hex, $c[$name_key], $c[$code_key]];
    }
}
function wx_palettes() {
    static $cache = null;
    if ($cache !== null) return $cache;
    $dir = __DIR__ . '/../assets/colors/';
    $js = is_readable($dir . 'color-filter.js') ? file_get_contents($dir . 'color-filter.js') : '';
    // Tab order follows the design. palette5 repeats palette2, so it is skipped.
    $labels = ['palette1' => 'Thường dùng', 'palette3' => 'Classic', 'palette7' => 'Color Preview', 'palette4' => 'Historical', 'palette6' => 'Off White', 'palette2' => 'Color Stories'];
    $out = [];
    preg_match_all("/'(palette\d+)'\s*:\s*(\[[^\]]*\])/u", $js, $m, PREG_SET_ORDER);
    $found = array_column($m, 2, 1);
    foreach ($labels as $key => $label) if (isset($found[$key])) wx_add($out, $label, json_decode($found[$key], true), 'id', 'name', 'code');
    foreach (wx_read_json($dir . 'colors.json') as $g) {
        wx_add($out, $g['Name'], wx_read_json($dir . basename($g['file_name'])), 'COLOR_CODE', 'COLOR_NAME', 'COLOR_CODE_NAME');
    }
    return $cache = array_map('array_values', $out);
}
// Every product gets the picker except those tagged khong-pha-mau.
function wx_tintable($id) { return !has_term('khong-pha-mau', 'product_tag', $id); }

add_action('woocommerce_before_add_to_cart_button', function () {
    if (!wx_tintable(get_the_ID()) || !wx_palettes()) return;
    wp_enqueue_script('wx-picker', get_theme_file_uri('assets/picker.js'), [], '1.6.0', true);
    wp_localize_script('wx-picker', 'wxPalettes', wx_palettes()); ?>
    <div class="wx-pick">
      <div class="sp-step-head"><strong>2. Chọn màu sơn (Bộ sưu tập 3.293 màu Westox):</strong></div>
      <div class="wx-now"><span class="wx-chip" style="background:#fff"></span><span class="wx-now-txt">Màu đang chọn: <strong class="wx-label">Màu trắng (White)</strong></span><div class="wx-color-search"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg><input type="search" placeholder="Tìm mã màu (VD: OC-61, HC-16)" aria-label="Tìm mã màu"></div></div>
      <select aria-label="Bộ màu" hidden></select><div class="wx-tabs"></div>
      <div class="wx-grid"></div>
      <input type="hidden" name="wx_color" value="white">
    </div>
    <div class="sp-step-head sp-step-buy"><strong>3. Số lượng &amp; Đặt mua:</strong></div><?php
});
// Look the code up server-side so the client cannot submit arbitrary names.
function wx_find_info($code) {
    foreach (wx_palettes() as $list) {
        foreach ($list as $c) {
            if ("$c[2]|$c[1]" === $code || "$c[1] ($c[2])" === $code) {
                return ['label' => "$c[1] ($c[2])", 'hex' => $c[0]];
            }
        }
    }
    return ['label' => 'Màu trắng (White)', 'hex' => '#ffffff'];
}
function wx_find($code) { return wx_find_info($code)['label']; }
add_filter('woocommerce_add_cart_item_data', function ($data, $id) {
    if (wx_tintable($id)) {
        $raw = isset($_POST['wx_color']) ? sanitize_text_field(wp_unslash($_POST['wx_color'])) : 'white';
        $info = wx_find_info($raw);
        $data['wx_color'] = $info['label'];
        $data['wx_hex'] = $info['hex'];
    }
    return $data;
}, 10, 2);
add_filter('woocommerce_get_item_data', function ($rows, $item) {
    if (!empty($item['wx_color'])) {
        $hex = !empty($item['wx_hex']) ? $item['wx_hex'] : wx_find_info($item['wx_color'])['hex'];
        $rows[] = [
            'key'     => 'Màu',
            'value'   => $item['wx_color'],
            'display' => '<span class="wx-cart-color"><span class="wx-cart-swatch" style="background:' . esc_attr($hex) . '"></span><span>' . esc_html($item['wx_color']) . '</span></span>',
        ];
    }
    return $rows;
}, 10, 2);
add_action('woocommerce_checkout_create_order_line_item', function ($line, $key, $values) {
    if (!empty($values['wx_color'])) $line->add_meta_data('Màu', $values['wx_color']);
}, 10, 3);
add_action('woocommerce_before_single_product_summary', function () {
    if (!wx_tintable(get_the_ID()) || !wx_palettes()) return;
    $finish = function_exists('wx_product_finish_badge') ? wx_product_finish_badge(get_the_title()) : '';
    echo '<div class="wx-preview"><span class="wx-chip" style="background:#fff"></span><div class="wx-preview-txt"><span>Màu tường mô phỏng:</span><strong>Màu trắng (White)</strong></div>'
        . ($finish ? '<span class="wx-preview-badge">' . esc_html($finish) . '</span>' : '')
        . '</div>';
}, 22);
