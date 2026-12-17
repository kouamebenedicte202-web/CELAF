<?php

namespace RSAddons\Classes;

use RSAddons\Helpers\Config;

defined( 'ABSPATH' ) || die();

class Elementor_Init {

	/**
	 * Cached inactive widgets
	 *
	 * @var array|null
	 */
	private $inactive_widgets = null;

	/**
	 * Cached inactive extensions
	 *
	 * @var array|null
	 */
	private $inactive_extensions = null;

	public function __construct() {
		add_action( 'elementor/elements/categories_registered', [ $this, 'add_category' ] );
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
		add_action( 'elementor/init', [ $this, 'init_extensions' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'register_widgets_assets' ] );
		add_action( 'elementor/editor/after_enqueue_styles', [ $this, 'elementor_editor_css' ] );

		add_filter( 'body_class', [ $this, 'heading_gsap_off' ] );

		// Allow SVG
		add_filter( 'upload_mimes', function ( $mimes ) {
			$mimes[ 'svg' ] = 'image/svg+xml';

			return $mimes;
		} );
	}

	public function add_category( $elements_manager ): void {
		$elements_manager->add_category(
			'univet-addons',
			[
				'title' => __( 'Univet Addons', 'univet-addons' ),
				'icon'  => 'fa fa-smile-o',
			]
		);
	}

	public function register_widgets( $widgets_manager ): void {
		require_once RSADDONS_INCLUDES . 'abstracts/abstract-widget-base.php';
		require_once RSADDONS_INCLUDES . 'traits/trait-button-helper.php';
		require_once RSADDONS_INCLUDES . 'traits/trait-swiper-config.php';
		require_once RSADDONS_INCLUDES . 'traits/trait-event-date-format.php';

		$widget_map       = Config::get_widgets_map();
		$inactive_widgets = $this->get_inactive_widgets();

		foreach ( $widget_map as $slug => $data ) {
			if ( in_array( $slug, $inactive_widgets, true ) ) {
				continue;
			}

			$class = $this->load_component( 'widgets', $slug );

			if ( $class && class_exists( $class ) ) {
				$widgets_manager->register( new $class() );
			}
		}
	}

	public function init_extensions(): void {
		$extensions_map      = Config::get_extensions_map();
		$inactive_extensions = $this->get_inactive_extensions();

		foreach ( $extensions_map as $slug => $data ) {
			if ( in_array( $slug, $inactive_extensions, true ) ) {
				continue;
			}

			$class = $this->load_component( 'extensions', $slug );

			if ( $class && class_exists( $class ) ) {
				new $class();
			}
		}
	}

	public function register_widgets_assets(): void {
		$this->register_vendor_assets();
		$this->register_global_assets();
		$this->register_widget_specific_assets();
	}

	public function elementor_editor_css(): void {
		wp_enqueue_style(
			'rs-elementor-editor-css',
			RSADDONS_ASSETS . 'admin/css/elementor-editor.min.css',
			[],
			RSADDONS_VERSION
		);
	}

	public function heading_gsap_off( $classes ): array {
		$inactive_extensions = $this->get_inactive_extensions();

		if ( in_array( 'heading-split-ani', $inactive_extensions, true ) ) {
			$classes[] = 'heading-gsap-off';
		}

		return $classes;
	}

	private function get_inactive_widgets(): array {
		if ( $this->inactive_widgets === null ) {
			$inactive               = get_option( Config::$inactive_widgets_key, [] );
			$this->inactive_widgets = is_array( $inactive ) ? $inactive : [];
		}

		return $this->inactive_widgets;
	}

	private function get_inactive_extensions(): array {
		if ( $this->inactive_extensions === null ) {
			$inactive                  = get_option( Config::$inactive_extensions_key, [] );
			$this->inactive_extensions = is_array( $inactive ) ? $inactive : [];
		}

		return $this->inactive_extensions;
	}

	/**
	 * Load a component
	 *
	 * @return string|null Full class name or null if not found.
	 */
	private function load_component( $type, $slug ) {
		$file_name = 'class-' . str_replace( '_', '-', $slug ) . '.php';
		$file_path = RSADDONS_INCLUDES . $type . '/' . $file_name;

		if ( ! file_exists( $file_path ) ) {
			return null;
		}

		include_once $file_path;

		$class_name = $this->slug_to_class_name( $slug );
		$namespace  = $type === 'widgets' ? 'Widgets' : 'Extensions';

		return "\\RSAddons\\{$namespace}\\{$class_name}";
	}

	private function slug_to_class_name( $slug ): string {
		return str_replace( ' ', '_', ucwords( str_replace( [ '-', '_' ], ' ', $slug ) ) );
	}

	private function register_global_assets(): void {
		wp_register_style(
			'rs-frontend',
			RSADDONS_ASSETS . 'css/frontend.min.css',
			[],
			RSADDONS_VERSION
		);

		wp_register_script(
			'rs-frontend',
			RSADDONS_ASSETS . 'js/frontend.min.js',
			[ 'jquery' ],
			RSADDONS_VERSION,
			true
		);

		wp_register_script(
			'rs-swiper-init',
			RSADDONS_ASSETS . 'js/swiper-init.min.js',
			[ 'jquery', 'rs-swiper' ],
			RSADDONS_VERSION,
			true
		);
	}

	private function register_widget_specific_assets(): void {
		$widget_map = Config::get_widgets_map();

		foreach ( $widget_map as $slug => $data ) {
			$handle = str_replace( '_', '-', $slug );

			if ( ! empty( $data[ 'css' ] ) ) {
				wp_register_style(
					"rs-{$slug}",
					RSADDONS_ASSETS . "css/{$handle}.min.css",
					[],
					RSADDONS_VERSION
				);
			}

			if ( ! empty( $data[ 'js' ] ) ) {
				wp_register_script(
					"rs-{$slug}",
					RSADDONS_ASSETS . "js/{$handle}.min.js",
					[ 'jquery' ],
					RSADDONS_VERSION,
					true
				);
			}
		}
	}

	private function register_vendor_assets(): void {
		$vendor_assets = Config::get_vendor_assets();

		foreach ( $vendor_assets as $key => $config ) {
			$handle = $config[ 'handle' ] ?? $key;

			if ( $config[ 'type' ] === 'style' ) {
				wp_register_style(
					$handle,
					RSADDONS_ASSETS . 'vendor/' . $config[ 'path' ],
					$config[ 'deps' ] ?? [],
					$config[ 'version' ]
				);
			} else {
				wp_register_script(
					$handle,
					RSADDONS_ASSETS . 'vendor/' . $config[ 'path' ],
					$config[ 'deps' ] ?? [],
					$config[ 'version' ],
					$config[ 'in_footer' ] ?? true
				);
			}
		}
	}
}