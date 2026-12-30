<?php
defined('ABSPATH') || exit;

/** Editable site content (Appearance > Customize > Westox). Defaults follow the design. */
function wx_fields()
{
    return [
        'topbar' => ['Thanh trên cùng', 'Tùy chọn 3.293 màu sơn Bắc Mỹ · Pha màu vi tính chính xác · Giao hàng nhanh toàn quốc'],
        'hotlines' => ['Hotline (Khu vực|Số)', "Hà Nội|0397.696.252\nĐà Nẵng|0905.937.259\nTP.HCM|0977.348.644"],
        'email' => ['Email', 'sale@westoxpaint.com'],
        'company' => ['Tên công ty', 'CÔNG TY TNHH SƠN WESTOX'],
        'company_info' => ['MST, trụ sở', "MST: 0110322232\nTrụ sở: Phòng 101, Ngõ 80, Phố Hoàng Đạo Thành, Kim Giang, Thanh Xuân, Hà Nội."],
        'addresses' => ['Địa chỉ trang liên hệ', "Hà Nội: Phòng 101, Ngõ 80, Phố Hoàng Đạo Thành, Kim Giang, Thanh Xuân\nĐà Nẵng: Số 2 Lê Thị Riêng - 244 Ngũ Hành Sơn, P. Ngũ Hành Sơn\nTrung tâm pha màu: 924 Đường Kim Giang, Hà Nội"],
        'trust' => ['Thanh cam kết (mỗi dòng 1 mục)', "Cam kết chính hãng\nGiao hàng tận nơi\nPha màu miễn phí\nBảo hành 10 năm"],
        'warranty' => ['Quyền lợi bảo hành', "12 tháng cho sản phẩm chưa mở nắp thùng.\n60 tháng chất lượng màng sơn và màu sơn (khi đáp ứng điều kiện bảo hành).\nĐổi trả khi xác định lỗi từ nhà sản xuất."],
        'delivery' => ['Thời gian giao hàng', "Hà Nội: 4 – 18 giờ\nĐà Nẵng: 12 – 36 giờ\nTP.HCM: 4 – 6 ngày"],
        'steps' => ['Các bước thi công (Tiêu đề|Mô tả)', "Chuẩn bị bề mặt|Bề mặt đanh, cứng, khô ráo, đã xử lý nguồn ẩm thấm, sạch bụi bẩn và dầu mỡ.\nKiểm tra điều kiện thi công|Không thi công khi trời sắp mưa. Nhiệt độ 10–35°C, độ ẩm tường ≤ 18%.\nSơn lót kháng kiềm|Xử lý lớp lót phù hợp trước khi sơn phủ.\nThi công sơn phủ (02 lớp)|Khuấy đều; chỉ sơn lớp hai khi lớp một đã khô.\nVệ sinh & an toàn|Rửa dụng cụ, đậy kín nắp; sơn dính da, mắt thì rửa ngay với nhiều nước; để xa trẻ em."],
        'hero_title' => ['Tiêu đề banner', 'Sơn nội và ngoại thất Westox'],
        'hero_text' => ['Mô tả banner', 'Chọn từ 3.293 màu, pha màu miễn phí.'],
        'hero_img' => ['URL ảnh banner', ''],
        'product_video' => ['URL video YouTube trang sản phẩm', 'https://youtu.be/TKzu3o04V3c'],
        'map' => ['URL nhúng Google Maps', 'https://maps.google.com/maps?q=924+Kim+Giang+Ha+Noi&output=embed'],
        'facebook' => ['URL Facebook', 'https://facebook.com/westoxpaint/'],
        'youtube' => ['URL YouTube', 'https://www.youtube.com/channel/UCSqCJQ4zEOEG5bDYgYwW1Ww'],
        'instagram' => ['URL Instagram', '#'],
        'pinterest' => ['URL Pinterest', '#'],
    ];
}
function wx($key)
{
    return get_theme_mod("wx_$key") ?: wx_fields()[$key][1];
}
function wx_lines($key)
{
    return array_filter(array_map('trim', preg_split('/\R/u', wx($key))));
}
function wx_list($key)
{
    foreach (wx_lines($key) as $l) echo '<li>' . esc_html($l) . '</li>';
}
function wx_hotlines()
{
    $out = [];
    foreach (wx_lines('hotlines') as $l) {
        [$c, $n] = array_pad(explode('|', $l, 2), 2, '');
        $out[$c] = $n;
    }
    return $out;
}
function wx_phones()
{
    foreach (wx_hotlines() as $city => $n) printf('<div>%s: <a href="tel:%s">%s</a></div>', esc_html($city), esc_attr(preg_replace('/\D/', '', $n)), esc_html($n));
}
add_action('customize_register', function ($c) {
    $c->add_section('wx', ['title' => 'Westox']);
    foreach (wx_fields() as $k => [$label, $default]) {
        $c->add_setting("wx_$k", ['default' => $default, 'sanitize_callback' => 'sanitize_textarea_field']);
        $c->add_control("wx_$k", ['label' => $label, 'section' => 'wx', 'type' => 'textarea']);
    }
});
