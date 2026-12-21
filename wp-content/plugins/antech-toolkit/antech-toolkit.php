<?php
/**
 * Plugin Name:       Antech Toolkit & AI Assistant
 * Plugin URI:        https://vanan.id.vn/
 * Description:       Plugin tu phat trien cho du an OSS Antech (vanan.id.vn): nut lien he noi Zalo/Facebook/Hotline, shortcode bang thong so ky thuat [antech_specs], va tro ly AI Chatbot ket noi Google Gemini API bao mat qua WordPress REST API.
 * Version:           1.0.1
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Antech OSS Team (Nguyen Van An, Nguyen Quynh Nhu, Do Ngoc Thanh Tam)
 * Author URI:        https://vanan.id.vn/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain:       antech-toolkit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Chan truy cap truc tiep file PHP.
}

define( 'ANTECH_TOOLKIT_VERSION', '1.0.1' );
define( 'ANTECH_TOOLKIT_DIR', plugin_dir_path( __FILE__ ) );
define( 'ANTECH_TOOLKIT_URL', plugin_dir_url( __FILE__ ) );
define( 'ANTECH_TOOLKIT_OPTION', 'antech_toolkit_options' );

require_once ANTECH_TOOLKIT_DIR . 'includes/class-antech-settings.php';
require_once ANTECH_TOOLKIT_DIR . 'includes/class-antech-frontend.php';
require_once ANTECH_TOOLKIT_DIR . 'includes/class-antech-ai-chatbot.php';

/**
 * Danh sach model Gemini duoc ho tro hien tai.
 *
 * @return array
 */
function antech_toolkit_allowed_models() {
	return array(
		'gemini-3.5-flash-lite' => 'gemini-3.5-flash-lite (Khuyên dùng - Nhanh & ổn định)',
		'gemini-3.6-flash'      => 'gemini-3.6-flash (Nâng cao - Dự phòng)',
	);
}

/**
 * Chuyen doi cac model cu da ngung ho tro (2.5/2.0) sang model 3.5 mac dinh.
 *
 * @param string $model Ten model luu trong DB.
 * @return string
 */
function antech_toolkit_normalize_model( $model ) {
	$allowed = antech_toolkit_allowed_models();
	$model   = sanitize_text_field( (string) $model );
	if ( isset( $allowed[ $model ] ) ) {
		return $model;
	}
	return 'gemini-3.5-flash-lite';
}

/**
 * Tra ve cau hinh mac dinh cua plugin.
 *
 * @return array
 */
function antech_toolkit_default_options() {
	return array(
		'zalo_url'           => 'https://zalo.me/',
		'facebook_url'       => 'https://m.me/',
		'hotline'            => '',
		'show_contact_bar'   => 1,
		'enable_ai_chatbot'  => 1,
		'gemini_api_key'     => '',
		'gemini_model'       => 'gemini-3.5-flash-lite',
		'bot_name'           => 'Antech AI Assistant',
		'bot_welcome'        => 'Xin chào! Mình là trợ lý AI của Antech (vanan.id.vn). Bạn cần tư vấn laptop, phụ kiện công nghệ hay mã giảm giá nào?',
		'bot_system_prompt'  => 'Bạn là trợ lý tư vấn công nghệ thân thiện, chính xác và ngắn gọn của website Antech (vanan.id.vn). Trả lời bằng tiếng Việt, hỗ trợ khách chọn laptop, bàn phím cơ, chuột, tai nghe, phụ kiện setup và giải đáp thông tin về các bài viết trên Antech. Không bịa đặt thông số kỹ thuật hay giá bán nếu chưa chắc chắn; hướng dẫn khách liên hệ Zalo/Facebook khi cần chốt đơn.',
	);
}

/**
 * Lay cau hinh hien tai da gop voi gia tri mac dinh.
 *
 * @return array
 */
function antech_toolkit_get_options() {
	$saved = get_option( ANTECH_TOOLKIT_OPTION, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, antech_toolkit_default_options() );
}

/**
 * Khoi tao gia tri mac dinh khi kich hoat plugin lan dau.
 */
function antech_toolkit_activate() {
	if ( false === get_option( ANTECH_TOOLKIT_OPTION ) ) {
		add_option( ANTECH_TOOLKIT_OPTION, antech_toolkit_default_options() );
	}
}
register_activation_hook( __FILE__, 'antech_toolkit_activate' );

/**
 * Khoi chay 3 module doc lap cua plugin.
 */
function antech_toolkit_init() {
	new Antech_Settings();
	new Antech_Frontend();
	new Antech_AI_Chatbot();
}
add_action( 'plugins_loaded', 'antech_toolkit_init' );
