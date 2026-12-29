<?php get_header(); ?>
<section class="shophead">
  <div class="wrap shophead-inner">
    <div class="shophead-body">
      <h1>Hệ Sinh Thái Sơn &amp; Chất Phủ WESTOX</h1>
      <p>Giải pháp bảo vệ &amp; thẩm mỹ toàn diện cho mọi công trình từ nội thất, ngoại thất đến kim loại, gỗ, chống thấm, chống nóng và chống cháy. Giao hàng nhanh toàn quốc.</p>
    </div>
    <div class="shophead-media">
      <img src="<?php echo esc_url(wx_img('shop-banner')); ?>" alt="Hệ Sinh Thái Sơn &amp; Chất Phủ WESTOX">
    </div>
  </div>
</section>
<main class="wrap catalog-wrap">
  <?php get_template_part('cats'); ?>
  <?php if (function_exists('wc_get_products')) :
    $paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
    $res = wc_get_products([
        'status'   => 'publish',
        'limit'    => 12,
        'page'     => $paged,
        'paginate' => true,
        'orderby'  => 'menu_order date',
        'order'    => 'ASC',
    ]);
    if (!empty($res->products)) : ?>
      <div class="catalog-grid">
        <?php foreach ($res->products as $p) wx_render_pcard($p); ?>
      </div>
      <?php if ($res->max_num_pages > 1) : ?>
        <nav class="catalog-pager" aria-label="Phân trang"><?php
          echo wp_kses_post(paginate_links([
              'total'     => $res->max_num_pages,
              'current'   => $paged,
              'prev_text' => '‹ Trước',
              'next_text' => 'Sau ›',
          ]));
        ?></nav>
      <?php endif; ?>
    <?php else : ?>
      <section class="wx-empty-cart">
        <div class="wx-empty-ico" aria-hidden="true">
          <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
        </div>
        <h2>Hiện chưa có sản phẩm nào</h2>
        <p>Hệ thống đang cập nhật sản phẩm mới. Vui lòng quay lại sau hoặc liên hệ trực tiếp để được tư vấn &amp; báo giá nhanh.</p>
        <div class="wx-empty-actions">
          <a class="btn alt" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
          <a class="btn" href="<?php echo esc_url(home_url('/lien-he/')); ?>">Nhận báo giá, tư vấn</a>
        </div>
      </section>
    <?php endif;
  endif; ?>
</main>
<?php get_footer();
