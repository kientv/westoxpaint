<?php get_header();
$is_empty = function_exists('WC') && WC()->cart && WC()->cart->is_empty();
?>
<main class="wrap cart-page<?php echo $is_empty ? ' is-empty' : ''; ?>">
  <?php if ($is_empty) : ?>
    <section class="wx-empty-cart">
      <div class="wx-empty-ico" aria-hidden="true">
        <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
      </div>
      <h1>Giỏ hàng của bạn đang trống</h1>
      <p>Bạn chưa chọn sản phẩm sơn nào. Hãy khám phá hệ sinh thái sơn &amp; chất phủ Westox với 3.293 màu pha vi tính miễn phí.</p>
      <div class="wx-empty-actions">
        <a class="btn alt" href="<?php echo esc_url(home_url('/san-pham/')); ?>">Khám phá sản phẩm</a>
        <a class="btn" href="<?php echo esc_url(home_url('/lien-he/')); ?>">Nhận tư vấn chọn màu</a>
      </div>
    </section>
  <?php else : ?>
    <h1 class="cart-heading">Giỏ hàng</h1>
    <?php echo do_shortcode('[woocommerce_cart]'); ?>
  <?php endif; ?>
</main>
<?php get_footer();
