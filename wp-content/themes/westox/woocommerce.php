<?php get_header(); ?>
<?php if (is_product()) : ?>
<main class="wrap"><?php woocommerce_content(); ?></main>
<?php else :
    $title = is_shop() ? 'Hệ Sinh Thái Sơn & Chất Phủ WESTOX' : woocommerce_page_title(false);
    $raw = wx_undivi(is_shop() ? '' : term_description());
    $lines = array_values(array_filter(array_map('trim', preg_split('/\R+/u', wp_strip_all_tags(preg_replace('/<\/?(p|div|br|h[1-6]|li)[^>]*>/i', "\n", (string) $raw))))));
    $desc = $lines ? wp_trim_words($lines[0], 45, '...') : 'Giải pháp bảo vệ & thẩm mỹ toàn diện cho mọi công trình từ nội thất, ngoại thất đến kim loại, gỗ, chống thấm, chống nóng và chống cháy. Giao hàng nhanh toàn quốc.';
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
    <p>Không tìm thấy sản phẩm phù hợp.</p>
  <?php endif; ?>
</main>
<?php endif; get_footer();
