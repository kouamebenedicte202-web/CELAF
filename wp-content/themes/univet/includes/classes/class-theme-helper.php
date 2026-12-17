<?php

namespace Univet\Classes;

defined( 'ABSPATH' ) || exit;


class Theme_Helper {

	public static function get_option( $key, $default = '' ) {
		$prefix     = RS_PREFIX;
		$option_key = $prefix . $key;

		return get_theme_mod( $option_key, $default );
	}

	public static function get_meta( $prefix_key, $meta_key, $default = '', $id = '' ) {
		if ( ! $id ) {
			$id = get_the_ID();
		}

		$meta_boxes = get_post_meta( $id, $prefix_key, true );

		return ( isset( $meta_boxes[ $meta_key ] ) ) ? $meta_boxes[ $meta_key ] : $default;
	}

	public static function is_elementor_page(): bool {
		global $post;

		if ( empty( $post ) || ! isset( $post->ID ) ) {
			return false;
		}

		if ( ! class_exists( '\Elementor\Plugin' ) ) {
			return false;
		}

		$document = \Elementor\Plugin::$instance->documents->get( $post->ID );

		return $document && $document->is_built_with_elementor();
	}

	public static function content_sidebar(): string {
		$sidebar = 'right-sidebar';

		if ( is_page() ) {
			$sidebar = 'no-sidebar';
		} elseif ( is_single() && 'post' === get_post_type() ) {
			$sidebar = self::get_option( 'blog_details_sidebar', 'right-sidebar' );
		} elseif ( ! is_page() ) {
			$sidebar = self::get_option( 'blog_archive_sidebar', 'right-sidebar' );
		}

		if ( ! is_active_sidebar( 'primary_sidebar' ) ) {
			$sidebar = 'no-sidebar';
		}

		return $sidebar;
	}

	public static function container(): void {
		$classes         = [ 'univet-container' ];
		$content_sidebar = self::content_sidebar();
		if ( 'left-sidebar' === $content_sidebar || 'right-sidebar' === $content_sidebar ) {
			$classes[] = 'has-sidebar ' . $content_sidebar;
		} elseif ( 'no-sidebar' === $content_sidebar ) {
			$classes[] = 'no-sidebar';
		}

		echo esc_attr( implode( ' ', $classes ) );
	}

	public static function pagination(): void {
		$prev_icon = is_rtl() ? '<i class="ri-arrow-right-line"></i>' : '<i class="ri-arrow-left-line"></i>';
		$next_icon = is_rtl() ? '<i class="ri-arrow-left-line"></i>' : '<i class="ri-arrow-right-line"></i>';

		the_posts_pagination( [
			'class'     => 'univet-pagination',
			'prev_text' => $prev_icon,
			'next_text' => $next_icon,
		] );
	}

	public static function get_page_title(): string {
		$custom_title = '';
		$title        = '';

		if ( is_page() && ! is_home() ) {
			$page_title_type   = self::get_meta( '_univet_page_meta', 'page_title_type', 'default' );
			$page_custom_title = self::get_meta( '_univet_page_meta', 'page_custom_title', '' );

			if ( 'custom' === $page_title_type && ! empty( $page_custom_title ) ) {
				$custom_title = $page_custom_title;
			}
		} elseif ( is_single() ) {
			$post_title_type   = self::get_meta( '_univet_post_meta', 'post_title_type', 'default' );
			$post_custom_title = self::get_meta( '_univet_post_meta', 'post_custom_title', '' );

			if ( 'custom' === $post_title_type && ! empty( $post_custom_title ) ) {
				$custom_title = $post_custom_title;
			}
		}

		if ( is_home() ) {
			$title = self::get_option( 'blog_archive_title', __( 'Latest News', 'univet' ) );
		} elseif ( is_search() ) {
			$title = esc_html__( 'Search Results for: ', 'univet' ) . get_search_query();
		} elseif ( is_archive() ) {
			if ( class_exists( 'WooCommerce' ) && is_shop() ) {
				$shop_id = get_option( 'woocommerce_shop_page_id', '' );
				$title   = get_the_title( $shop_id );
			} else {
				$title = strip_tags( get_the_archive_title() );
			}
		} elseif ( ! empty( $custom_title ) ) {
			$title = $custom_title;
		} elseif ( is_404() ) {
			$title = esc_html__( 'Page Not Found', 'univet' );
		} else {
			$title = get_the_title();
		}

		return $title;
	}

	public static function get_site_logo( $type ): string {
		$primary_logo   = self::get_option( 'primary_logo', RS_ASSETS . '/img/logo.png' );
		$secondary_logo = self::get_option( 'secondary_logo', RS_ASSETS . '/img/logo.png' );

		$logo = RS_ASSETS . '/img/logo.png';

		switch ( $type ) {
			case 'primary':
				if ( ! empty( $primary_logo ) ) {
					$logo = $primary_logo;
				}
				break;
			case 'secondary':
				if ( ! empty( $secondary_logo ) ) {
					$logo = $secondary_logo;
				}
				break;
		}

		return '<img src="' . esc_url( $logo ) . '" alt="' . esc_html( get_bloginfo() ) . '"/>';
	}

	public static function has_license(): bool {
		$license = get_option( 'UnivetWordPressTheme_lic_Key', '' );

		return ! empty( $license );
	}

	public static function get_rstb_nav_walker() {
		if ( class_exists( '\FancyPostGrid\Pro\RsTemplateBuilder\Helpers\Nav_Walker' ) ) {
			return new \FancyPostGrid\Pro\RsTemplateBuilder\Helpers\Nav_Walker();
		}

		if ( class_exists( '\RsTemplateBuilder\Helpers\Nav_Walker' ) ) {
			return new \RsTemplateBuilder\Helpers\Nav_Walker();
		}

		return null;
	}
}
