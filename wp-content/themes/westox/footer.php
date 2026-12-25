<?php
$trust_icons = [
    '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
    '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
    '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 7h14v11a3 3 0 0 1-3 3H8a3 3 0 0 1-3-3V7z"/><ellipse cx="12" cy="7" rx="7" ry="2.5"/><path d="M8 9.5v4a1.5 1.5 0 0 0 3 0v-2a1.5 1.5 0 0 1 3 0v1"/></svg>',
    '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>',
];
?>
<ul class="wrap trust"><?php foreach (array_values(wx_lines('trust')) as $i => $item) : ?>
  <li><?php echo $trust_icons[$i % count($trust_icons)]; ?><span><?php echo esc_html($item); ?></span></li>
<?php endforeach; ?></ul>
<footer class="foot">
  <div class="wrap cols">
    <div class="foot-brand">
      <h3><?php echo esc_html(wx('company')); ?></h3>
      <p><?php echo nl2br(esc_html(wx('company_info'))); ?></p>
      <img class="foot-bct" src="<?php echo esc_url(wx_img('bct')); ?>" alt="Đã thông báo Bộ Công Thương" width="150">
    </div>
    <div class="foot-col">
      <h3>Chính sách &amp; Hỗ trợ</h3>
      <?php if (has_nav_menu('policy')) :
        wp_nav_menu(['theme_location' => 'policy', 'container' => false, 'menu_class' => 'foot-links']);
      else : ?>
        <ul class="foot-links">
          <li><a href="<?php echo esc_url(home_url('/chinh-sach-ban-hang/')); ?>">Chính sách bán hàng &amp; thanh toán</a></li>
          <li><a href="<?php echo esc_url(home_url('/cam-ket-chat-luong-bao-hanh/')); ?>">Cam kết chất lượng &amp; bảo hành</a></li>
          <li><a href="<?php echo esc_url(home_url('/do-chinh-xac-mau-sac/')); ?>">Độ chính xác màu sắc</a></li>
          <li><a href="<?php echo esc_url(home_url('/chinh-sach-doi-tra-hang/')); ?>">Chính sách đổi trả hàng</a></li>
        </ul>
      <?php endif; ?>
    </div>
    <div class="foot-col foot-contact">
      <h3>Hotline Tư Vấn Chọn Màu</h3>
      <?php wx_phones(); ?>
      <div>Email: <a href="mailto:<?php echo esc_attr(wx('email')); ?>"><?php echo esc_html(wx('email')); ?></a></div>
    </div>
    <div class="foot-col">
      <h3>Kết nối với chúng tôi</h3>
      <div class="foot-social">
        <a class="soc-fb" href="<?php echo esc_url(wx('facebook')); ?>" target="_blank" rel="noopener" aria-label="Facebook"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg></a>
        <a class="soc-yt" href="<?php echo esc_url(wx('youtube')); ?>" target="_blank" rel="noopener" aria-label="YouTube"><svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg></a>
        <a class="soc-ig" href="<?php echo esc_url(wx('instagram')); ?>" target="_blank" rel="noopener" aria-label="Instagram"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></a>
        <a class="soc-pi" href="<?php echo esc_url(wx('pinterest')); ?>" target="_blank" rel="noopener" aria-label="Pinterest"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.2 2C6.5 2 3.5 5.9 3.5 10.1c0 2 .9 4.5 2.5 5.3.2.1.4.1.4-.1l.4-1.6c0-.2 0-.3-.1-.5-.5-.6-.9-1.7-.9-2.8 0-2.8 2.1-5.4 5.7-5.4 3.1 0 5.1 2 5.1 4.9 0 3.3-1.6 5.6-3.7 5.6-1.2 0-2.1-1-1.8-2.2.3-1.4 1-3 1-4 0-.9-.5-1.7-1.5-1.7-1.2 0-2.2 1.2-2.2 2.9 0 1 .4 1.8.4 1.8l-1.4 6c-.4 1.6-.1 3.7 0 3.9 0 .1.2.2.3.1.1-.2 1.6-2 2.1-3.7l.8-3c.4.8 1.6 1.4 2.8 1.4 3.7 0 6.3-3.4 6.3-7.6C20.2 5.2 16.9 2 12.2 2z"/></svg></a>
      </div>
    </div>
  </div>
</footer>
<div class="foot-copy">© WESTOXPAINT</div><?php wp_footer(); ?></body></html>
