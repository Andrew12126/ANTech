<?php
/**
 * Module Frontend cua Antech Toolkit:
 * - Nap CSS nhe (<4KB) cho thanh lien he noi, bang thong so va widget AI.
 * - Hien thi thanh nut Zalo / Facebook / Hotline (Tieu chi 2).
 * - Cung cap Shortcode [antech_specs] trinh bay thong so san pham chuan SEO.
 *
 * @package Antech_Toolkit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Antech_Frontend {

	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'wp_footer', array( $this, 'render_floating_contact_bar' ) );
		add_shortcode( 'antech_specs', array( $this, 'render_specs_shortcode' ) );
	}

	/**
	 * Nap stylesheet chung cua plugin.
	 */
	public function enqueue_assets() {
		wp_enqueue_style(
			'antech-toolkit-style',
			ANTECH_TOOLKIT_URL . 'assets/css/antech-toolkit.css',
			array(),
			ANTECH_TOOLKIT_VERSION
		);
	}

	/**
	 * Hien thi thanh nut lien he nhanh Zalo / Facebook / Hotline o goc trai man hinh.
	 */
	public function render_floating_contact_bar() {
		$options = antech_toolkit_get_options();
		if ( empty( $options['show_contact_bar'] ) ) {
			return;
		}

		$zalo     = trim( (string) $options['zalo_url'] );
		$facebook = trim( (string) $options['facebook_url'] );
		$hotline  = trim( (string) $options['hotline'] );

		if ( '' === $zalo && '' === $facebook && '' === $hotline ) {
			return;
		}
		?>
		<nav class="antech-contact-bar" aria-label="Liên hệ nhanh Antech">
			<?php if ( '' !== $zalo ) : ?>
				<a class="antech-contact-btn antech-contact-btn--zalo" href="<?php echo esc_url( $zalo ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Nhắn tin qua Zalo Antech">
					<span class="antech-contact-btn__badge">Zalo</span>
					<span class="antech-contact-btn__label">Chat Zalo</span>
				</a>
			<?php endif; ?>

			<?php if ( '' !== $facebook ) : ?>
				<a class="antech-contact-btn antech-contact-btn--fb" href="<?php echo esc_url( $facebook ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Nhắn tin qua Facebook Antech">
					<span class="antech-contact-btn__badge">FB</span>
					<span class="antech-contact-btn__label">Facebook</span>
				</a>
			<?php endif; ?>

			<?php if ( '' !== $hotline ) : ?>
				<?php $tel_clean = preg_replace( '/[^0-9+]/', '', $hotline ); ?>
				<a class="antech-contact-btn antech-contact-btn--tel" href="tel:<?php echo esc_attr( $tel_clean ); ?>" aria-label="Gọi Hotline Antech">
					<span class="antech-contact-btn__badge">&#9742;</span>
					<span class="antech-contact-btn__label"><?php echo esc_html( $hotline ); ?></span>
				</a>
			<?php endif; ?>
		</nav>
		<?php
	}

	/**
	 * Shortcode [antech_specs title="Thông số kỹ thuật"]
	 * Cu phap moi dong: Ten thong so | Gia tri
	 *
	 * @param array       $atts    Thuoc tinh shortcode.
	 * @param string|null $content Noi dung giua the mo va dong.
	 * @return string
	 */
	public function render_specs_shortcode( $atts, $content = null ) {
		$atts = shortcode_atts(
			array(
				'title' => 'Thông số kỹ thuật nổi bật',
			),
			$atts,
			'antech_specs'
		);

		$raw_content = wp_strip_all_tags( (string) $content );
		$lines       = preg_split( '/\r\n|\r|\n/', trim( $raw_content ) );
		$rows        = array();

		foreach ( $lines as $line ) {
			$line = trim( $line );
			if ( '' === $line || false === strpos( $line, '|' ) ) {
				continue;
			}
			list( $label, $value ) = array_map( 'trim', explode( '|', $line, 2 ) );
			if ( '' !== $label && '' !== $value ) {
				$rows[] = array(
					'label' => $label,
					'value' => $value,
				);
			}
		}

		if ( empty( $rows ) ) {
			return '';
		}

		ob_start();
		?>
		<div class="antech-specs-card">
			<h3 class="antech-specs-card__title"><?php echo esc_html( $atts['title'] ); ?></h3>
			<table class="antech-specs-table">
				<tbody>
					<?php foreach ( $rows as $row ) : ?>
						<tr>
							<th scope="row"><?php echo esc_html( $row['label'] ); ?></th>
							<td><?php echo esc_html( $row['value'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php
		return ob_get_clean();
	}
}
