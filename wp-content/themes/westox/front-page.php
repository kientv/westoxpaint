<?php get_header();
$img = wx('hero_img') ?: wx_img('hero');
$shop_url = home_url('/san-pham/');
?>
<section class="hero">
  <div class="hero-body">
    <h1><?php echo esc_html(wx('hero_title')); ?></h1>
    <p><?php echo esc_html(wx('hero_text')); ?></p>
    <div class="hero-actions">
      <a class="btn alt" href="<?php echo esc_url($shop_url); ?>">Khám phá sản phẩm</a>
      <a class="btn wx-btn-icon" href="<?php echo esc_url(home_url('/lien-he/')); ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>Tư vấn</a>
    </div>
  </div>
  <?php if ($img) : ?><div class="hero-media"><img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr(wx('hero_title')); ?>"></div><?php endif; ?>
</section>
<?php if (function_exists('WC')) : ?>
<div class="band">
  <div class="wrap sol-row">
    <div class="sol-intro">
      <h2>Giải pháp</h2>
      <p>Chọn sản phẩm phù hợp cho công trình</p>
    </div>
    <div class="sols"><?php
    $cats = get_terms(['taxonomy' => 'product_cat', 'parent' => 0, 'number' => 3, 'hide_empty' => true, 'exclude' => [(int) get_option('default_product_cat')], 'orderby' => 'menu_order']);
    if (!is_wp_error($cats)) foreach (array_values($cats) as $i => $t) {
        $badge = trim(wp_strip_all_tags($t->description));
        $badge = $badge ? wp_trim_words($badge, 4, '') : '100% Acrylic';
        printf('<a href="%s" style="background-image:url(%s)"><strong>%s</strong><small>%s</small></a>',
            esc_url(get_term_link($t)), esc_url(wp_get_attachment_url(get_term_meta($t->term_id, 'thumbnail_id', true)) ?: wx_img('sol-' . ($i + 1))), esc_html($t->name), esc_html($badge));
    }
    ?></div>
  </div>
</div>
<section id="san-pham-ban-chay" class="wrap best">
  <h2>Sản phẩm bán chạy</h2>
  <div class="best-grid"><?php
  $best = wc_get_products(['limit' => 4, 'orderby' => 'popularity', 'order' => 'DESC', 'status' => 'publish']);
  foreach ($best as $p) :
      $id = $p->get_id();
      $name = $p->get_name();
      $terms = get_the_terms($id, 'product_cat');
      $cat = ($terms && !is_wp_error($terms)) ? $terms[0]->name : '';
      if (preg_match('/\b(WestColor(?:\.[A-Za-z]+)?|WestFlex(?:\.[A-Za-z]+)?|PC\s*Resin|WX\s*-\s*[A-Z0-9-]+|CR\s*-\s*\d+|FC\s*-\s*[A-Z0-9-]+|Hy-?Tech\s+[A-Za-z]+|PRI\s*Primer)\b/iu', $name, $m)) {
          $short = preg_replace('/\s*-\s*/', '-', trim($m[1]));
      } else {
          $short = rtrim(wp_trim_words($name, 3, ''), " \t\n\r\0\x0B-–—");
      }
      $vol = preg_match('/(\d+(?:[.,]\d+)?)\s*(lít|lit|kg)/iu', $name, $vm) ? ($vm[1] . ' ' . mb_strtolower($vm[2], 'UTF-8')) : '';
      $is_simple = $p->is_type('simple') && $p->is_purchasable() && $p->is_in_stock();
      $price_num = $p->get_price();
      $price_html = $price_num !== '' ? number_format((float) $price_num, 0, ',', '.') . ' VNĐ' : wp_strip_all_tags($p->get_price_html());
  ?>
    <article class="best-card">
      <a class="best-img" href="<?php echo esc_url($p->get_permalink()); ?>"><?php echo $p->get_image('woocommerce_thumbnail'); ?></a>
      <div class="best-info">
        <?php if ($cat) : ?><div class="best-cat"><?php echo esc_html($cat); ?></div><?php endif; ?>
        <h3 class="best-title"><a href="<?php echo esc_url($p->get_permalink()); ?>"><?php echo esc_html($short); ?></a></h3>
        <p class="best-sub"><?php echo esc_html($name); ?></p>
        <div class="best-price"><?php echo esc_html($price_html); ?></div>
        <div class="best-foot">
          <?php if ($vol) : ?><span class="best-vol"><?php echo esc_html($vol); ?></span><?php endif; ?>
          <a class="best-add<?php echo $is_simple ? ' add_to_cart_button ajax_add_to_cart' : ''; ?>" href="<?php echo esc_url($is_simple ? $p->add_to_cart_url() : $p->get_permalink()); ?>"<?php if ($is_simple) : ?> data-product_id="<?php echo esc_attr($id); ?>" data-quantity="1"<?php endif; ?>>
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
            <span>Thêm vào giỏ</span>
          </a>
        </div>
      </div>
    </article>
  <?php endforeach; ?></div>
</section>
<?php endif; get_footer();
