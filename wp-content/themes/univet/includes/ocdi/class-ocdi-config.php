<?php

namespace Univet\OCDI;

defined( 'ABSPATH' ) || exit;

class OCDI_Config {

	public function __construct() {
		add_filter( 'ocdi/plugin_page_setup', [ $this, 'plugin_page_setup' ] );
		add_filter( 'ocdi/plugin_intro_text', [ $this, 'plugin_intro_text' ] );
		add_filter( 'ocdi/import_files', [ $this, 'import_files' ] );
		add_action( 'ocdi/before_widgets_import', [ $this, 'before_widgets_import' ] );
		add_action( 'ocdi/after_import', [ $this, 'after_import_demo' ] );
		add_filter( 'ocdi/register_plugins', [ $this, 'register_plugins' ] );
	}

	public function plugin_page_setup( $default_settings ): array {
		$default_settings[ 'capability' ] = 'manage_options';
		$default_settings[ 'menu_slug' ]  = 'univet-demo-import';

		return $default_settings;
	}

	public function plugin_intro_text(): string {
		ob_start();
		?>
        <div class="ocdi__intro-text">
			<?php
			esc_html_e(
				'Import any of the demo sites below. This feature is recommended for fresh installations. Please do not refresh the page while the demo data is being imported.',
				'univet'
			);
			?>
        </div>
		<?php
		return ob_get_clean();
	}

	public function import_files(): array {
		$demos_array = [];
		$demos       = $this->demo_files();

		foreach ( $demos as $value ) {
			$demos_array[] = [
				'import_file_name'           => $value[ 'name' ],
				'categories'                 => $value[ 'categories' ],
				'import_file_url'            => $value[ 'content' ],
				'import_widget_file_url'     => $value[ 'widgets' ],
				'import_customizer_file_url' => $value[ 'customizer' ],
				'import_preview_image_url'   => $value[ 'preview' ],
				'preview_url'                => $value[ 'preview_url' ],
				'elementor_kit'              => $value[ 'elementor_kit' ],
				'revslider'                  => $value[ 'revslider' ],
				'onepage'                    => $value[ 'onepage' ],
			];
		}

		return $demos_array;
	}

	public function before_widgets_import( $selected_import ): void {
		update_option( 'sidebars_widgets', [ 'wp_inactive_widgets' => [] ] );
	}

	public function after_import_demo( $selected_import ): void {
		// Set Menus
		$main_menu   = wp_get_nav_menu_object( 'Main Menu' );
		$mobile_menu = wp_get_nav_menu_object( 'Mobile Menu' );

		set_theme_mod( 'nav_menu_locations', [
			'primary_menu' => $main_menu ? $main_menu->term_id : 0,
			'mobile_menu'  => $mobile_menu ? $mobile_menu->term_id : 0,
		] );

		$front_page_title = ! empty( $selected_import[ 'onepage' ] ) ? 'Onepage' : 'Home';
		$blog_page_title  = 'Blog';

		$front_page = get_posts( [
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'title'          => $front_page_title,
			'fields'         => 'ids',
		] );

		$blog_page = get_posts( [
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'title'          => $blog_page_title,
			'fields'         => 'ids',
		] );


		update_option( 'show_on_front', 'page' );

		if ( ! empty( $front_page ) ) {
			update_option( 'page_on_front', $front_page[ 0 ] );
		}

		if ( ! empty( $blog_page ) ) {
			update_option( 'page_for_posts', $blog_page[ 0 ] );
		}

		if ( ! empty( $selected_import[ 'elementor_kit' ] ) && class_exists( '\Elementor\Plugin' ) ) {
			$kit = $this->download_demo_file( 'kits', $selected_import[ 'elementor_kit' ] );
			if ( $kit ) {
				$import_export_module = \Elementor\Plugin::$instance->app->get_component( 'import-export' );
				$import_export_module->import_kit( $kit, [ 'referrer' => 'remote' ] );
				wp_delete_file( $kit );
			}
		}

		if ( ! empty( $selected_import[ 'revslider' ] ) && class_exists( 'RevSliderSlider' ) ) {
			$slider = $this->download_demo_file( 'sliders', $selected_import[ 'revslider' ] );
			if ( $slider ) {
				$rev_slider_obj = new \RevSliderSlider();
				$rev_slider_obj->importSliderFromPost( true, true, $slider );
				wp_delete_file( $slider );
			}
		}

		// Disable Elementor Default schemes
		update_option( 'elementor_disable_color_schemes', 'yes' );
		update_option( 'elementor_disable_typography_schemes', 'yes' );
	}

	/**
	 * Downloads a demo zip (Elementor kit or slider) from the RSTheme server to a temp file.
	 *
	 * @return string|false Path to the downloaded zip, or false on failure.
	 */
	private function download_demo_file( $folder, $file ) {
		if ( ! is_string( $file ) || ! preg_match( '/^[\w-]+\.zip$/', $file ) ) {
			return false;
		}
		if ( ! function_exists( 'download_url' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}
		$tmp = download_url( 'https://rstheme.com/products/demo-data/univet/' . $folder . '/' . $file, 300 );
		if ( is_wp_error( $tmp ) ) {
			return false;
		}
		$zip = preg_replace( '/\.[^.\/\\\\]*$/', '', $tmp ) . '.zip';
		if ( $zip !== $tmp && ! @rename( $tmp, $zip ) ) {
			$zip = $tmp;
		}
		return $zip;
	}

	public function register_plugins( $plugins ): array {
		$theme_plugins = univet_required_plugin();

		return array_merge( $plugins, $theme_plugins );
	}

	public function demo_files(): array {
		return [
			[
				'name'          => 'Blue University',
				'categories'    => [ 'Blue' ],
				'content'       => 'https://rstheme.com/products/demo-data/univet/ocdi/blue/content.xml',
				'widgets'       => 'https://rstheme.com/products/demo-data/univet/ocdi/blue/widgets.wie',
				'customizer'    => 'https://rstheme.com/products/demo-data/univet/ocdi/blue/customizer.dat',
				'preview'       => 'https://rstheme.com/products/demo-data/univet/ocdi/blue/screen.png',
				'preview_url'   => 'https://univet.rstheme.com/blue/',
				'elementor_kit' => 'blue-kit.zip',
				'revslider'     => 'blue-slider.zip',
				'onepage'       => false,
			],
			[
				'name'          => 'Green One University',
				'categories'    => [ 'Green' ],
				'content'       => 'https://rstheme.com/products/demo-data/univet/ocdi/green-one/content.xml',
				'widgets'       => 'https://rstheme.com/products/demo-data/univet/ocdi/green-one/widgets.wie',
				'customizer'    => 'https://rstheme.com/products/demo-data/univet/ocdi/green-one/customizer.dat',
				'preview'       => 'https://rstheme.com/products/demo-data/univet/ocdi/green-one/screen.png',
				'preview_url'   => 'https://univet.rstheme.com/green-one/',
				'elementor_kit' => 'green-one-kit.zip',
				'revslider'     => 'green-one-slider.zip',
				'onepage'       => false,
			],
			[
				'name'          => 'Red One University',
				'categories'    => [ 'Red' ],
				'content'       => 'https://rstheme.com/products/demo-data/univet/ocdi/red-one/content.xml',
				'widgets'       => 'https://rstheme.com/products/demo-data/univet/ocdi/red-one/widgets.wie',
				'customizer'    => 'https://rstheme.com/products/demo-data/univet/ocdi/red-one/customizer.dat',
				'preview'       => 'https://rstheme.com/products/demo-data/univet/ocdi/red-one/screen.png',
				'preview_url'   => 'https://univet.rstheme.com/red-one/',
				'elementor_kit' => 'red-one-kit.zip',
				'revslider'     => 'red-one-slider.zip',
				'onepage'       => false,
			],
			[
				'name'          => 'Cyan University',
				'categories'    => [ 'Cyan' ],
				'content'       => 'https://rstheme.com/products/demo-data/univet/ocdi/cyan/content.xml',
				'widgets'       => 'https://rstheme.com/products/demo-data/univet/ocdi/cyan/widgets.wie',
				'customizer'    => 'https://rstheme.com/products/demo-data/univet/ocdi/cyan/customizer.dat',
				'preview'       => 'https://rstheme.com/products/demo-data/univet/ocdi/cyan/screen.png',
				'preview_url'   => 'https://univet.rstheme.com/cyan/',
				'elementor_kit' => 'cyan-kit.zip',
				'revslider'     => false,
				'onepage'       => false,
			],
			[
				'name'          => 'Global University',
				'categories'    => [ 'Global' ],
				'content'       => 'https://rstheme.com/products/demo-data/univet/ocdi/global/content.xml',
				'widgets'       => 'https://rstheme.com/products/demo-data/univet/ocdi/global/widgets.wie',
				'customizer'    => 'https://rstheme.com/products/demo-data/univet/ocdi/global/customizer.dat',
				'preview'       => 'https://rstheme.com/products/demo-data/univet/ocdi/global/screen.png',
				'preview_url'   => 'https://univet.rstheme.com/global/',
				'elementor_kit' => 'global-kit.zip',
				'revslider'     => false,
				'onepage'       => false,
			],
			[
				'name'          => 'Green Two University',
				'categories'    => [ 'Green' ],
				'content'       => 'https://rstheme.com/products/demo-data/univet/ocdi/green-two/content.xml',
				'widgets'       => 'https://rstheme.com/products/demo-data/univet/ocdi/green-two/widgets.wie',
				'customizer'    => 'https://rstheme.com/products/demo-data/univet/ocdi/green-two/customizer.dat',
				'preview'       => 'https://rstheme.com/products/demo-data/univet/ocdi/green-two/screen.png',
				'preview_url'   => 'https://univet.rstheme.com/green-two/',
				'elementor_kit' => 'green-two-kit.zip',
				'revslider'     => 'green-two-slider.zip',
				'onepage'       => false,
			],
			[
				'name'          => 'Red Two University',
				'categories'    => [ 'Red' ],
				'content'       => 'https://rstheme.com/products/demo-data/univet/ocdi/red-two/content.xml',
				'widgets'       => 'https://rstheme.com/products/demo-data/univet/ocdi/red-two/widgets.wie',
				'customizer'    => 'https://rstheme.com/products/demo-data/univet/ocdi/red-two/customizer.dat',
				'preview'       => 'https://rstheme.com/products/demo-data/univet/ocdi/red-two/screen.png',
				'preview_url'   => 'https://univet.rstheme.com/red-two/',
				'elementor_kit' => 'red-two-kit.zip',
				'revslider'     => false,
				'onepage'       => false,
			],
			[
				'name'          => 'Blue University RTL',
				'categories'    => [ 'Blue', 'RTL' ],
				'content'       => 'https://rstheme.com/products/demo-data/univet/ocdi/blue-rtl/content.xml',
				'widgets'       => 'https://rstheme.com/products/demo-data/univet/ocdi/blue-rtl/widgets.wie',
				'customizer'    => 'https://rstheme.com/products/demo-data/univet/ocdi/blue-rtl/customizer.dat',
				'preview'       => 'https://rstheme.com/products/demo-data/univet/ocdi/blue-rtl/screen.png',
				'preview_url'   => 'https://univet.rstheme.com/blue-rtl/',
				'elementor_kit' => 'blue-rtl-kit.zip',
				'revslider'     => 'blue-rtl-slider.zip',
				'onepage'       => false,
			],
			[
				'name'          => 'Red School',
				'categories'    => [ 'Red' ],
				'content'       => 'https://rstheme.com/products/demo-data/univet/ocdi/red-school/content.xml',
				'widgets'       => 'https://rstheme.com/products/demo-data/univet/ocdi/red-school/widgets.wie',
				'customizer'    => 'https://rstheme.com/products/demo-data/univet/ocdi/red-school/customizer.dat',
				'preview'       => 'https://rstheme.com/products/demo-data/univet/ocdi/red-school/screen.png',
				'preview_url'   => 'https://univet.rstheme.com/red-school/',
				'elementor_kit' => 'red-school-kit.zip',
				'revslider'     => 'red-school-slider.zip',
				'onepage'       => false,
			],
			[
				'name'          => 'Blue Two',
				'categories'    => [ 'Blue' ],
				'content'       => 'https://rstheme.com/products/demo-data/univet/ocdi/blue-two/content.xml',
				'widgets'       => 'https://rstheme.com/products/demo-data/univet/ocdi/blue-two/widgets.wie',
				'customizer'    => 'https://rstheme.com/products/demo-data/univet/ocdi/blue-two/customizer.dat',
				'preview'       => 'https://rstheme.com/products/demo-data/univet/ocdi/blue-two/screen.png',
				'preview_url'   => 'https://univet.rstheme.com/blue-two/',
				'elementor_kit' => 'blue-two-kit.zip',
				'revslider'     => 'blue-two-slider.zip',
				'onepage'       => false,
			],			
			[
				'name'          => 'Red College',
				'categories'    => [ 'Red College' ],
				'content'       => 'https://rstheme.com/products/demo-data/univet/ocdi/college/content.xml',
				'widgets'       => 'https://rstheme.com/products/demo-data/univet/ocdi/college/widgets.wie',
				'customizer'    => 'https://rstheme.com/products/demo-data/univet/ocdi/college/customizer.dat',
				'preview'       => 'https://rstheme.com/products/demo-data/univet/ocdi/college/screen.png',
				'preview_url'   => 'https://univet.rstheme.com/college/',
				'elementor_kit' => 'college-kit.zip',
				'revslider'     => false,
				'onepage'       => false,
			],
			[
				'name'          => 'Dark Red University',
				'categories'    => [ 'Dark Red' ],
				'content'       => 'https://rstheme.com/products/demo-data/univet/ocdi/dark-red/content.xml',
				'widgets'       => 'https://rstheme.com/products/demo-data/univet/ocdi/dark-red/widgets.wie',
				'customizer'    => 'https://rstheme.com/products/demo-data/univet/ocdi/dark-red/customizer.dat',
				'preview'       => 'https://rstheme.com/products/demo-data/univet/ocdi/dark-red/screen.png',
				'preview_url'   => 'https://univet.rstheme.com/dark-red/',
				'elementor_kit' => 'dark-red-kit.zip',
				'revslider'     => 'dark-red-slider.zip',
				'onepage'       => false,
			],
			[
				'name'          => 'Blue Academy',
				'categories'    => [ 'Blue Academy' ],
				'content'       => 'https://rstheme.com/products/demo-data/univet/ocdi/blue-academy/content.xml',
				'widgets'       => 'https://rstheme.com/products/demo-data/univet/ocdi/blue-academy/widgets.wie',
				'customizer'    => 'https://rstheme.com/products/demo-data/univet/ocdi/blue-academy/customizer.dat',
				'preview'       => 'https://rstheme.com/products/demo-data/univet/ocdi/blue-academy/screen.png',
				'preview_url'   => 'https://univet.rstheme.com/univet-academic-blue/',
				'elementor_kit' => 'blue-academy-kit.zip',
				'revslider'     => false,
				'onepage'       => false,
			],
		];
	}
}

new OCDI_Config();