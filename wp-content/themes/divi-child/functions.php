<?php

/**
 * @author Divi Space
 * @copyright 2022
 */

if ( ! defined('ABSPATH') ) {
	die();
}

include('login-editor.php');

/* Customize by mitiga.vn*/

add_action('init', function() {
    // Không bắt đầu session nếu là máy chủ tìm kiếm (GoogleBot) hoặc truy cập từ API
    if (is_admin() || wp_doing_ajax() || wp_is_json_request()) {
        if (!session_id()) {
            session_start();
        }
        return;
    }

    // Chỉ bắt đầu session nếu trang hiện tại là trang chat 
    // Hoặc nếu người dùng đã có sẵn cookie session từ trước
    if ( is_page('chat') || isset($_COOKIE[session_name()]) ) {
        if (!session_id()) {
            session_start([
                'read_and_close' => true, // Tăng hiệu năng, cho phép các request khác chạy song song
            ]);
        }
    }
});

/**
 * Tự động nạp toàn bộ bản dịch WooCommerce tiếng Việt
 */
add_action( 'init', 'force_load_woo_vi_mo_globally', 20 );
function force_load_woo_vi_mo_globally() {
    $mo_file = WP_LANG_DIR . '/plugins/woocommerce-vi.mo';
    if ( file_exists( $mo_file ) ) {
        load_textdomain( 'woocommerce', $mo_file );
    }
}

add_action( 'phpmailer_init', 'send_smtp_email' );
function send_smtp_email( $phpmailer ) {
    $phpmailer->isSMTP();
    $phpmailer->Host = SMTP_HOST;
    $phpmailer->SMTPAuth = SMTP_AUTH;
    $phpmailer->Port = SMTP_PORT;
    $phpmailer->Username = SMTP_USERNAME;
    $phpmailer->Password = SMTP_PASSWORD;
    $phpmailer->SMTPSecure = SMTP_SECURE;
    $phpmailer->From = SMTP_FROM;
    $phpmailer->FromName = SMTP_NAME;
}

add_filter( 'wp_mail_content_type','set_my_mail_content_type' );
function set_my_mail_content_type() {
    return "text/html";
}

add_filter( 'wp_mail_from', 'replace_user_mail_from' );
function replace_user_mail_from( $from_email ) {
    return SMTP_FROM;
}

add_action('wp_mail_failed', 'log_mailer_errors', 10, 1);
function log_mailer_errors( $wp_error ){
    error_log("Mailer Error: " . $wp_error->get_error_message() ."\n");
}

/**
 * Remove extra image sizes
 *
 * @param array $sizes Array of image sizes.
 */
function cpdivi_remove_extra_image_sizes( $sizes ) {
    unset( $sizes['et-pb-post-main-image'] );
    unset( $sizes['et-pb-post-main-image-fullwidth'] );
    unset( $sizes['et-pb-portfolio-image'] );
    unset( $sizes['et-pb-portfolio-module-image'] );
    unset( $sizes['et-pb-portfolio-image-single'] );
    unset( $sizes['et-pb-gallery-module-image-portrait'] );
    unset( $sizes['et-pb-post-main-image-fullwidth-large'] );
    unset( $sizes['medium_large'] );
    unset( $sizes['1536x1536'] );
    unset( $sizes['2048x2048'] );
    unset( $sizes['et-pb-image--responsive--desktop'] );
    unset( $sizes['et-pb-image--responsive--tablet'] );
    unset( $sizes['et-pb-image--responsive--phone'] );
    return $sizes;
}
add_action( 'intermediate_image_sizes_advanced', 'cpdivi_remove_extra_image_sizes' );

function hide_plugins() {
    global $wp_list_table;
    $hidearr = array('wp-stateless/wp-stateless-media.php');
    $myplugins = $wp_list_table->items;
    foreach ($myplugins as $key => $val) {
        if (in_array($key,$hidearr)) {
            unset($wp_list_table->items[$key]);
        }
    }
}

add_action('pre_current_active_plugins', 'hide_plugins');
add_filter( 'woocommerce_product_csv_importer_check_import_file_path', '__return_false' );

# https://www.siteground.com/tutorials/wordpress/limit-heartbeat/
#add_action( 'init', 'stop_heartbeat', 1 );
#function stop_heartbeat() {
#    wp_deregister_script('heartbeat');
#}

# https://kinsta.com/learn/speed-up-wordpress/
function wpsites_disable_self_pingbacks( &$links ) {
    foreach ( $links as $l => $link )
        if ( 0 === strpos( $link, get_option( 'home' ) ) )
            unset($links[$l]);
}

add_action( 'pre_ping', 'wpsites_disable_self_pingbacks' );

add_filter( 'auto_update_plugin', '__return_false' );
add_filter( 'auto_update_theme', '__return_false' );
add_filter('site_transient_update_plugins', '__return_false');

/**
 * Redirect to the homepage all users trying to access feeds.
 */
function disable_feeds() {
    wp_redirect( home_url() );
    die;
}

// Disable global RSS, RDF & Atom feeds.
add_action( 'do_feed',      'disable_feeds', -1 );
add_action( 'do_feed_rdf',  'disable_feeds', -1 );
add_action( 'do_feed_rss',  'disable_feeds', -1 );
add_action( 'do_feed_rss2', 'disable_feeds', -1 );
add_action( 'do_feed_atom', 'disable_feeds', -1 );

// Disable comment feeds.
add_action( 'do_feed_rss2_comments', 'disable_feeds', -1 );
add_action( 'do_feed_atom_comments', 'disable_feeds', -1 );

// Prevent feed links from being inserted in the <head> of the page.
add_action( 'feed_links_show_posts_feed',    '__return_false', -1 );
add_action( 'feed_links_show_comments_feed', '__return_false', -1 );
remove_action( 'wp_head', 'feed_links',       2 );
remove_action( 'wp_head', 'feed_links_extra', 3 );

# https://stackoverflow.com/questions/17897044/wordpress-how-to-disable-plugin-update
add_filter( 'http_request_args', 'widget_disable_update', 10, 2 );
function widget_disable_update( $r, $url ) {
    if ( 0 === strpos( $url, 'https://api.wordpress.org/plugins/update-check/' ) ) {
        $my_plugin = plugin_basename( __FILE__ );
        $plugins = json_decode( $r['body']['plugins'], true );
        unset( $plugins['plugins'][$my_plugin] );
        unset( $plugins['active'][array_search( $my_plugin, $plugins['active'] )] );
        $r['body']['plugins'] = json_encode( $plugins );
    }
    return $r;
}

# https://generatepress.com/forums/topic/how-to-remove-woocommerce-single-product-image-click/
add_filter('woocommerce_single_product_image_thumbnail_html','wc_remove_link_on_thumbnails' );
function wc_remove_link_on_thumbnails( $html ) {
    return strip_tags( $html,'<img>' );
}

# https://wpsites.net/wordpress-tips/disable-connection-to-wordpress-org/
# add_filter( 'pre_http_request', '__return_true', 100 );

add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter('json_enabled', '__return_false');
add_filter('json_jsonp_enabled', '__return_false');

add_action( 'wp_enqueue_scripts', 'divi_child_theme_enqueue', 11);
function divi_child_theme_enqueue() {
    //wp_enqueue_style( 'divi-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'divi-child-style', get_stylesheet_directory_uri() . '/style.css');

    wp_enqueue_script( 'magnific-popup', get_stylesheet_directory_uri() . '/js/jquery.magnific-popup.js', [], '1.0.1', true );
    wp_enqueue_style( 'magnific-popup', get_stylesheet_directory_uri() . '/css/magnific_popup.css' );
}

/*Add script on the <head> of the site*/
add_action( 'wp_head', 'add_head_script' );
function add_head_script() { ?>

	<script type="text/javascript"> 
		jQuery(document).ready(function(t){
			t('div:not(.et_mobile_menu) .lightbox-content, div:not(.et_mobile_menu) [class*="lightbox-content-"]').addClass("mfp-hide"),t("div:not(.et_mobile_menu) .lightbox-trigger").magnificPopup({items:{src:"div:not(.et_mobile_menu) .lightbox-content",type:"inline"}}),t('div:not(.et_mobile_menu) [class*="lightbox-trigger-"]').each(function(){var i=".lightbox-content-"+Array.prototype.find.call(this.classList,function(t){return t.indexOf("lightbox-trigger-")>-1}).split("lightbox-trigger-")[1];t(this).magnificPopup({items:{src:i,type:"inline"}})}),t(this).click(function(){t(".mfp-wrap").attr("id","et-boc")}),t('[class*="lightbox-content"]').prepend('<div class="lightbox-overlay"></div>')

			// Custom search page
			$('.et_pb_searchform').on('submit', function(e) {
				e.preventDefault();
				var data = $('.et_pb_searchform').serializeArray();
				var keyword = data[0].value;
				window.location = "/?s=" + keyword + "&post_type=product";
			});

			$('.et_pb_menu__search-form').on('submit', function(e) {
				e.preventDefault();
				var data = $('.et_pb_menu__search-form').serializeArray();
				var keyword = data[0].value;
				window.location = "/?s=" + keyword + "&post_type=product";
			});
			
		});
	</script>
<?php }

add_filter('wp_prepare_themes_for_js','kill_themes');
function kill_themes($themes) {
    unset($themes['divi']);
    return $themes;
}

// Begin remove Divi Blog Module featured image crop
function pa_blog_image_width($width) {
	return '9999';
}
function pa_blog_image_height($height) {
	return '9999';
}
add_filter( 'et_pb_blog_image_width', 'pa_blog_image_width' );
add_filter( 'et_pb_blog_image_height', 'pa_blog_image_height' );
// End remove Divi Blog Module featured image crop

// Begin remove Divi Gallery Module image crop
function pa_gallery_image_width( $size ) {
return 9999;
}
function pa_gallery_image_height( $size ) {
return 9999;
}
add_filter( 'et_pb_gallery_image_width', 'pa_gallery_image_width' );
add_filter( 'et_pb_gallery_image_height', 'pa_gallery_image_height' );
// End remove Divi Gallery Module image crop

// Custom payment info
add_filter('woocommerce_bacs_accounts', '__return_false');
add_action( 'woocommerce_email_before_order_table', 'devvn_email_instructions', 10, 3 );
function devvn_email_instructions( $order, $sent_to_admin, $plain_text = false ) {

    if ( ! $sent_to_admin && 'bacs' === $order->get_payment_method() && $order->has_status( 'on-hold' ) ) {
        devvn_bank_details( $order->get_id() );
    }

}

function devvn_bank_details( $order_id = '' ) {
    $bacs_accounts = get_option('woocommerce_bacs_accounts');
    if ( ! empty( $bacs_accounts ) ) {
        ob_start();
        echo '<table style=" border: 1px solid #ddd; border-collapse: collapse; width: 100%; ">';
        ?>
        <tr>
            <td colspan="2" style="border: 1px solid #eaeaea;padding: 6px 10px;"><strong>Thông tin chuyển khoản</strong></td>
        </tr>
        <?php
        foreach ( $bacs_accounts as $bacs_account ) {
            $bacs_account = (object) $bacs_account;
            $account_name = $bacs_account->account_name;
            $bank_name = $bacs_account->bank_name;
            $stk = $bacs_account->account_number;
            $icon = $bacs_account->iban;
            ?>
            <tr>
                <td style="width: 200px;border: 1px solid #eaeaea;padding: 6px 10px;"><?php if($icon):?><img src="<?php echo $icon;?>" alt=""/><?php endif;?></td>
                <td style="border: 1px solid #eaeaea;padding: 6px 10px;">
                    <strong>STK:</strong> <?php echo $stk;?><br>
                    <strong>Chủ tài khoản:</strong> <?php echo $account_name;?><br>
                    <strong>Ngân Hàng:</strong> <?php echo $bank_name;?><br>
                    <strong>Nội dung chuyển khoản:</strong> DH<?php echo $order_id;?>
                </td>
            </tr>
            <?php
		}
        echo '</table>';
        echo ob_get_clean();;
    }
}

// Thêm màu từ giỏ hàng vào đơn hàng
add_action( 'woocommerce_checkout_create_order_line_item', 'save_product_color_code_to_order_item_meta', 10, 4 );
function save_product_color_code_to_order_item_meta( $item, $cart_item_key, $values, $order ) {
    //$product_color_id = isset( $values['product_color_id'] ) ? $values['product_color_id'] : '';
    $product_color_code = isset( $values['product_color_code'] ) ? $values['product_color_code'] : '';
    $product_color_name = isset( $values['product_color_name'] ) ? $values['product_color_name'] : '';
    //if ( $product_color_id ) {
    //    $item->update_meta_data( 'product_color_id', $product_color_id );
    //}
    if ( $product_color_code ) {
        $item->update_meta_data( 'product_color_code', $product_color_code );
    }
    if ( $product_color_name ) {
        $item->update_meta_data( 'product_color_name', $product_color_name );
    }
}

// Hiễn thị label màu
add_filter( 'woocommerce_order_item_display_meta_key', 'custom_order_item_display_meta_key', 10, 3 );
function custom_order_item_display_meta_key( $display_key, $meta, $item ) {
    switch( $meta->key ) {
        case 'product_color_id':
            $display_key = 'Màu sắc';
            break;
	case 'product_color_code':
            $display_key = 'Mã màu';
            break;
	case 'product_color_name':
            $display_key = 'Tên màu';
            break;

        // Thêm các trường khác nếu cần
    }
    return $display_key;
}

add_filter( 'woocommerce_order_item_display_meta_value', 'custom_order_item_display_meta_value', 10, 2 );
function custom_order_item_display_meta_value( $display_value, $meta ) {
    switch( $meta->key ) {
        case 'product_color_id':
            return '<div style="margin-left: 70px;width: 20px; height: 20px; background-color:' . rgb_to_hex($display_value) . ';border-radius: 100%;"></div>';
            break;
        default:
            return $display_value;
            break;
    }
}

function rgb_to_hex($rgb) {
    if ($rgb == '#ffffff') {return $rgb;}

    $rgb = explode( ',', str_replace( array( 'rgb(', ')' ), '', $rgb ) );
    $hex = "#";
    $hex .= str_pad(dechex($rgb[0]), 2, "0", STR_PAD_LEFT);
    $hex .= str_pad(dechex($rgb[1]), 2, "0", STR_PAD_LEFT);
    $hex .= str_pad(dechex($rgb[2]), 2, "0", STR_PAD_LEFT);
    return $hex;
}

add_action( 'woocommerce_email_before_order_table', 'devvn_woocommerce_email_before_order_table', 5 );

add_action( 'woocommerce_thankyou_bacs', 'devvn_woocommerce_email_before_order_table', 5 );
function devvn_woocommerce_email_before_order_table($order){
    if(is_numeric($order)) $order = wc_get_order($order);
    if($order->get_payment_method() == 'bacs') {
	echo '<p style=" color: #3e3c3c; font-size: 14px; border: 1px dashed #ff0000; padding: 5px; background: #fffdf3; line-height: 20px; "><strong style="color:red;">Lưu ý:</strong> Sau khi chuyển khoản hãy nhắn tin qua <a style=" color: #42a2cd; font-weight: 700; " href="https://zalo.me/0903778956">https://zalo.me/0903778956</a></p>';
    }
}

// add color filter overlay
add_action( 'woocommerce_before_add_to_cart_button', 'add_color_filter_overlay' );
function add_color_filter_overlay() {
   $product_id = get_the_ID(); // Lấy ID của sản phẩm hiện tại
   $product_terms = wp_get_post_terms( $product_id, 'product_cat' ); // Lấy danh mục sản phẩm của sản phẩm hiện tại

   if ( ! empty( $product_terms ) && ! is_wp_error( $product_terms ) ) {
      $product_cat_slug = $product_terms[0]->slug; // Lấy slug của danh mục sản phẩm đầu tiên
	if (in_array($product_cat_slug, ["son-lot", "chat-chong-tham"])) {
		echo "<style>.color-container {display:none;}</style>";
		return;
	}
   }

  ?>
  <label for="pa_chon-mau"><b>Chọn màu từ bảng màu bên dưới:</b></label>
	   <div class="color-container">
	   	<div class="color-filter-overlay">Màu trắng (white)</div>
	   </div>
           <div class="tab-palette-color">
		<table><tr><td>
		        <div class="palette"><a id="palette1" class="palette" onclick="openColorPalette('palette1')">Thường dùng</a></div></td><td>
                <div class="palette"><a id="palette3" class="palette" onclick="openColorPalette('palette3')">Classic (1680)</a></div></td><td>
                <div class="palette"><a id="palette7" class="palette" onclick="openColorPalette('palette7')">Color preview (1221)</a></div></td><td>
                <div class="palette"><a id="palette4" class="palette" onclick="openColorPalette('palette4')">Historical (191)</a></div></td><td>
	        <div class="palette"><a id="palette6" class="palette" onclick="openColorPalette('palette6')">Ofwhite (140)</a></div></td>
		</tr></table>
          </div>
  <!--<div class="color-filter-overlay" onclick="openColorPalette('palette0')">Màu đã chọn</div>-->
  <div class="color-palette-overlay" style="display:none;">
	<div class="co-color-list co-shadow-3dp" tabindex="-1">
	 <!--
	  <div class="tab-palette-color">
		<a id="palette0" class="palette" onclick="changePalette('palette0')">Whites</a> | 
		<a id="palette1" class="palette" onclick="changePalette('palette1')">Affinity</a> | 
		<a id="palette2" class="palette" onclick="changePalette('palette2')">Colour preview</a> | 
		<a id="palette3" class="palette" onclick="changePalette('palette3')">Classic colors</a> | 
		<a id="palette4" class="palette" onclick="changePalette('palette4')">Historical colors</a>  | 
		<a id="palette5" class="palette" onclick="changePalette('palette5')">Colour stories</a> | 
		<a id="palette6" class="palette" onclick="changePalette('palette6')">Ofwhite colors</a>
	  </div>-->
        <div class="color-box-container">
          <div class="color-box" style="background-color:#ff0000;" onclick="selectColor(this)"></div>
        </div>
        <div class="color-preview" id="colorPreview" style="background-color: #ffffff">
            <div class="tittle">
            	<p id="nameColor"></p>
            	<p id="codeColor"></p>
            </div>
            <button class="pick">Đóng</button>
        </div>
      </div>
  </div>
  <input type="hidden" name="product_color_id" id="product_color_id" value="#ffffff" />
  <input type="hidden" name="product_color_name" id="product_color_name" value="Màu trắng" />
  <input type="hidden" name="product_color_code" id="product_color_code" value="white" />

  <?php
}


add_action( 'wp_enqueue_scripts', 'enqueue_color_filter_script' );

function enqueue_color_filter_script() {
    wp_enqueue_script( 'color', get_stylesheet_directory_uri() . '/js/color.js', array( 'jquery' ), '1.0.0', true );
    wp_enqueue_script( 'color-filter', get_stylesheet_directory_uri() . '/js/color-filter.js', array( 'jquery' ), '1.0.0', true );
}


// add color to cart
function add_product_color_to_cart_item_data($cart_item_data, $product_id){
    if(isset($_POST['product_color_id'])){
        $cart_item_data['product_color_id'] = $_POST['product_color_id'];
    }

    if(isset($_POST['product_color_name'])){
        $cart_item_data['product_color_name'] = $_POST['product_color_name'];
    }

    if(isset($_POST['product_color_code'])){
        $cart_item_data['product_color_code'] = $_POST['product_color_code'];
    }


    return $cart_item_data;
}
add_filter('woocommerce_add_cart_item_data', 'add_product_color_to_cart_item_data', 10, 2);

function display_product_color_code_in_cart($item_data, $cart_item){
    if(array_key_exists('product_color_code', $cart_item) && array_key_exists('product_color_name', $cart_item)){
	$item_data[] = array(
            'key' => 'Màu sắc',
            'value' => '<div style="background-color:' . rgb_to_hex($cart_item['product_color_id']) . ';"></div>'
        );
        $item_data[] = array(
            'key' => 'Mã màu',
            'value' => $cart_item['product_color_code']
        );
	$item_data[] = array(
            'key' => 'Tên màu',
            'value' => $cart_item['product_color_name']
        );
    }
    return $item_data;
}
add_filter('woocommerce_get_item_data', 'display_product_color_code_in_cart', 10, 2);

// Thêm cột màu vào sau cột ảnh sản phẩm
add_filter( 'woocommerce_cart_item_thumbnail', 'add_color_column_data', 10, 3 );
function add_color_column_data( $thumbnail, $cart_item, $cart_item_key ) {
    $product_color_id = $cart_item['product_color_id'];
    if ( $product_color_id ) {
        $thumbnail .= '<div class="product-color" style="background-color: '.$product_color_id.';"></div>';
    }
    return $thumbnail;
}

// Thêm style cho cột mới
add_action( 'wp_head', 'add_color_column_style' );
function add_color_column_style() {
    echo '<style>.product-color { display: inline-block; width: 80px; height: 32px; margin-left: 10px; }</style>';
}


add_filter('woocommerce_sale_flash', 'lw_hide_sale_flash');
function lw_hide_sale_flash()
{
	return false;
}

add_filter( 'woocommerce_get_price_html', 'hide_price_range_in_shop_page', 10, 2 );
function hide_price_range_in_shop_page( $price, $product ) {
    if ( ! is_single() && ! is_cart() ) {
        $price = '';
    }
    return $price;
}

add_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_single_excerpt', 5 );

add_action( 'woocommerce_product_thumbnails', 'woocommerce_show_product_thumbnails', 20 );


// Thêm thông báo sản phẩm được tặng miễn phí trong giỏ hàng
add_action( 'woocommerce_add_to_cart', 'apply_coupon_on_add_to_cart' );
function apply_coupon_on_add_to_cart( ) {
    $cart = WC()->cart->get_cart();
    $applied_coupons = WC()->cart->get_applied_coupons();

    // Miễn phí ship
    apply_coupon($applied_coupons, 'freeship');

    // Tặng mẫu sơn
    $coupon_codes = ['freesample.l' => 0, 'freesample.e' => 0, 'freesample.sg' => 0];
    foreach ($cart as $cart_item_key => $cart_item) {
	if ($cart_item['product_color_code'] == 'white') {
		if ($cart_item['product_id'] == '546') {
			$coupon_codes['freesample.l'] += $cart_item['quantity'];
		}
		if ($cart_item['product_id'] == '556') {
			$coupon_codes['freesample.e'] += $cart_item['quantity'];
		}
		if ($cart_item['product_id'] == '561') {
			$coupon_codes['freesample.sg'] += $cart_item['quantity'];
		}
        }
    }

    foreach ($cart as $cart_item_key => $cart_item) {
		$price = $cart_item['data']->get_price();
    		if ($cart_item['product_id'] == 424) {
			if ($coupon_codes['freesample.l'] == 1) {
				apply_coupon($applied_coupons, 'freesample.l');
			} if ($coupon_codes['freesample.l'] > 1) {
				apply_coupon($applied_coupons, 'freesample.l2');
                        }
		}
		if ($cart_item['product_id'] == 470) {
			if ($coupon_codes['freesample.e'] == 1) {
				apply_coupon($applied_coupons, 'freesample.e');
			} if ($coupon_codes['freesample.e'] > 1) {
				apply_coupon($applied_coupons, 'freesample.e2');
			}
    		}
    		if ($cart_item['product_id'] == 144) {
			if ($coupon_codes['freesample.sg'] == 1) {
				apply_coupon($applied_coupons, 'freesample.sg');
			} if ($coupon_codes['freesample.sg'] > 1) { 
				apply_coupon($applied_coupons, 'freesample.sg2');
                        }
    		}
    }
}

add_action( 'woocommerce_before_calculate_totals', 'woocommerce_before_calculate_totals' );
function woocommerce_before_calculate_totals() {
    $cart = WC()->cart->get_cart();

    $item_l_quantity = 0;
    $item_e_quantity = 0;
    $item_sg_quantity = 0;
    $gift_l_quantity = 0;
    $gift_e_quantity = 0;
    $gift_sg_quantity = 0;
    foreach ($cart as $cart_item_key => $cart_item) {
	 if ($cart_item['product_id'] == 546) { // &424
   		$item_l_quantity += $cart_item['quantity'];
	 }

        if ($cart_item['product_id'] == 556) { // & 470
                $item_e_quantity +=  $cart_item['quantity'];
         }

        if ($cart_item['product_id'] == 561) { // & 144
                $item_sg_quantity += $cart_item['quantity'];
         }

    }

    foreach ($cart as $cart_gift_key => $cart_gift) {
        if ($cart_gift['product_id'] == 424) {
		$gift_l_quantity += $cart_gift['quantity'];
        }
	if ($cart_gift['product_id'] == 470) {
               $gift_e_quantity += $cart_gift['quantity'];
        }
	if ($cart_gift['product_id'] == 144) {
               $gift_sg_quantity += $cart_gift['quantity'];
        }
    }

   $applied_coupons = WC()->cart->get_applied_coupons();


   if ($item_l_quantity >= 2 && $gift_l_quantity >= 2){ apply_coupon($applied_coupons, 'freesample.l2'); }
   else if ($item_l_quantity > 0 && $gift_l_quantity > 0) { apply_coupon($applied_coupons, 'freesample.l'); }

   if ($item_e_quantity >= 2 && $gift_e_quantity >= 2){ apply_coupon($applied_coupons, 'freesample.e2'); }
   else if ($item_e_quantity > 0 && $gift_e_quantity > 0) { apply_coupon($applied_coupons, 'freesample.e'); }

   if ($item_sg_quantity >= 2 && $gift_sg_quantity >= 2){ apply_coupon($applied_coupons, 'freesample.sg2'); }
   else if ($item_sg_quantity > 0 && $gift_sg_quantity > 0) { apply_coupon($applied_coupons, 'freesample.sg'); }


   if ($item_l_quantity == 0 || $gift_l_quantity == 0)  {WC()->cart->remove_coupon( 'freesample.l' );WC()->cart->remove_coupon( 'freesample.l2' );}
   if ($item_e_quantity == 0 || $gift_e_quantity == 0)  {WC()->cart->remove_coupon( 'freesample.e' );WC()->cart->remove_coupon( 'freesample.e2' );}
   if ($item_sg_quantity == 0 || $gift_sg_quantity == 0)  {WC()->cart->remove_coupon( 'freesample.sg' );WC()->cart->remove_coupon( 'freesample.sg2' );}

   $applied_coupons = WC()->cart->get_applied_coupons();

   $freesample_l2 = $freesample_l = -1;
   foreach ($applied_coupons as $key => $coupon_code) {
	if ($coupon_code == 'freesample.l2') {
		$freesample_l2 = $key;
	}
	if ($coupon_code == 'freesample.l') {
		$freesample_l = $key;
	}
   }

   if ($freesample_l2 > -1 && $freesample_l > -1) {
	if ($freesample_l2 > $freesample_l) {
		WC()->cart->remove_coupon("freesample.l");
	} else {
		WC()->cart->remove_coupon("freesample.l2");
	}
   }

   $freesample_e2 = $freesample_e = -1;
   foreach ($applied_coupons as $key => $coupon_code) {
        if ($coupon_code == 'freesample.e2') {
                $freesample_e2 = $key;
        }
        if ($coupon_code == 'freesample.e') {
                $freesample_e = $key;
        }
   }
   if ($freesample_e2 > -1 && $freesample_e > -1) {
        if ($freesample_e2 > $freesample_e) {
                WC()->cart->remove_coupon("freesample.e");
        } else {
                WC()->cart->remove_coupon("freesample.e2");
        }
   }

   $freesample_sg2 = $freesample_sg = -1;
   foreach ($applied_coupons as $key => $coupon_code) {
        if ($coupon_code == 'freesample.sg2') {
                $freesample_sg2 = $key;
        }
        if ($coupon_code == 'freesample.sg') {
                $freesample_sg = $key;
        }
   }

   if ($freesample_sg2 > -1 && $freesample_sg > -1) {
        if ($freesample_sg2 > $freesample_sg) {
                WC()->cart->remove_coupon("freesample.sg");
        } else {
                WC()->cart->remove_coupon("freesample.sg2");
        }
   }
}

function apply_coupon($applied_coupons, $coupon_code) {
	foreach ($applied_coupons as $coupon) {
		if ($coupon == $coupon_code) {
			return;
		}
	}
	WC()->cart->apply_coupon( $coupon_code );
}

// Thông báo mã khuyến mãi
add_action( 'woocommerce_add_to_cart', 'woocommerce_add_to_cart_notice' );
function woocommerce_add_to_cart_notice() {
    $product_id = isset( $_POST['add-to-cart'] ) ? intval( $_POST['add-to-cart'] ) : 0;
    if($_POST['product_color_code'] == "white" && in_array($product_id, ['546', '556', '561'])){
	wc_add_notice( 'Chúc mừng! Bạn được tặng sơn mẫu 0.5 lít cùng loại màu bất kỳ. Hãy chọn màu và thêm sơn mẫu vào giỏ hàng', 'success' );
    }
}

add_filter( 'woocommerce_cart_shortcode_cache', '__return_false' );
add_filter( 'woocommerce_widget_cart_caching_allowed', '__return_false' );

// Plus and minus button
//add_action( 'woocommerce_after_add_to_cart_quantity', 'ts_quantity_plus_sign' );
add_action( 'woocommerce_after_quantity_input_field', 'ts_quantity_plus_sign' );
function ts_quantity_plus_sign() {
   echo '<button type="button" class="plus" >+</button>';
}

//add_action( 'woocommerce_before_add_to_cart_quantity', 'ts_quantity_minus_sign' );
add_action( 'woocommerce_before_quantity_input_field', 'ts_quantity_minus_sign' );
function ts_quantity_minus_sign() {
   echo '<button type="button" class="minus" >-</button>';
}

add_action( 'wp_footer', 'ts_quantity_plus_minus' );
function ts_quantity_plus_minus() {
   // To run this on the single product page
   if ( ! is_product() ) return;
  /*
   ?>
   <script type="text/javascript">
      jQuery(document).ready(function($){
            $('form.cart').on( 'click', 'button.plus, button.minus', function() {

            // Get current quantity values
            var qty = $( this ).closest( 'form.cart' ).find( '.qty' );
            var val   = parseFloat(qty.val());
            var max = parseFloat(qty.attr( 'max' ));
            var min = parseFloat(qty.attr( 'min' ));
            var step = parseFloat(qty.attr( 'step' ));

            // Change the value if plus or minus
            if ( $( this ).is( '.plus' ) ) {
               if ( max && ( max <= val ) ) {
                  qty.val( max );
               }
            else {
               	qty.val( val + step );
                 }
            }
            else {
               if ( min && ( min >= val ) ) {
                  qty.val( min );
               }
               else if ( val > 1 ) {
                  qty.val( val - step );
               }
            }
         });
      });
   </script>
   <?php
  */
}

add_action( 'wp_footer', 'add_cart_quantity_plus_minus' ); 
function add_cart_quantity_plus_minus() {
   if ( ! is_product() && ! is_cart() ) return;
   wc_enqueue_js( "
      $(document).on( 'click', 'button.plus, button.minus', function() {
         var qty = $( this ).parent( '.quantity' ).find( '.qty' );
         var val = parseFloat(qty.val());
         var max = parseFloat(qty.attr( 'max' ));
         var min = parseFloat(qty.attr( 'min' ));
         var step = parseFloat(qty.attr( 'step' ));

         if ( $( this ).is( '.plus' ) ) {
            if ( max && ( max <= val ) ) {
               qty.val( max ).change();
            } else {
               qty.val( val + step ).change();
            }
         } else {
            if ( min && ( min >= val ) ) {
               qty.val( min ).change();
            } else if ( val > 1 ) {
               qty.val( val - step ).change();
            }
         }
      });
   " );
}

// Thêm đoạn code vào tệp functions.php
//add_action('wp_head', function () {
//  echo '<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=1">';
//});

// Thêm badge cho Featured Products
function add_featured_badge() {
    global $product;
    
    if ($product->is_featured()) {
        echo '<span class="featured-badge">Mới</span>';
    }
}
add_action('woocommerce_before_shop_loop_item_title', 'add_featured_badge', 3);
add_action('woocommerce_before_single_product_summary', 'add_featured_badge', 3);

// Disable display of errors and warnings
//define( 'WP_DEBUG_DISPLAY', false );
@ini_set( 'display_errors', 0 );

add_filter('use_block_editor_for_post_type', '__return_false', 10);

// Hide additional_information
add_filter( 'woocommerce_product_tabs', 'bbloomer_remove_product_tabs', 9999 );
  
function bbloomer_remove_product_tabs( $tabs ) {
    unset( $tabs['additional_information'] ); 
    return $tabs;
}

add_action('wp_enqueue_scripts', function() {
    if (is_singular() || is_front_page()) {
        global $post;
        wp_localize_script('rank-math-analyzer', 'rankMath', [
            'restUrl' => get_rest_url(null, 'rankmath/v1/an/post/'),
            'objectID' => $post->ID ?? 0
        ]);
    }
}, 20);

add_action('wp_footer', function() {
    if (is_singular()) {
        global $post;
        echo '<script type="text/javascript">
            window.rankMath = window.rankMath || {};
            window.rankMath.objectID = ' . $post->ID . ';
        </script>';
    }
});
