<?php
defined('ABSPATH') || exit;
?>
<div class="woocommerce-order wx-ty">
  <?php if ($order) :
    do_action('woocommerce_before_thankyou', $order->get_id());
    if ($order->has_status('failed')) : ?>
      <section class="wx-ty-hero is-failed">
        <div class="wx-ty-ico" aria-hidden="true">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        </div>
        <h2>Thanh toán chưa thành công</h2>
        <p>Rất tiếc, giao dịch của bạn chưa được xử lý. Vui lòng thử thanh toán lại hoặc liên hệ hotline Westox để được hỗ trợ.</p>
        <div class="wx-ty-actions">
          <a href="<?php echo esc_url($order->get_checkout_payment_url()); ?>" class="btn">Thử thanh toán lại</a>
          <a href="<?php echo esc_url(home_url('/lien-he/')); ?>" class="btn alt">Liên hệ hỗ trợ</a>
        </div>
      </section>
    <?php else : ?>
      <section class="wx-ty-hero">
        <div class="wx-ty-ico" aria-hidden="true">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <h2>Đặt hàng thành công!</h2>
        <p>Cảm ơn bạn đã tin tưởng Sơn Westox. Đơn hàng <strong>#<?php echo esc_html($order->get_order_number()); ?></strong> đã được tiếp nhận và nhân viên tư vấn sẽ sớm liên hệ xác nhận.</p>
        <div class="wx-ty-actions">
          <a href="<?php echo esc_url(home_url('/san-pham/')); ?>" class="btn alt">Tiếp tục mua sắm</a>
          <a href="<?php echo esc_url(home_url('/')); ?>" class="btn">Về trang chủ</a>
        </div>
      </section>

      <ul class="woocommerce-order-overview woocommerce-thankyou-order-details order_details wx-ty-meta">
        <li><span>Mã đơn hàng</span><strong>#<?php echo esc_html($order->get_order_number()); ?></strong></li>
        <li><span>Ngày đặt</span><strong><?php echo esc_html(wc_format_datetime($order->get_date_created())); ?></strong></li>
        <li><span>Tổng cộng</span><strong class="wx-ty-total"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></strong></li>
        <?php if ($order->get_payment_method_title()) : ?>
          <li><span>Thanh toán</span><strong><?php echo wp_kses_post($order->get_payment_method_title()); ?></strong></li>
        <?php endif; ?>
      </ul>

      <div class="wx-ty-payment">
        <?php do_action('woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id()); ?>
      </div>

      <div class="wx-ty-details">
        <?php do_action('woocommerce_thankyou', $order->get_id()); ?>
      </div>
    <?php endif; ?>
  <?php else : ?>
    <section class="wx-ty-hero">
      <div class="wx-ty-ico" aria-hidden="true">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
      </div>
      <h2>Đơn hàng đã được tiếp nhận</h2>
      <p>Cảm ơn bạn đã đặt hàng tại Sơn Westox. Nhân viên tư vấn sẽ liên hệ xác nhận đơn hàng trong thời gian sớm nhất.</p>
      <div class="wx-ty-actions">
        <a href="<?php echo esc_url(home_url('/san-pham/')); ?>" class="btn alt">Tiếp tục mua sắm</a>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn">Về trang chủ</a>
      </div>
    </section>
  <?php endif; ?>
</div>
