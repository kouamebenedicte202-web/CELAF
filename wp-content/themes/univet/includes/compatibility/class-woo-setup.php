<?php

namespace Univet\Compatibility;

use Univet\Classes\Theme_Helper;

class Woo_Setup {
	public function __construct() {
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_styles' ], 15 );
		add_action( 'after_setup_theme', [ $this, 'setup' ] );
		add_filter( 'woocommerce_show_page_title', '__return_false' );

		$this->product_loop_hooks();
		$this->product_details_hooks();

		add_action( 'woocommerce_before_quantity_input_field', function () {
			echo '<button type="button" class="qty-btn qty-minus">−</button>';
		} );

		add_action( 'woocommerce_after_quantity_input_field', function () {
			echo '<button type="button" class="qty-btn qty-plus">+</button>';
		} );
	}

	public function enqueue_styles(): void {
		wp_enqueue_style( 'univet-woocommerce', RS_ASSETS . '/css/woocommerce.min.css', [], RS_THEME_VERSION );
		wp_enqueue_script( 'univet-woocommerce', RS_ASSETS . '/js/woocommerce.min.js', [ 'jquery' ], RS_THEME_VERSION );
	}

	public function setup(): void {
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-slider' );
	}

	public function product_loop_hooks(): void {
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );

		remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
		remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
		remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
		remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
		remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
		remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
		remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
		remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );

		add_action( 'woocommerce_before_shop_loop', [ $this, 'loop_top_markup' ], 2 );
		add_filter( 'woocommerce_after_shop_loop_item', [ $this, 'product_loop' ], 10 );

		add_filter( 'loop_shop_columns', [ $this, 'loop_columns' ], 999 );
		add_filter( 'loop_shop_per_page', [ $this, 'product_per_page' ], 30 );

		add_filter( 'woocommerce_pagination_args', [ $this, 'pagination_args' ], 10, 1 );
	}

	public function loop_top_markup(): void {
		?>
        <div class="woocommerce-loop-top">
            <div class="woocommerce-result">
				<?php woocommerce_result_count(); ?>
            </div>
            <div class="woocommerce-ordering">
				<?php woocommerce_catalog_ordering(); ?>
            </div>
        </div>
		<?php
	}

	public function product_loop(): void {
		?>
        <div class="woocommerce-product-inner">
            <div class="product-thumbnail">
				<?php woocommerce_template_loop_product_thumbnail(); ?>
				<?php woocommerce_show_product_sale_flash(); ?>
                <div class="cart-button">
					<?php woocommerce_template_loop_add_to_cart(); ?>
                </div>
            </div>
            <div class="product-content">
				<?php woocommerce_template_loop_rating(); ?>
                <h4 class="product-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h4>
				<?php woocommerce_template_loop_price(); ?>
            </div>
        </div>
		<?php
	}

	public function loop_columns(): int {
		return (int) Theme_Helper::get_option( 'product_loop_per_row', 3 );
	}

	public function product_per_page(): int {
		return (int) Theme_Helper::get_option( 'product_loop_per_page', 12 );
	}

	public function pagination_args( $array ): array {
		$prev_icon = is_rtl() ? '<i class="ri-arrow-right-line"></i>' : '<i class="ri-arrow-left-line"></i>';
		$next_icon = is_rtl() ? '<i class="ri-arrow-left-line"></i>' : '<i class="ri-arrow-right-line"></i>';

		$array[ 'prev_text' ] = $prev_icon;
		$array[ 'next_text' ] = $next_icon;
		$array[ 'type' ]      = 'plain';

		return $array;
	}

	public function product_details_hooks(): void {
		add_action( 'woocommerce_before_single_product_summary', [ $this, 'single_summer_start' ], 0 );
		add_action( 'woocommerce_after_single_product_summary', [ $this, 'single_summer_end' ], 5 );

		add_filter( 'woocommerce_get_image_size_gallery_thumbnail', function ( $size ) {
			$size[ 'width' ]  = 150;
			$size[ 'height' ] = 150;
			$size[ 'crop' ]   = 1;

			return $size;
		} );

		$related_product = Theme_Helper::get_option( 'enable_related_product', true );

		if ( ! $related_product ) {
			remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
		}

		add_filter( 'woocommerce_output_related_products_args', [ $this, 'related_products_args' ], 20 );
	}

	public function single_summer_start(): void {
		echo '<div class="woocommerce-summary-wrap">';
	}

	public function single_summer_end(): void {
		echo '</div>';
	}

	public function related_products_args( $args ): array {
		$post_col      = Theme_Helper::get_option( 'related_product_per_row', 3 );
		$post_per_page = Theme_Helper::get_option( 'related_product_per_page', 3 );

		$args[ 'posts_per_page' ] = $post_per_page;
		$args[ 'columns' ]        = $post_col;

		return $args;
	}
}

new Woo_Setup();
