<?php get_header(); $map = wx('map'); ?>
<main class="wrap contact-page">
<?php while (have_posts()) { the_post(); if (has_post_thumbnail()) the_post_thumbnail('full', ['class' => 'contact-hero']); else echo '<img class="contact-hero" src="' . esc_url(wx_img('contact')) . '" alt="Trung tâm pha màu Westox">'; the_content(); } ?>
<div class="contact">
  <iframe title="Bản đồ Trung tâm pha màu" loading="lazy" src="<?php echo esc_url($map); ?>"></iframe>
  <div class="contact-card">
    <h3><?php echo esc_html(wx('company')); ?></h3>
    <?php
    $info_lines = wx_lines('company_info');
    if ($info_lines) echo '<p class="contact-mst">' . esc_html($info_lines[0]) . '</p>';
    foreach (wx_lines('addresses') as $l) {
        if (strpos($l, ':') !== false) {
            [$label, $addr] = array_map('trim', explode(':', $l, 2));
            if (mb_strtolower($label, 'UTF-8') === 'trung tâm pha màu') $label = mb_strtoupper($label, 'UTF-8');
            echo '<div class="contact-loc"><strong>' . esc_html($label) . '</strong><p>' . esc_html($addr) . '</p></div>';
        } else {
            echo '<p>' . esc_html($l) . '</p>';
        }
    }
    ?>
    <hr>
    <div class="contact-hotline">
      <strong>Hotline Tư Vấn</strong>
      <dl>
        <?php foreach (wx_hotlines() as $city => $n) : ?>
          <dt><?php echo esc_html($city); ?>:</dt>
          <dd><a href="tel:<?php echo esc_attr(preg_replace('/\D/', '', $n)); ?>"><?php echo esc_html($n); ?></a></dd>
        <?php endforeach; ?>
        <dt>Email:</dt>
        <dd><a href="mailto:<?php echo esc_attr(wx('email')); ?>"><?php echo esc_html(wx('email')); ?></a></dd>
      </dl>
    </div>
  </div>
</div>
</main>
<?php get_footer();
