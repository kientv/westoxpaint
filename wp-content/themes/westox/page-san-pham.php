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
      <p>Hiện chưa có sản phẩm nào.</p>
    <?php endif;
  endif; ?>
</main>
<?php get_footer();
