<?php
/**
 * Plugin Name: Woo Viet - WooCommerce for Vietnam
 * Plugin URI: https://github.com/htdat/woo-viet
 * Description: This plugin provides features and integrations specifically for Vietnam.
 * Author: htdat
 * Author URI: https://profiles.wordpress.org/htdat
 * Text Domain: woo-viet
 * Domain Path: /languages
 * Version: 1.4.4
 *
 * WC requires at least: 2.6
 * WC tested up to: 3.5.5
 *
 * License:     GPLv2+
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WOO_VIET_DIR', plugin_dir_path( __FILE__ ) );
define( 'WOO_VIET_URL', plugins_url( '/', __FILE__ ) );

/**
 * Start the instance
 */

new WooViet();

/**
 * The main class of the plugin
 *
 * @author   htdat
 * @since    1.0
 */
class WooViet {

	/**
	 * @var array The default settings for the whole plugin
	 */
	static $default_settings = array(
		'add_province'           =>
			array(
				'enabled' => 'yes',
			),
		'add_city'               =>
			array(
				'enabled' => 'yes',
			),
		'change_currency_symbol' =>
			array(
				'enabled' => 'yes',
				'text'    => 'VND',
			),
		'convert_price'          =>
			array(
				'enabled' => 'yes',
				'text'    => 'K',
			),
		'vnd_paypal_standard'    =>
			array(
				'enabled'  => 'yes',
				'currency' => 'USD',
				'rate'     => '22770',
			),
		'add_onepay_domestic'    =>
			array(
				'enabled' => 'yes',
			),
		'vnd_paypal_express_checkout' =>
			array( 
				'enabled' => 'yes',
				'currency' => 'USD',
				'rate'     => '22770',
			),
	);
	/**
	 * The properties to manage all classes under the "inc/" folder
	 * Example:
	 * - File name: class-wooviet-provinces.php
	 * - Class Name: \WooViet_Provinces
	 * - Method Name: WooViet->Provinces
	 */
	protected $Provinces;
	protected $Currency;
	protected $VND_PayPal_Standard;
	protected $Admin_Page;
	protected $VND_PayPal_Express_Checkout;

	/**
	 * Setup class.
	 *
	 * @since 1.0
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'init' ) );
	}

	/**
	 * Throw a notice if WooCommerce is NOT active
	 */
	public function notice_if_not_woocommerce() {
		$class = 'notice notice-warning';

		$message = __( 'Woo Viet is not running because WooCommerce is not active. Please activate both plugins.',
			'woo-viet' );

		printf( '<div class="%1$s"><p><strong>%2$s</strong></p></div>', $class, $message );
	}

	/**
	 * Run this method under the "init" action
	 */
	public function init() {

		// Load the localization feature
		$this->i18n();

		if ( class_exists( 'WooCommerce' ) ) {
			// Run this plugin normally if WooCommerce is active
			$this->main();

			// Add "Settings" link when the plugin is active
			add_filter( 'plugin_action_links_' . plugin_basename(__FILE__), array( $this, 'add_settings_link' ) ) ;
		} else {
			// Throw a notice if WooCommerce is NOT active
			add_action( 'admin_notices', array( $this, 'notice_if_not_woocommerce' ) );
		}
	}

	/**
	 * Localize the plugin
	 * @since 1.0
	 */
	public function i18n() {
		load_plugin_textdomain( 'woo-viet', false, basename( dirname( __FILE__ ) ) . '/languages/' );
	}

	/**
	 * The main method to load the components
	 */
	public function main()
    {

        if (is_admin()) {
            // Add the admin setting page
            include(WOO_VIET_DIR . 'inc/class-wooviet-admin-page.php');
            $this->Admin_Page = new WooViet_Admin_Page();

            // Add the notices class
            include(WOO_VIET_DIR . 'inc/class-wooviet-notices.php');
            new WooViet_Notices();

        }

        $settings = self::get_settings();

        // Check if "Add the OnePay Domestic Gateway" is enabled
        if ('yes' == $settings['add_onepay_domestic']['enabled']
            and 'VND' == get_woocommerce_currency()
        ) {
            include('inc/class-wooviet-onepay-domestic.php');

            add_filter('woocommerce_payment_gateways', array($this, 'add_gateway_class'));

            // Add the action to check the cron job for handling queryDR
            // It's not possible to add in the class "WooViet_OnePay_Domestic_Hook" because it's NOT always loadded
            if (defined('DOING_CRON') and DOING_CRON) {
                $this->WooViet_OnePay_Domestic_Hook = new WooViet_OnePay_Domestic();
                add_action('wooviet_handle_onepay_querydr', array(
                    $this->WooViet_OnePay_Domestic_Hook,
                    'handle_onepay_querydr'
                ), 10, 1);
            }

        }

        // Check if "Add provinces for Vietnam	" is enabled.
        if ('yes' == $settings['add_province']['enabled']) {
            include(WOO_VIET_DIR . 'inc/class-wooviet-provinces.php');
            $this->Provinces = new WooViet_Provinces();

            // Enable "Add cities for Vietnam" if the province option is selected.
            if ('yes' == $settings['add_city']['enabled']) {
                include(WOO_VIET_DIR . 'inc/class-wooviet-cities.php');
                new WooViet_Cities();
            }
        }

        include(WOO_VIET_DIR . 'inc/class-wooviet-currency.php');
        $this->Currency = new WooViet_Currency();

        // Check if "Change VND currency symbol" is enabled
        if ('yes' == $settings['change_currency_symbol']['enabled']) {
            $this->Currency->change_currency_symbol($settings['change_currency_symbol']['text']);
        }

        // Check if "Convert 000 of prices to K (or anything)" is enabled
        if ('yes' == $settings['convert_price']['enabled']) {
            $this->Currency->convert_price_thousand_to_k($settings['convert_price']['text']);
        }


        // Check if "Support VND for the PayPal Standard gateway" is enabled
        if ('yes' == $settings['vnd_paypal_standard']['enabled']) {
            include(WOO_VIET_DIR . 'inc/class-wooviet-vnd-paypal-standard.php');
            $this->VND_PayPal_Standard = new WooViet_VND_PayPal_Standard(
                $settings['vnd_paypal_standard']['rate'],
                $settings['vnd_paypal_standard']['currency']
            );
        }

        // Check if "Support VND for the PayPal Express Checkout gateway" is enabled
        if ('yes' == $settings['vnd_paypal_express_checkout']['enabled']
            and class_exists('WC_Gateway_PPEC_Plugin')
        ) {
            include(WOO_VIET_DIR . 'inc/class-wooviet-vnd-paypal-express-checkout.php');
            $this->VND_PayPal_Express_Checkout = new WooViet_VND_PayPal_Express_Checkout(
                $settings['vnd_paypal_express_checkout']['rate'],
                $settings['vnd_paypal_express_checkout']['currency']
            );
        }

        add_action('woocommerce_shipping_init', array($this, 'wooviet_shipping_init'));
        add_filter('woocommerce_shipping_methods', array($this, 'wooviet_shipping_method'));

        // Remove company name
        add_filter('woocommerce_checkout_fields', 'remove_company_name');
        function remove_company_name($fields)
        {
            unset($fields['billing']['billing_company']);
            unset($fields['shipping']['shipping_company']);
            return $fields;
        }

        // Fullname
        add_filter('woocommerce_billing_fields', 'ced_remove_billing_fields');
        function ced_remove_billing_fields($fields)
        {
            unset($fields['billing_last_name']);
            unset($fields['shipping_last_name']);
            return $fields;
        }

        add_filter('woocommerce_checkout_fields', 'ced_rename_checkout_fields');
        // Change placeholder and label text
        function ced_rename_checkout_fields($fields)
        {
            unset($fields['billing']['billing_last_name']);
            $fields['billing']['billing_first_name']['placeholder'] = 'Họ Và Tên';
            $fields['billing']['billing_first_name']['label'] = 'Họ Và Tên';

            unset($fields['shipping']['shipping_last_name']);
            $fields['shipping']['shipping_first_name']['placeholder'] = 'Họ Và Tên';
            $fields['shipping']['shipping_first_name']['label'] = 'Họ Và Tên';
            return $fields;
        }

        /* Add percentage to sale badge */
        add_filter('woocommerce_sale_flash', 'add_percentage_to_sale_badge', 20, 3);
        function add_percentage_to_sale_badge($html, $post, $product)
        {

            if ($product->is_type('variable')) {
                $percentages = array();

                // Get all variation prices
                $prices = $product->get_variation_prices();

                // Loop through variation prices
                foreach ($prices['price'] as $key => $price) {
                    // Only on sale variations
                    if ($prices['regular_price'][$key] !== $price) {
                        // Calculate and set in the array the percentage for each variation on sale
                        $percentages[] = round(100 - (floatval($prices['sale_price'][$key]) / floatval($prices['regular_price'][$key]) * 100));
                    }
                }
                // We keep the highest value
                $percentage = max($percentages) . '%';

            } elseif ($product->is_type('grouped')) {
                $percentages = array();

                // Get all variation prices
                $children_ids = $product->get_children();

                // Loop through variation prices
                foreach ($children_ids as $child_id) {
                    $child_product = wc_get_product($child_id);

                    $regular_price = (float)$child_product->get_regular_price();
                    $sale_price = (float)$child_product->get_sale_price();

                    if ($sale_price != 0 || !empty($sale_price)) {
                        // Calculate and set in the array the percentage for each child on sale
                        $percentages[] = round(100 - ($sale_price / $regular_price * 100));
                    }
                }
                // We keep the highest value
                $percentage = max($percentages) . '%';

            } else {
                $regular_price = (float)$product->get_regular_price();
                $sale_price = (float)$product->get_sale_price();

                if ($sale_price != 0 || !empty($sale_price)) {
                    $percentage = round(100 - ($sale_price / $regular_price * 100)) . '%';
                } else {
                    return $html;
                }
            }
            return '<span class="onsale">' . esc_html__('Giảm ', 'woocommerce') . ' ' . $percentage . '</span>';
        }

        function custom_mini_cart() {
            echo '<a href="#" class="dropdown-back" data-toggle="dropdown"> ';
            echo '<i class="fa fa-shopping-cart" aria-hidden="true"></i>';
            echo '<div class="basket-item-count" style="display: inline;">';
            echo '<span class="cart-items-count count">';
            echo WC()->cart->get_cart_contents_count();
            echo '</span>';
            echo '</div>';
            echo '</a>';
            echo '<ul class="dropdown-menu dropdown-menu-mini-cart">';
            echo '<li> <div class="widget_shopping_cart_content">';
            woocommerce_mini_cart();
            echo '</div></li></ul>';

        }
        add_shortcode( '[custom-techno-mini-cart]', 'custom_mini_cart' );

        //* Make Font Awesome available
        add_action('wp_enqueue_scripts', 'enqueue_font_awesome');
        function enqueue_font_awesome()
        {
            wp_enqueue_style('font-awesome', '//maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css');
        }
    }

	/**
	 * The wrapper method to get the settings of the plugin
	 * @return array
	 */
	static function get_settings() {
		$settings = get_option( 'woo-viet', self::$default_settings );
		$settings = wp_parse_args( $settings, self::$default_settings );

		return $settings;
	}

	/**
	 * Add the gateways to WooCommerce
	 *
	 * @param array $methods
	 *
	 * @since 1.3
	 * @return array
	 */
	public function add_gateway_class( $methods ) {
		$methods[] = 'WooViet_OnePay_Domestic';

		return $methods;

	}

	/**
	 * Add "Settings" link in the Plugins list page when the plugin is active
	 * 
	 * @since 1.4
	 * @author Longkt
	 */
	public function add_settings_link( $links ) {
		$settings = array( '<a href="' . admin_url( 'admin.php?page=woo-viet' ) . '">' . __( 'Settings', 'woo-viet' ) . '</a>' );
		$links = array_reverse( array_merge( $links, $settings ) );

		return $links;
	}

	public function wooviet_shipping_init() {
		include( WOO_VIET_DIR . 'inc/class-wooviet-shipping-city.php' );
	}

	public function wooviet_shipping_method( $shipping_methods ) {
	    $shipping_methods['wooviet_shipping'] = 'WooViet_Shipping_Method';
	    return $shipping_methods;
	}

}
