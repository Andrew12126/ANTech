<?php
/**
 * Trang cai dat WP Admin cho Antech Toolkit (su dung WordPress Settings API).
 * Luu API key an toan trong bang wp_options, khong bao gio luu trong code hay Git.
 *
 * @package Antech_Toolkit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Antech_Settings {

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/**
	 * Them menu Antech Toolkit vao thanh dieu huong WP Admin.
	 */
	public function register_menu() {
		add_menu_page(
			'Antech Toolkit',
			'Antech Toolkit',
			'manage_options',
			'antech-toolkit',
			array( $this, 'render_settings_page' ),
			'dashicons-superhero-alt',
			58
		);
	}

	/**
	 * Dang ky nhom cai dat va ham lam sach du lieu dau vao (sanitize).
	 */
	public function register_settings() {
		register_setting(
			'antech_toolkit_settings_group',
			ANTECH_TOOLKIT_OPTION,
			array( $this, 'sanitize_options' )
		);
	}

	/**
	 * Lam sach toan bo gia tri truoc khi luu vao co so du lieu.
	 *
	 * @param array $input Du lieu gui tu form WP Admin.
	 * @return array
	 */
	public function sanitize_options( $input ) {
		$current = antech_toolkit_get_options();
		$output  = antech_toolkit_default_options();

		$output['show_contact_bar']  = ! empty( $input['show_contact_bar'] ) ? 1 : 0;
		$output['zalo_url']          = isset( $input['zalo_url'] ) ? esc_url_raw( trim( $input['zalo_url'] ) ) : '';
		$output['facebook_url']      = isset( $input['facebook_url'] ) ? esc_url_raw( trim( $input['facebook_url'] ) ) : '';
		$output['hotline']           = isset( $input['hotline'] ) ? preg_replace( '/[^0-9+\-\s]/', '', $input['hotline'] ) : '';

		$output['enable_ai_chatbot'] = ! empty( $input['enable_ai_chatbot'] ) ? 1 : 0;

		// Giu nguyen API key cu neu nguoi dung de trong o nhap khi cap nhat cac truong khac.
		$new_key = isset( $input['gemini_api_key'] ) ? sanitize_text_field( trim( $input['gemini_api_key'] ) ) : '';
		if ( ! empty( $input['clear_api_key'] ) ) {
			$output['gemini_api_key'] = '';
		} elseif ( '' !== $new_key ) {
			$output['gemini_api_key'] = $new_key;
		} else {
			$output['gemini_api_key'] = $current['gemini_api_key'];
		}

		$model                  = isset( $input['gemini_model'] ) ? $input['gemini_model'] : '';
		$output['gemini_model'] = antech_toolkit_normalize_model( $model );

		$output['bot_name']          = isset( $input['bot_name'] ) ? sanitize_text_field( $input['bot_name'] ) : $output['bot_name'];
		$output['bot_welcome']       = isset( $input['bot_welcome'] ) ? sanitize_textarea_field( $input['bot_welcome'] ) : $output['bot_welcome'];
		$output['bot_system_prompt'] = isset( $input['bot_system_prompt'] ) ? sanitize_textarea_field( $input['bot_system_prompt'] ) : $output['bot_system_prompt'];

		return $output;
	}

	/**
	 * Hien thi giao dien cau hinh trong WP Admin.
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$options        = antech_toolkit_get_options();
		$has_api_key    = ! empty( $options['gemini_api_key'] );
		$allowed_models = antech_toolkit_allowed_models();
		$current_model  = antech_toolkit_normalize_model( $options['gemini_model'] );
		$is_legacy      = ! isset( $allowed_models[ $options['gemini_model'] ] );
		?>
		<div class="wrap">
			<h1>Antech Toolkit &amp; AI Assistant</h1>
			<p>Quản lý thanh liên hệ nhanh (Zalo/Facebook/Hotline), Shortcode <code>[antech_specs]</code> và Trợ lý AI Gemini bảo mật phía máy chủ cho website <strong>vanan.id.vn</strong>.</p>

			<form method="post" action="options.php">
				<?php settings_fields( 'antech_toolkit_settings_group' ); ?>

				<h2 class="title">1. Thanh liên hệ nổi (Zalo / Facebook / Hotline)</h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">Hiển thị thanh liên hệ nổi</th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( ANTECH_TOOLKIT_OPTION ); ?>[show_contact_bar]" value="1" <?php checked( 1, (int) $options['show_contact_bar'] ); ?> />
								Bật nút nổi Zalo, Facebook Messenger và Hotline ở góc trái màn hình
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="antech_zalo_url">Link Zalo</label></th>
						<td>
							<input type="url" id="antech_zalo_url" class="regular-text" name="<?php echo esc_attr( ANTECH_TOOLKIT_OPTION ); ?>[zalo_url]" value="<?php echo esc_url( $options['zalo_url'] ); ?>" placeholder="https://zalo.me/09xxxxxxxx" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="antech_facebook_url">Link Facebook / Messenger</label></th>
						<td>
							<input type="url" id="antech_facebook_url" class="regular-text" name="<?php echo esc_attr( ANTECH_TOOLKIT_OPTION ); ?>[facebook_url]" value="<?php echo esc_url( $options['facebook_url'] ); ?>" placeholder="https://m.me/antechvn" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="antech_hotline">Số Hotline (tùy chọn)</label></th>
						<td>
							<input type="text" id="antech_hotline" class="regular-text" name="<?php echo esc_attr( ANTECH_TOOLKIT_OPTION ); ?>[hotline]" value="<?php echo esc_attr( $options['hotline'] ); ?>" placeholder="0901 234 567" />
						</td>
					</tr>
				</table>

				<hr />

				<h2 class="title">2. Antech AI Assistant (Google Gemini API — Điểm cộng OSS)</h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">Bật Chatbot AI</th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( ANTECH_TOOLKIT_OPTION ); ?>[enable_ai_chatbot]" value="1" <?php checked( 1, (int) $options['enable_ai_chatbot'] ); ?> />
								Hiển thị khung chat AI ở góc phải màn hình
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="antech_gemini_api_key">Google Gemini API Key</label></th>
						<td>
							<input type="password" id="antech_gemini_api_key" class="regular-text" name="<?php echo esc_attr( ANTECH_TOOLKIT_OPTION ); ?>[gemini_api_key]" value="" autocomplete="new-password" placeholder="<?php echo $has_api_key ? 'Đã lưu API Key (để trống nếu giữ nguyên)' : 'Dán Gemini API Key tại đây...'; ?>" />
							<?php if ( $has_api_key ) : ?>
								<p class="description" style="color: #059669;"><strong>Trạng thái:</strong> Đã cấu hình API Key an toàn trong cơ sở dữ liệu WordPress (không lộ ra trình duyệt hay GitHub).</p>
								<label style="display:inline-block;margin-top:6px;">
									<input type="checkbox" name="<?php echo esc_attr( ANTECH_TOOLKIT_OPTION ); ?>[clear_api_key]" value="1" />
									Xóa API Key hiện tại
								</label>
							<?php else : ?>
								<p class="description">Lấy khóa miễn phí tại Google AI Studio. Để trống nếu chỉ muốn xem giao diện khung chat.</p>
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="antech_gemini_model">Model Gemini</label></th>
						<td>
							<select id="antech_gemini_model" name="<?php echo esc_attr( ANTECH_TOOLKIT_OPTION ); ?>[gemini_model]">
								<?php foreach ( $allowed_models as $model_id => $model_label ) : ?>
									<option value="<?php echo esc_attr( $model_id ); ?>" <?php selected( $model_id, $current_model ); ?>><?php echo esc_html( $model_label ); ?></option>
								<?php endforeach; ?>
							</select>
							<?php if ( $is_legacy ) : ?>
								<p class="description" style="color: #2563eb;">Model cũ (<code><?php echo esc_html( $options['gemini_model'] ); ?></code>) đã được Google ngừng hỗ trợ. Chatbot đang tự động chuyển sang <code><?php echo esc_html( $current_model ); ?></code>; hãy bấm <strong>Lưu cấu hình</strong> bên dưới để đồng bộ cài đặt.</p>
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="antech_bot_name">Tên hiển thị trợ lý</label></th>
						<td>
							<input type="text" id="antech_bot_name" class="regular-text" name="<?php echo esc_attr( ANTECH_TOOLKIT_OPTION ); ?>[bot_name]" value="<?php echo esc_attr( $options['bot_name'] ); ?>" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="antech_bot_welcome">Lời chào mở đầu</label></th>
						<td>
							<textarea id="antech_bot_welcome" class="large-text" rows="2" name="<?php echo esc_attr( ANTECH_TOOLKIT_OPTION ); ?>[bot_welcome]"><?php echo esc_textarea( $options['bot_welcome'] ); ?></textarea>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="antech_bot_system_prompt">Ngữ cảnh hệ thống (System Prompt)</label></th>
						<td>
							<textarea id="antech_bot_system_prompt" class="large-text" rows="4" name="<?php echo esc_attr( ANTECH_TOOLKIT_OPTION ); ?>[bot_system_prompt]"><?php echo esc_textarea( $options['bot_system_prompt'] ); ?></textarea>
						</td>
					</tr>
				</table>

				<?php submit_button( 'Lưu cấu hình Antech Toolkit' ); ?>
			</form>
		</div>
		<?php
	}
}
