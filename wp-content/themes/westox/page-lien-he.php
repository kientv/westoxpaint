<?php get_header(); $map = wx('map'); ?>
<main class="wrap">
<?php while (have_posts()) { the_post(); if (has_post_thumbnail()) the_post_thumbnail('full'); else echo '<img src="' . esc_url(wx_img('contact')) . '" alt="Trung tâm pha màu Westox">'; the_content(); } ?>
<div class="contact"><iframe title="Bản đồ Trung tâm pha màu" loading="lazy" src="<?php echo esc_url($map); ?>"></iframe>
<div><h3><?php echo esc_html(wx('company')); ?></h3><p><?php echo nl2br(esc_html(wx('company_info'))); ?></p>
<?php foreach (wx_lines('addresses') as $l) echo '<p>' . esc_html($l) . '</p>'; ?><hr><?php wx_phones(); ?><div><?php echo esc_html(wx('email')); ?></div></div></div>
</main>
<?php get_footer();
