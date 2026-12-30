<?php get_header(); ?>
<?php if (is_product()) : ?>
<main class="wrap"><?php woocommerce_content(); ?></main>
<?php else :
    if (is_search()) {
        $s_term = trim((string) get_search_query());
        $found = (int) $GLOBALS['wp_query']->found_posts;
        $title = $s_term !== '' ? sprintf('Kết quả tìm kiếm: “%s”', $s_term) : 'Tìm kiếm sản phẩm';
        if ($s_term !== '') {
            $desc = $found > 0
                ? sprintf('Tìm thấy %d sản phẩm phù hợp với từ khóa “%s”.', $found, $s_term)
                : sprintf('Không tìm thấy sản phẩm nào phù hợp với từ khóa “%s”.', $s_term);
        } else {
            $desc = 'Nhập tên dòng sơn, mã sản phẩm hoặc nhu cầu (nội thất, ngoại thất, chống thấm, kim loại, gỗ...) để tìm nhanh.';
        }
    } else {
        $title = is_shop() ? 'Hệ Sinh Thái Sơn & Chất Phủ WESTOX' : woocommerce_page_title(false);
        $raw = wx_undivi(is_shop() ? '' : term_description());
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R+/u', wp_strip_all_tags(preg_replace('/<\/?(p|div|br|h[1-6]|li)[^>]*>/i', "\n", (string) $raw))))));
        $desc = $lines ? wp_trim_words($lines[0], 45, '...') : 'Giải pháp bảo vệ & thẩm mỹ toàn diện cho mọi công trình từ nội thất, ngoại thất đến kim loại, gỗ, chống thấm, chống nóng và chống cháy. Giao hàng nhanh toàn quốc.';
    }
?>
<section class="shophead">
  <div class="wrap shophead-inner">
    <div class="shophead-body">
      <h1><?php echo esc_html($title); ?></h1>
      <p><?php echo esc_html($desc); ?></p>
    </div>
    <div class="shophead-media">
      <img src="<?php echo esc_url(wx_img('shop-banner')); ?>" alt="<?php echo esc_attr($title); ?>">
    </div>
  </div>
</section>
<main class="wrap catalog-wrap">
  <?php get_template_part('cats'); ?>
  <?php if (have_posts()) : ?>
    <div class="catalog-grid">
      <?php while (have_posts()) { the_post(); wx_render_pcard(wc_get_product(get_the_ID())); } ?>
    </div>
    <nav class="catalog-pager" aria-label="Phân trang"><?php echo wp_kses_post(paginate_links(['prev_text' => '‹ Trước', 'next_text' => 'Sau ›'])); ?></nav>
  <?php else : ?>
    <section class="wx-empty-cart">
      <div class="wx-empty-ico" aria-hidden="true">
        <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
      </div>
      <h2>Chưa có sản phẩm phù hợp</h2>
      <p>Danh mục hoặc từ khóa bạn tìm hiện chưa có sản phẩm nào. Bạn có thể xem toàn bộ hệ sinh thái sơn Westox hoặc liên hệ để được tư vấn chọn dòng sơn phù hợp.</p>
      <div class="wx-empty-actions">
        <a class="btn alt" href="<?php echo esc_url(home_url('/san-pham/')); ?>">Xem tất cả sản phẩm</a>
        <a class="btn" href="<?php echo esc_url(home_url('/lien-he/')); ?>">Nhận báo giá, tư vấn</a>
      </div>
    </section>
  <?php endif; ?>
</main>
<?php endif; get_footer();
