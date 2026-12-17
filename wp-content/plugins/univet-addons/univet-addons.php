<?php
/**
 * Plugin Name: Univet Addons
 * Plugin URI: https://univet.rstheme.com/
 * Description: A companion plugin that extends the Univet WordPress Theme with custom elements, features, and integrations.
 * Version: 1.0.12
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Author: RSTheme
 * Author URI: https://rstheme.com/
 * Text Domain: univet-addons
 * Domain Path: /languages
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

namespace RSAddons;

use RSAddons\Classes\Admin_Dashboard;
use RSAddons\Classes\Ajax_Handler;
use RSAddons\Classes\CF7_Extender;
use RSAddons\Classes\Elementor_Init;
use RSAddons\Classes\Metaboxes;
use RSAddons\Classes\Post_Types;
use RSAddons\Classes\WP_Widgets;
use RSAddons\Helpers\Config;

defined( 'ABSPATH' ) || exit;

final class Plugin {

	protected static ?self $instance = null;

	const VERSION = '1.0.12';

	const MINIMUM_PHP_VERSION = '7.4';

	const MINIMUM_ELEMENTOR_VERSION = '3.33';

	private function __construct() {
		$this->define_constants();

		register_activation_hook( __FILE__, [ $this, 'on_plugin_activation' ] );

		add_action( 'plugins_loaded', [ $this, 'init_plugin' ] );
	}

	public static function init(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public function define_constants(): void {
		define( 'RSADDONS_VERSION', self::VERSION );
		define( 'RSADDONS_FILE', __FILE__ );
		define( 'RSADDONS_PATH', plugin_dir_path( RSADDONS_FILE ) );
		define( 'RSADDONS_URL', plugin_dir_url( RSADDONS_FILE ) );
		define( 'RSADDONS_ASSETS', trailingslashit( RSADDONS_URL . 'assets' ) );
		define( 'RSADDONS_INCLUDES', trailingslashit( RSADDONS_PATH . 'includes' ) );
		define( 'RSADDONS_ELEMENTOR', trailingslashit( RSADDONS_INCLUDES . 'elementor' ) );
	}

	public function on_plugin_activation(): void {
		// Load Config File
		require_once RSADDONS_INCLUDES . 'helpers/class-config.php';

		// Disable Elementor Default Schemes
		update_option( 'elementor_disable_color_schemes', 'yes' );
		update_option( 'elementor_disable_typography_schemes', 'yes' );

		$post_types = Config::get_post_types_maps();

		$elementor_cpts = get_option( 'elementor_cpt_support', [] );
		$elementor_cpts = array_unique( array_merge( $elementor_cpts, array_keys( $post_types ), [ 'post', 'page' ] ) );

		update_option( 'elementor_cpt_support', $elementor_cpts );

		// Flush Rewrite Rules
		flush_rewrite_rules();
	}

	public function init_plugin(): void {
		add_action( 'init', [ $this, 'init_text_domain' ] );

		if ( $this->is_compatible() ) {
			$this->include_files();
		}
	}

	public function init_text_domain(): void {
		load_plugin_textdomain( 'univet-addons', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}

	public function is_compatible(): bool {
		// Check if Elementor installed and activated
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_missing_main_plugin' ] );

			return false;
		}

		// Check for required Elementor version
		if ( ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );

			return false;
		}

		// Check for required PHP version
		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );

			return false;
		}

		return true;
	}

	public function admin_notice_missing_main_plugin(): void {
		if ( isset( $_GET[ 'activate' ] ) ) {
			unset( $_GET[ 'activate' ] );
		}

		$message = sprintf(
		/* translators: 1: Plugin name 2: Elementor */
			esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'univet-addons' ),
			'<strong>' . esc_html__( 'Univet Addons', 'univet-addons' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'univet-addons' ) . '</strong>'
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	public function admin_notice_minimum_elementor_version(): void {
		if ( isset( $_GET[ 'activate' ] ) ) {
			unset( $_GET[ 'activate' ] );
		}

		$message = sprintf(
		/* translators: 1: Plugin name 2: Elementor 3: Required Elementor version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'univet-addons' ),
			'<strong>' . esc_html__( 'Univet Addons', 'univet-addons' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'univet-addons' ) . '</strong>',
			self::MINIMUM_ELEMENTOR_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	public function admin_notice_minimum_php_version(): void {
		if ( isset( $_GET[ 'activate' ] ) ) {
			unset( $_GET[ 'activate' ] );
		}

		$message = sprintf(
		/* translators: 1: Plugin name 2: PHP 3: Required PHP version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'univet-addons' ),
			'<strong>' . esc_html__( 'Univet Addons', 'univet-addons' ) . '</strong>',
			'<strong>' . esc_html__( 'PHP', 'univet-addons' ) . '</strong>',
			self::MINIMUM_PHP_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	public function include_files(): void {
		// Load CMB2
		require_once RSADDONS_INCLUDES . 'vendor/CMB2/init.php';

		// Load Files
		require_once RSADDONS_INCLUDES . 'helpers/class-config.php';
		require_once RSADDONS_INCLUDES . 'classes/class-post-types.php';
		require_once RSADDONS_INCLUDES . 'classes/class-metaboxes.php';
		require_once RSADDONS_INCLUDES . 'classes/class-elementor-init.php';
		require_once RSADDONS_INCLUDES . 'classes/class-ajax-handler.php';
		require_once RSADDONS_INCLUDES . 'classes/class-wp-widgets.php';
		require_once RSADDONS_INCLUDES . 'marketing/manager.php';

		// Init Classes
		new Post_Types();
		new Metaboxes();
		new Elementor_Init();
		new Ajax_Handler();
		new WP_Widgets();

		// Admin Files
		if ( is_admin() ) {
			require_once RSADDONS_INCLUDES . 'classes/class-admin-dashboard.php';
			new Admin_Dashboard();
		}

		if ( class_exists( 'WPCF7' ) ) {
			require_once RSADDONS_INCLUDES . 'classes/class-cf7-extender.php';
			new CF7_Extender();
		}

		// Template Library
		require_once RSADDONS_INCLUDES . 'template-library/template-library.php';

	}
}

/**
 * Run The Plugin
 */
function rsaddons_plugin_loading(): Plugin {
	return Plugin::init();
}

rsaddons_plugin_loading();
