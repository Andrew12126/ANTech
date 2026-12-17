<?php
/**
 * Antech Child Theme functions and definitions.
 *
 * Ke thua tu Parent Theme Astra (GPL-2.0-or-later).
 * Cung cap:
 * 1. Nap CSS child theme chuan WordPress (khong dung @import).
 * 2. Nhan phan tram giam gia tu dong cho WooCommerce (ho tro ca san pham bien the).
 * 3. Khung cam ket bao hanh chinh hang Antech tren trang chi tiet san pham.
 * 4. Khoi Bai viet lien quan (Related Posts) tu dong cuoi moi bai Blog (chuan SEO & Tieu chi 2).
 *
 * @package Antech_Child
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Chan truy cap truc tiep file PHP.
}

/**
 * 1. Nap stylesheet cua Antech Child sau stylesheet cua Astra.
 * Dung filemtime() lam version de tu dong xoa cache trinh duyet khi chinh sua CSS.
 */
function antech_child_enqueue_styles() {
	$style_path = get_stylesheet_directory() . '/style.css';
	$version    = file_exists( $style_path ) ? filemtime( $style_path ) : '1.0.0';

	// Neu Astra da dang ky handle 'astra-theme-css', dat no lam dependency de child CSS ghi de dung thu tu.
	$deps = wp_style_is( 'astra-theme-css', 'registered' ) ? array( 'astra-theme-css' ) : array();

	wp_enqueue_style(
		'antech-child-style',
		get_stylesheet_uri(),
		$deps,
		$version
	);
}
add_action( 'wp_enqueue_scripts', 'antech_child_enqueue_styles', 20 );

/**
 * 1b. Khi kich hoat Antech Child lan dau, tu dong giu nguyen Menu & Logo tu Astra
 * de giao dien trang chu khong bi mat thanh dieu huong khi chuyen tu theme cha sang child theme.
 */
function antech_child_preserve_parent_mods() {
	$parent_mods = get_option( 'theme_mods_astra' );
	if ( ! is_array( $parent_mods ) ) {
		return;
	}

	if ( empty( get_theme_mod( 'nav_menu_locations' ) ) && ! empty( $parent_mods['nav_menu_locations'] ) ) {
		set_theme_mod( 'nav_menu_locations', $parent_mods['nav_menu_locations'] );
	}

	if ( ! get_theme_mod( 'custom_logo' ) && ! empty( $parent_mods['custom_logo'] ) ) {
		set_theme_mod( 'custom_logo', $parent_mods['custom_logo'] );
	}
}
add_action( 'after_switch_theme', 'antech_child_preserve_parent_mods' );

/**
 * 2. Filter WooCommerce: Hien thi nhan phan tram giam gia (vi du: -20%) thay cho chu "Sale!" mac dinh.
 * Co kiem tra an toan tranh loi chia cho 0 va ho tro ca san pham don (Simple) lan bien the (Variable).
 *
 * @param string     $html    HTML mac dinh cua nhan giam gia.
 * @param WP_Post    $post    Doi tuong bai viet san pham.
 * @param WC_Product $product Doi tuong san pham WooCommerce.
 * @return string
 */
function antech_custom_sale_percentage_badge( $html, $post, $product ) {
	if ( ! $product || ! is_a( $product, 'WC_Product' ) || ! $product->is_on_sale() ) {
		return $html;
	}

	$max_percentage = 0;

	if ( $product->is_type( 'variable' ) ) {
		$prices = $product->get_variation_prices( true );
		if ( ! empty( $prices['regular_price'] ) && ! empty( $prices['sale_price'] ) ) {
			foreach ( $prices['regular_price'] as $variation_id => $regular_price ) {
				$regular = (float) $regular_price;
				$sale    = isset( $prices['sale_price'][ $variation_id ] ) ? (float) $prices['sale_price'][ $variation_id ] : 0;

				if ( $regular > 0 && $sale > 0 && $sale < $regular ) {
					$percent = (int) round( ( ( $regular - $sale ) / $regular ) * 100 );
					if ( $percent > $max_percentage ) {
						$max_percentage = $percent;
					}
				}
			}
		}
	} else {
		$regular = (float) $product->get_regular_price();
		$sale    = (float) $product->get_sale_price();

		if ( $regular > 0 && $sale > 0 && $sale < $regular ) {
			$max_percentage = (int) round( ( ( $regular - $sale ) / $regular ) * 100 );
		}
	}

	if ( $max_percentage <= 0 ) {
		return $html;
	}

	return sprintf(
		'<span class="onsale antech-sale-badge">-%d%%</span>',
		esc_html( $max_percentage )
	);
}
add_filter( 'woocommerce_sale_flash', 'antech_custom_sale_percentage_badge', 10, 3 );

/**
 * 3. Action WooCommerce: Hien thi khung cam ket bao hanh Antech ngay duoi nut Them vao gio hang.
 * De dang tuy chinh trong bai thi Thao tac tai cho 10 phut (Tieu chi 12).
 */
function antech_product_warranty_box() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}

	$benefits = array(
		'Cam kết chính hãng 100% — Nguyên seal, đầy đủ hóa đơn & xuất xứ rõ ràng.',
		'Lỗi 1 đổi 1 trong 15 ngày đầu & hỗ trợ cài đặt phần mềm học tập/làm việc miễn phí.',
		'Bảo hành tiêu chuẩn 12 tháng, hỗ trợ tư vấn kỹ thuật từ xa trọn đời bởi Antech.',
		'Áp dụng mã ưu đãi ANTECH10 hoặc OSS2026 tại bước giỏ hàng (chế độ thử nghiệm).',
	);
	?>
	<div class="antech-warranty-box" aria-label="Cam kết dịch vụ Antech">
		<p class="antech-warranty-box__title">Cam kết mua sắm tại Antech</p>
		<ul class="antech-warranty-box__list">
			<?php foreach ( $benefits as $item ) : ?>
				<li>
					<span class="antech-warranty-box__check" aria-hidden="true">&#10003;</span>
					<span><?php echo esc_html( $item ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
}
add_action( 'woocommerce_after_add_to_cart_form', 'antech_product_warranty_box', 15 );

/**
 * 4. Filter Blog SEO: Tu dong chen khoi "Bai viet lien quan" cung chuyen muc vao cuoi bai viet (Single Post).
 * Giup tang Internal Linking cho 20 bai viet SEO va dat tron ven Tieu chi 2 (Tin tuc/Blog: bai lien quan).
 *
 * @param string $content Noi dung bai viet goc.
 * @return string
 */
function antech_append_related_posts( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$current_post_id = get_the_ID();
	$categories      = wp_get_post_categories( $current_post_id );

	$query_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'post__not_in'        => array( $current_post_id ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true, // Toi uu truy van SQL, khong dem tong dong thua.
	);

	if ( ! empty( $categories ) ) {
		$query_args['category__in'] = $categories;
	}

	$related_query = new WP_Query( $query_args );

	// Neu chuyen muc chua du bai lien quan, lay them bai moi nhat khac.
	if ( ! $related_query->have_posts() ) {
		unset( $query_args['category__in'] );
		$related_query = new WP_Query( $query_args );
	}

	if ( ! $related_query->have_posts() ) {
		return $content;
	}

	ob_start();
	?>
	<section class="antech-related-posts" aria-label="Bài viết liên quan">
		<h2 class="antech-related-posts__heading">Bài viết liên quan từ Antech</h2>
		<div class="antech-related-posts__grid">
			<?php
			while ( $related_query->have_posts() ) :
				$related_query->the_post();
				?>
				<a class="antech-related-card" href="<?php echo esc_url( get_permalink() ); ?>">
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="antech-related-card__thumb">
							<?php
							the_post_thumbnail(
								'medium',
								array(
									'loading' => 'lazy',
									'alt'     => esc_attr( get_the_title() ),
								)
							);
							?>
						</div>
					<?php endif; ?>
					<div class="antech-related-card__body">
						<span class="antech-related-card__meta"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></span>
						<h3 class="antech-related-card__title"><?php echo esc_html( get_the_title() ); ?></h3>
					</div>
				</a>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</section>
	<?php

	$related_html = ob_get_clean();
	return $content . $related_html;
}
add_filter( 'the_content', 'antech_append_related_posts', 25 );
