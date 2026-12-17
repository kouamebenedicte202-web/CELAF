<?php
/**
 * Univet functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Univet
 */

defined( 'ABSPATH' ) || exit;

/**
 * Define Constant
 */
define( 'RS_THEME_VERSION', '1.0.11' );
define( 'RS_PREFIX', 'univet_' );
define( 'RS_PATH', trailingslashit( get_template_directory() ) );
define( 'RS_URI', trailingslashit( esc_url( get_template_directory_uri() ) ) );
define( 'RS_ASSETS', RS_URI . 'assets' );
define( 'RS_INCLUDES', RS_PATH . 'includes' );
define( 'RS_ADMIN', RS_PATH . 'includes/admin' );

/**
 * Load Theme files
 */
require_once RS_INCLUDES . '/classes/class-theme-setup.php';
require_once RS_INCLUDES . '/classes/class-template-tags.php';
require_once RS_INCLUDES . '/classes/class-theme-helper.php';
require_once RS_INCLUDES . '/classes/class-comment-walker.php';
require_once RS_INCLUDES . '/customizer/class-customizer.php';
require_once RS_INCLUDES . '/classes/class-dynamic-scripts.php';

/**
 * Load Woocommerce
 */
if ( class_exists( 'Woocommerce' ) ) {
	require_once RS_INCLUDES . '/compatibility/class-woo-setup.php';
}

/**
 * TGM Activation.
 */
require_once RS_INCLUDES . '/tgm/class-tgm-plugin-activation.php';
require_once RS_INCLUDES . '/tgm/required-plugin.php';

/**
 * Admin Files
 */
if ( is_admin() ) {
	require_once RS_INCLUDES . '/licensing/class-theme-licenser.php';
	require_once RS_INCLUDES . '/ocdi/class-ocdi-config.php';
}
