<?php

namespace Univet\Classes;

defined( 'ABSPATH' ) || exit;

/**
 * Initial setup for this theme
 */
class Theme_Setup {

	public function __construct() {
		add_action( 'after_setup_theme', [ $this, 'setup_theme' ] );
		add_action( 'widgets_init', [ $this, 'register_theme_sidebar' ] );
		add_action( 'init', [ $this, 'register_theme_menu' ] );

		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_styles' ], 15 );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ], 15 );

		$no_nav_walker = ! class_exists( '\RsTemplateBuilder\Helpers\Nav_Walker' ) && ! class_exists( 'FancyPostGrid\Pro\RsTemplateBuilder\Helpers\Nav_Walker' );

		if ( $no_nav_walker ) {
			add_filter( 'nav_menu_item_title', [ $this, 'add_submenu_toggle_icon' ], 10, 4 );
			add_filter( 'nav_menu_link_attributes', [ $this, 'add_menu_item_link_class' ], 10, 3 );
		}

		add_action( 'after_switch_theme', [ $this, 'disable_elementor_default_schemes' ] );
	}

	public function setup_theme(): void {
		load_theme_textdomain( 'univet', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );

		add_theme_support( 'title-tag' );

		add_theme_support( 'post-thumbnails' );

		add_theme_support(
			'html5',
			[
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'script',
				'style',
			]
		);

		add_theme_support( 'customize-selective-refresh-widgets' );

		add_theme_support( 'align-wide' );

		$this->set_content_width();

		remove_theme_support( 'widgets-block-editor' );

		add_theme_support( 'rstb-theme-support' );
	}

	public function set_content_width(): void {
		global $content_width;

		if ( isset( $content_width ) ) {
			return;
		}

		$default_width = ( 'no-sidebar' === Theme_Helper::content_sidebar() ) ? 1290 : 850;

		$content_width = apply_filters( 'univet_content_width', $default_width );
	}

	public function register_theme_sidebar(): void {
		register_sidebar(
			[
				'name'          => esc_html__( 'Primary Sidebar', 'univet' ),
				'id'            => 'primary_sidebar',
				'description'   => esc_html__( 'Add widgets here.', 'univet' ),
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h4 class="widget-title">',
				'after_title'   => '</h4>',
			]
		);
	}

	public function register_theme_menu(): void {
		register_nav_menus( [
			'primary_menu' => esc_html__( 'Primary Menu', 'univet' ),
			'mobile_menu'  => esc_html__( 'Mobile Menu', 'univet' ),
		] );
	}

	public function enqueue_styles(): void {
		if ( ! class_exists( '\RSTB\RS_Template_Builder' ) || ! class_exists( '\Elementor\Plugin' ) ) {
			wp_enqueue_style( 'rstb-frontend', RS_ASSETS . '/vendor/rstb/rstb-frontend.min.css', [], '1.0.1' );
		}

		wp_enqueue_style( 'remixicon', RS_ASSETS . '/vendor/remixicon/style.css', [], '4.6.0' );
		wp_enqueue_style( 'univet', RS_ASSETS . '/css/theme.min.css', [], RS_THEME_VERSION );
	}

	public function enqueue_scripts(): void {
		if ( ! class_exists( '\RSTB\RS_Template_Builder' ) || ! class_exists( '\Elementor\Plugin' ) ) {
			wp_enqueue_script( 'rstb-frontend', RS_ASSETS . '/vendor/rstb/rstb-frontend.min.js', [ 'jquery' ], '1.0.1', true );
		}

		wp_enqueue_script( 'univet', RS_ASSETS . '/js/theme.min.js', [ 'jquery' ], RS_THEME_VERSION, true );

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}

	public function add_submenu_toggle_icon( $title, $item, $args, $depth ) {
		$title = '<span class="menu-item-text">' . $title . '</span>';

		if ( in_array( 'menu-item-has-children', $item->classes, true ) ) {
			$title .= '<span class="sub-menu-icon"><i class="ri-arrow-down-s-line"></i></span>';
		}

		return $title;
	}

	public function add_menu_item_link_class( $atts, $item, $args ) {
		$atts[ 'class' ] = ( isset( $atts[ 'class' ] ) ? $atts[ 'class' ] . ' ' : '' ) . 'menu-item-link';

		return $atts;
	}

	public function disable_elementor_default_schemes() {
		update_option( 'elementor_disable_color_schemes', 'yes' );
		update_option( 'elementor_disable_typography_schemes', 'yes' );
	}
}

new Theme_Setup();