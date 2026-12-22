<?php
/**
 * Module Antech AI Assistant (Google Gemini API Proxy qua WordPress REST API).
 * Bao mat:
 * - API key duoc luu o server (wp_options), khong bao gio gui xuong trinh duyet.
 * - Xac thuc X-WP-Nonce de chong CSRF.
 * - Gioi han tan suat (Rate limit) 15 luot/phut/IP bang WordPress Transients.
 *
 * @package Antech_Toolkit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Antech_AI_Chatbot {

	public function __construct() {
		add_action( 'rest_api_init', array( $this, 'register_rest_routes' ) );
		add_action( 'wp_ajax_antech_chat_nonce', array( $this, 'handle_nonce_refresh' ) );
		add_action( 'wp_ajax_nopriv_antech_chat_nonce', array( $this, 'handle_nonce_refresh' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		add_action( 'wp_footer', array( $this, 'render_chatbot_widget' ) );
	}

	/**
	 * Cap lai X-WP-Nonce moi qua admin-ajax.php (luon doc dung phien cookie Admin/Guest, khong bi page cache dong bang).
	 */
	public function handle_nonce_refresh() {
		nocache_headers();
		if ( ! headers_sent() ) {
			header( 'X-LiteSpeed-Cache-Control: no-cache' );
		}

		$options = antech_toolkit_get_options();
		if ( empty( $options['enable_ai_chatbot'] ) ) {
			wp_send_json_error( array( 'message' => 'Trợ lý AI hiện đang tạm tắt.' ), 403 );
		}

		$site_host = wp_parse_url( home_url(), PHP_URL_HOST );
		if ( ! empty( $_SERVER['HTTP_ORIGIN'] ) && $site_host ) {
			$origin_host = wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['HTTP_ORIGIN'] ) ), PHP_URL_HOST );
			if ( ! $origin_host || strtolower( $origin_host ) !== strtolower( $site_host ) ) {
				wp_send_json_error( array( 'message' => 'Origin không hợp lệ.' ), 403 );
			}
		}

		wp_send_json_success(
			array(
				'nonce' => wp_create_nonce( 'wp_rest' ),
			)
		);
	}

	/**
	 * Dang ky endpoint POST /wp-json/antech/v1/chat
	 */
	public function register_rest_routes() {
		register_rest_route(
			'antech/v1',
			'/chat',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'handle_chat_request' ),
				'permission_callback' => array( $this, 'verify_chat_nonce' ),
				'args'                => array(
					'message' => array(
						'required'          => true,
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_textarea_field',
					),
				),
			)
		);
	}

	/**
	 * Kiem tra WP Nonce gui tu header X-WP-Nonce.
	 *
	 * @param WP_REST_Request $request Yeu cau REST.
	 * @return bool|WP_Error
	 */
	public function verify_chat_nonce( WP_REST_Request $request ) {
		$nonce = $request->get_header( 'X-WP-Nonce' );
		if ( ! $nonce || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
			return new WP_Error(
				'antech_invalid_nonce',
				'Phiên làm việc hết hạn, vui lòng tải lại trang để tiếp tục trò chuyện.',
				array( 'status' => 403 )
			);
		}
		return true;
	}

	/**
	 * Xu ly cau hoi cua khach hang va goi Google Gemini API tu phia may chu.
	 *
	 * @param WP_REST_Request $request Yeu cau REST.
	 * @return WP_REST_Response
	 */
	public function handle_chat_request( WP_REST_Request $request ) {
		$options = antech_toolkit_get_options();

		if ( empty( $options['enable_ai_chatbot'] ) ) {
			return new WP_REST_Response( array( 'reply' => 'Trợ lý AI hiện đang tạm tắt.' ), 403 );
		}

		// Rate limiting: toi da 15 tin nhan / 60 giay moi dia chi IP.
		$client_ip     = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		$rate_key      = 'antech_ai_rl_' . md5( $client_ip );
		$current_count = (int) get_transient( $rate_key );

		if ( $current_count >= 15 ) {
			return new WP_REST_Response(
				array( 'reply' => 'Bạn đang gửi quá nhanh. Vui lòng chờ khoảng 1 phút rồi thử lại nhé!' ),
				429
			);
		}
		set_transient( $rate_key, $current_count + 1, MINUTE_IN_SECONDS );

		$message = trim( (string) $request->get_param( 'message' ) );
		if ( '' === $message ) {
			return new WP_REST_Response( array( 'reply' => 'Vui lòng nhập câu hỏi của bạn.' ), 400 );
		}

		if ( function_exists( 'mb_substr' ) ) {
			$message = mb_substr( $message, 0, 600 );
		} else {
			$message = substr( $message, 0, 600 );
		}

		$api_key = trim( (string) $options['gemini_api_key'] );
		if ( '' === $api_key ) {
			return new WP_REST_Response(
				array(
					'reply' => 'Antech AI Assistant đã sẵn sàng nhưng quản trị viên chưa nhập Gemini API Key trong WP Admin -> Antech Toolkit.',
				),
				200
			);
		}

		$primary_model = antech_toolkit_normalize_model( $options['gemini_model'] );
		$result        = $this->request_gemini( $primary_model, $api_key, (string) $options['bot_system_prompt'], $message );

		// Tu dong thu model du phong trong ho Gemini 3 neu model chinh gap loi tam thoi hoac gioi han quota.
		if ( ! $result['ok'] && in_array( (int) $result['status'], array( 400, 404, 429, 500, 503 ), true ) ) {
			$fallback_model = ( 'gemini-3.5-flash-lite' === $primary_model ) ? 'gemini-3.6-flash' : 'gemini-3.5-flash-lite';
			$fallback       = $this->request_gemini( $fallback_model, $api_key, (string) $options['bot_system_prompt'], $message );
			if ( $fallback['ok'] ) {
				$result = $fallback;
			}
		}

		if ( ! $result['ok'] ) {
			if ( 0 === (int) $result['status'] ) {
				return new WP_REST_Response(
					array( 'reply' => 'Không thể kết nối tới máy chủ AI lúc này. Vui lòng thử lại sau hoặc nhắn Zalo Antech!' ),
					502
				);
			}

			$friendly = 'Trợ lý AI đang bận hoặc API Key hết hạn mức. Bạn có thể liên hệ trực tiếp qua nút Zalo/Facebook nhé!';
			if ( current_user_can( 'manage_options' ) && ! empty( $result['error'] ) ) {
				$friendly .= sprintf( "\n\n[Admin Debug HTTP %d]: %s", (int) $result['status'], $result['error'] );
			}

			return new WP_REST_Response( array( 'reply' => $friendly ), 200 );
		}

		return new WP_REST_Response( array( 'reply' => $result['reply'] ), 200 );
	}

	/**
	 * Goi Google Gemini API cho 1 model cu the va tach dung phan van ban tra loi.
	 *
	 * @param string $model         Ten model Gemini.
	 * @param string $api_key       Gemini API Key.
	 * @param string $system_prompt System instruction.
	 * @param string $message       Cau hoi nguoi dung.
	 * @return array
	 */
	private function request_gemini( $model, $api_key, $system_prompt, $message ) {
		$endpoint = sprintf(
			'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
			rawurlencode( $model )
		);

		$gen_config = array(
			'maxOutputTokens' => 2048,
		);

		// Dong Gemini 3 dung thinkingLevel (khong gui thinkingBudget va khong truyen temperature tuy chinh tren 3.5-flash-lite).
		if ( false !== strpos( $model, 'gemini-3.5-flash-lite' ) ) {
			$gen_config['thinkingConfig'] = array(
				'thinkingLevel' => 'MINIMAL',
			);
		} elseif ( 0 === strpos( $model, 'gemini-3' ) ) {
			$gen_config['thinkingConfig'] = array(
				'thinkingLevel' => 'LOW',
			);
		} else {
			$gen_config['temperature'] = 0.6;
			if ( 0 === strpos( $model, 'gemini-2.5' ) ) {
				$gen_config['thinkingConfig'] = array(
					'thinkingBudget' => 0,
				);
			}
		}

		$payload = array(
			'systemInstruction' => array(
				'parts' => array(
					array( 'text' => $system_prompt ),
				),
			),
			'contents'          => array(
				array(
					'role'  => 'user',
					'parts' => array(
						array( 'text' => $message ),
					),
				),
			),
			'generationConfig'  => $gen_config,
		);

		$response = wp_remote_post(
			$endpoint,
			array(
				'timeout' => 25,
				'headers' => array(
					'Content-Type'   => 'application/json; charset=utf-8',
					'x-goog-api-key' => $api_key,
				),
				'body'    => wp_json_encode( $payload ),
			)
		);

		if ( is_wp_error( $response ) ) {
			return array(
				'ok'     => false,
				'status' => 0,
				'error'  => $response->get_error_message(),
			);
		}

		$status_code = (int) wp_remote_retrieve_response_code( $response );
		$body        = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( 200 !== $status_code ) {
			$err_msg = ! empty( $body['error']['message'] ) ? sanitize_text_field( (string) $body['error']['message'] ) : 'Unknown API error';
			return array(
				'ok'     => false,
				'status' => $status_code,
				'error'  => $err_msg,
			);
		}

		$reply_parts = array();
		if ( ! empty( $body['candidates'][0]['content']['parts'] ) && is_array( $body['candidates'][0]['content']['parts'] ) ) {
			foreach ( $body['candidates'][0]['content']['parts'] as $part ) {
				if ( ! empty( $part['thought'] ) ) {
					continue;
				}
				if ( ! empty( $part['text'] ) ) {
					$reply_parts[] = trim( (string) $part['text'] );
				}
			}
		}

		$reply = trim( implode( "\n", $reply_parts ) );
		if ( '' === $reply ) {
			$finish_reason = ! empty( $body['candidates'][0]['finishReason'] ) ? sanitize_text_field( (string) $body['candidates'][0]['finishReason'] ) : 'EMPTY';
			return array(
				'ok'     => false,
				'status' => 200,
				'error'  => 'No text returned (finishReason: ' . $finish_reason . ')',
			);
		}

		return array(
			'ok'     => true,
			'status' => 200,
			'reply'  => $reply,
		);
	}

	/**
	 * Nap script vanilla JS sieu nhe cho khung chat (khong truyen API key xuong client).
	 */
	public function enqueue_scripts() {
		$options = antech_toolkit_get_options();
		if ( empty( $options['enable_ai_chatbot'] ) ) {
			return;
		}

		wp_enqueue_script(
			'antech-chatbot-js',
			ANTECH_TOOLKIT_URL . 'assets/js/antech-chatbot.js',
			array(),
			ANTECH_TOOLKIT_VERSION,
			true
		);

		wp_localize_script(
			'antech-chatbot-js',
			'AntechChatbotConfig',
			array(
				'restUrl' => esc_url_raw( rest_url( 'antech/v1/chat' ) ),
				'ajaxUrl' => esc_url_raw( admin_url( 'admin-ajax.php' ) ),
				'nonce'   => wp_create_nonce( 'wp_rest' ),
				'botName' => $options['bot_name'],
				'welcome' => $options['bot_welcome'],
			)
		);
	}

	/**
	 * Render nut mo va cua so chatbot o goc phai man hinh.
	 */
	public function render_chatbot_widget() {
		$options = antech_toolkit_get_options();
		if ( empty( $options['enable_ai_chatbot'] ) ) {
			return;
		}
		?>
		<div class="antech-chat-root" id="antech-chat-root">
			<button type="button" class="antech-chat-toggle" id="antech-chat-toggle" aria-expanded="false" aria-controls="antech-chat-panel">
				<span class="antech-chat-toggle__dot" aria-hidden="true"></span>
				<span>Hỏi AI Antech</span>
			</button>

			<section class="antech-chat-panel" id="antech-chat-panel" hidden aria-label="Trợ lý AI Antech">
				<header class="antech-chat-panel__header">
					<div>
						<strong class="antech-chat-panel__title"><?php echo esc_html( $options['bot_name'] ); ?></strong>
						<span class="antech-chat-panel__subtitle">Hỗ trợ tư vấn công nghệ 24/7</span>
					</div>
					<button type="button" class="antech-chat-close" id="antech-chat-close" aria-label="Đóng khung chat">&times;</button>
				</header>

				<div class="antech-chat-messages" id="antech-chat-messages" role="log" aria-live="polite"></div>

				<form class="antech-chat-form" id="antech-chat-form">
					<input type="text" id="antech-chat-input" class="antech-chat-input" placeholder="Nhập câu hỏi về laptop, phụ kiện..." maxlength="600" autocomplete="off" required />
					<button type="submit" class="antech-chat-submit" id="antech-chat-submit">Gửi</button>
				</form>
			</section>
		</div>
		<?php
	}
}
