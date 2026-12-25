<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The class to handle Vietnam Provinces
 *
 * @author   htdat
 * @since    1.0
 *
 */
class WooViet_Provinces {

	/**
	 * Constructor: Add filters
	 */
	public function __construct() {
		add_filter( 'woocommerce_states', array( $this, 'add_provinces' ) );
		add_filter( 'woocommerce_get_country_locale', array( $this, 'edit_vn_locale' ) );
		add_filter( 'woocommerce_localisation_address_formats', array( $this, 'edit_vn_address_formats' ) );

		// Enqueue province scripts
		add_action( 'wp_enqueue_scripts', array( $this, 'load_provinces_scripts' ) );
	}

	/**
	 * Change the address format of Vietnam, add {state} (or "Province" in Vietnam)
	 *
	 * @param $array
	 *
	 * @return array
	 */
	public function edit_vn_address_formats( $array ) {

		$array['VN'] = "{name}\n{company}\n{address_1}\n{city}\n{state}\n{country}";

		return $array;

	}

	/**
	 * Change the way displaying address fields in the checkout page when selecting Vietnam
	 *
	 * @param $array
	 *
	 * @return array
	 */
	public function edit_vn_locale( $array ) {
		$array['VN']['state']['label']    = __( 'Tỉnh/Thành', 'woo-viet' );
		$array['VN']['state']['required'] = true;

		$array['VN']['city']['label']      = __( 'Quận', 'woo-viet' );
		$array['VN']['postcode']['hidden'] = true;

		return $array;
	}


	/**
	 * Add 63 provinces of Vietnam
	 *
	 * @param $states
	 *
	 * @return array
	 */
	public function add_provinces( $states ) {
		/**
		 * @source: https://vi.wikipedia.org/wiki/Tỉnh_thành_Việt_Nam and https://en.wikipedia.org/wiki/Provinces_of_Vietnam
		 */
		$states['VN'] = array(
			'AN-GIANG'        => __( 'An giang', 'woo-viet' ),
			'BA-RIA-VUNG-TAU' => __( 'Bà rịa - Vũng tàu', 'woo-viet' ),
			'BAC-LIEU'        => __( 'Bạc liêu', 'woo-viet' ),
			'BAC-KAN'         => __( 'Bắc kạn', 'woo-viet' ),
			'BAC-GIANG'       => __( 'Bắc giang', 'woo-viet' ),
			'BAC-NINH'        => __( 'Bắc ninh', 'woo-viet' ),
			'BEN-TRE'         => __( 'Bến tre', 'woo-viet' ),
			'BINH-DUONG'      => __( 'Bình dương', 'woo-viet' ),
			'BINH-DINH'       => __( 'Bình định', 'woo-viet' ),
			'BINH-PHUOC'      => __( 'Bình phước', 'woo-viet' ),
			'BINH-THUAN'      => __( 'Bình thuận', 'woo-viet' ),
			'CA-MAU'          => __( 'Cà mau', 'woo-viet' ),
			'CAO-BANG'        => __( 'Cao bằng', 'woo-viet' ),
			'CAN-THO'         => __( 'Cần thơ', 'woo-viet' ),
			'DA-NANG'         => __( 'Đà nẵng', 'woo-viet' ),
			'DAK-LAK'         => __( 'Dak Lak', 'woo-viet' ),
			'DAK-NONG'        => __( 'Dak Nông', 'woo-viet' ),
			'DONG-NAI'        => __( 'Đồng nai', 'woo-viet' ),
			'DONG-THAP'       => __( 'Đồng tháp', 'woo-viet' ),
			'DIEN-BIEN'       => __( 'Điện biên', 'woo-viet' ),
			'GIA-LAI'         => __( 'Gia lai', 'woo-viet' ),
			'HA-GIANG'        => __( 'Hà giang', 'woo-viet' ),
			'HA-NAM'          => __( 'Hà nam', 'woo-viet' ),
			'HA-NOI'          => __( 'Hà nội', 'woo-viet' ),
			'HA-TINH'         => __( 'Hà tĩnh', 'woo-viet' ),
			'HAI-DUONG'       => __( 'Hải dương', 'woo-viet' ),
			'HAI-PHONG'       => __( 'Hải phòng', 'woo-viet' ),
			'HOA-BINH'        => __( 'Hòa bình', 'woo-viet' ),
			'HAU-GIANG'       => __( 'Hậu giang', 'woo-viet' ),
			'HUNG-YEN'        => __( 'Hưng yên', 'woo-viet' ),
			'HO-CHI-MINH'     => __( 'Hồ Chí Minh', 'woo-viet' ),
			'KHANH-HOA'       => __( 'Khánh hòa', 'woo-viet' ),
			'KIEN-GIANG'      => __( 'Kiên giang', 'woo-viet' ),
			'KON-TUM'         => __( 'Kon tum', 'woo-viet' ),
			'LAI-CHAU'        => __( 'Lai châu', 'woo-viet' ),
			'LAO-CAI'         => __( 'Lào cai', 'woo-viet' ),
			'LANG-SON'        => __( 'Lạng sơn', 'woo-viet' ),
			'LAM-DONG'        => __( 'Lâm đồng', 'woo-viet' ),
			'LONG-AN'         => __( 'Long an', 'woo-viet' ),
			'NAM-DINH'        => __( 'Nam định', 'woo-viet' ),
			'NGHE-AN'         => __( 'Nghệ an', 'woo-viet' ),
			'NINH-BINH'       => __( 'Ninh bình', 'woo-viet' ),
			'NINH-THUAN'      => __( 'Ninh thuận', 'woo-viet' ),
			'PHU-THO'         => __( 'Phú thọ', 'woo-viet' ),
			'PHU-YEN'         => __( 'Phú yên', 'woo-viet' ),
			'QUANG-BINH'      => __( 'Quảng bình', 'woo-viet' ),
			'QUANG-NAM'       => __( 'Quảng nam', 'woo-viet' ),
			'QUANG-NGAI'      => __( 'Quảng ngãi', 'woo-viet' ),
			'QUANG-NINH'      => __( 'Quảng ninh', 'woo-viet' ),
			'QUANG-TRI'       => __( 'Quảng trị', 'woo-viet' ),
			'SOC-TRANG'       => __( 'Sóc trăng', 'woo-viet' ),
			'SON-LA'          => __( 'Sơn la', 'woo-viet' ),
			'TAY-NINH'        => __( 'Tây ninh', 'woo-viet' ),
			'THAI-BINH'       => __( 'Thái bình', 'woo-viet' ),
			'THAI-NGUYEN'     => __( 'Thái nguyên', 'woo-viet' ),
			'THANH-HOA'       => __( 'Thanh hóa', 'woo-viet' ),
			'THUA-THIEN-HUE'  => __( 'Thừa thiên - Huế', 'woo-viet' ),
			'TIEN-GIANG'      => __( 'Tiền giang', 'woo-viet' ),
			'TRA-VINH'        => __( 'Trà vinh', 'woo-viet' ),
			'TUYEN-QUANG'     => __( 'Tuyên quang', 'woo-viet' ),
			'VINH-LONG'       => __( 'Vĩnh long', 'woo-viet' ),
			'VINH-PHUC'       => __( 'Vĩnh Phúc', 'woo-viet' ),
			'YEN-BAI'         => __( 'Yên bái', 'woo-viet' ),
		);

		return $states;

	}

	/**
	* Enqueue provinces scripts
	*
	* Arrange the address field orders to the Vietnam standard in the checkout page: Country - Province - District - Address
	* @author 	Longkt
	* @since 	1.4
	*/
	public function load_provinces_scripts() {
		// Enqueue province style
		wp_enqueue_style( 'woo-viet-provinces-style', WOO_VIET_URL . 'assets/provinces.css' );

		// Enqueue province script
		wp_enqueue_script( 'woo-viet-provinces-script', WOO_VIET_URL . 'assets/provinces.js', array( 'jquery' ), '1.0', true );
	}
}
