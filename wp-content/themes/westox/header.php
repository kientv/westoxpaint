<!doctype html><html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<div class="top">
  <div class="wrap top-inner">
    <div class="top-usp">
      <?php
      $top_icons = [
          '<span class="top-ico" aria-hidden="true">🎨</span>',
          '<span class="top-ico" aria-hidden="true">🎯</span>',
          '<span class="top-ico" aria-hidden="true">🚚</span>',
      ];
      foreach (array_values(array_filter(array_map('trim', explode('·', wx('topbar'))))) as $i => $item) : ?>
        <span class="top-item"><?php echo $top_icons[$i % count($top_icons)]; ?><?php echo esc_html($item); ?></span>
      <?php endforeach; ?>
    </div>
    <div class="top-hotline">
      <span>Hotline:</span>
      <?php
      $all_hl = wx_hotlines();
      $top_hl = [];
      if (isset($all_hl['TP.HCM'])) $top_hl['TP.HCM'] = $all_hl['TP.HCM'];
      if (isset($all_hl['Hà Nội'])) $top_hl['HN'] = $all_hl['Hà Nội'];
      if (!$top_hl) $top_hl = $all_hl;
      $phones = [];
      foreach ($top_hl as $city => $num) {
          $phones[] = sprintf(
              '<a href="tel:%s"><strong>%s</strong> (%s)</a>',
              esc_attr(preg_replace('/\D/', '', $num)),
              esc_html($num),
              esc_html($city)
          );
      }
      echo implode('<span class="top-sep">|</span>', $phones);
      ?>
    </div>
  </div>
</div>
<header class="head">
  <div class="wrap head-inner">
    <div class="brand">
      <?php if (has_custom_logo()) :
        the_custom_logo();
      else : ?>
        <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
          <img src="<?php echo esc_url(wx_img('logo')); ?>" alt="<?php echo esc_attr(get_bloginfo('name') ?: 'Westox'); ?>" width="110" height="54">
        </a>
      <?php endif; ?>
    </div>

    <div class="wx-mob-right">
      <?php if (function_exists('WC')) :
        $cart_count = WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0; ?>
        <a class="wx-cart wx-cart-mob" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="Giỏ hàng">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          <span class="wx-cart-count"><?php echo $cart_count; ?></span>
        </a>
      <?php endif; ?>
      <button type="button" class="wx-burger" aria-label="Mở menu" aria-expanded="false" aria-controls="wx-nav-panel">
        <span></span><span></span><span></span>
      </button>
    </div>

    <div id="wx-nav-panel" class="head-panel">
      <nav class="main-nav" aria-label="Menu chính">
        <?php wp_nav_menu([
          'theme_location' => 'main',
          'container'      => false,
          'menu_class'     => 'wx-menu',
          'fallback_cb'    => false,
        ]); ?>
      </nav>

      <div class="head-actions">
        <?php if (function_exists('WC')) : ?>
          <form role="search" method="get" class="wx-search" action="<?php echo esc_url(home_url('/')); ?>">
            <button type="submit" class="wx-search-btn" aria-label="Tìm kiếm">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </button>
            <input type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Tìm kiếm sản phẩm, giải pháp" aria-label="Tìm kiếm sản phẩm">
            <input type="hidden" name="post_type" value="product">
          </form>

          <?php $cart_count = WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0; ?>
          <a class="wx-cart" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="Giỏ hàng">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
            <span class="wx-cart-count"><?php echo $cart_count; ?></span>
          </a>
        <?php endif; ?>

        <a class="btn wx-cta" href="<?php echo esc_url(home_url('/lien-he/')); ?>">Nhận báo giá, tư vấn</a>
      </div>
    </div>
  </div>
</header>
