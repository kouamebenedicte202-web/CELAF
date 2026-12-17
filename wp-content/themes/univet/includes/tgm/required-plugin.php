<?php
/**
 * Required Plugin for Univet theme
 *
 * @package Univet
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'No direct script access allowed' );
}

function univet_required_plugin(): array {
	return [
		[
			'name'     => esc_html__( 'Elementor', 'univet' ),
			'slug'     => 'elementor',
			'required' => true,
		],
		[
			'name'     => esc_html__( 'RS Template Builder', 'univet' ),
			'slug'     => 'rs-template-builder',
			'required' => true,
		],
		[
			'name'     => esc_html__( 'Univet Addons', 'univet' ),
			'slug'     => 'univet-addons',
			'source'   => 'https://rstheme.com/products/demo-data/univet/plugins/univet-addons.zip',
			'required' => true,
			'version'  => '1.0.12',
		],
		[
			'name'     => esc_html__( 'Slider Revolution', 'univet' ),
			'slug'     => 'revslider',
			'source'   => 'https://rstheme.com/products/demo-data/revslider.zip',
			'required' => true,
			'version'  => '6.8.2',
		],
		[
			'name'     => esc_html__( 'Breadcrumb NavXT', 'univet' ),
			'slug'     => 'breadcrumb-navxt',
			'required' => true,
		],
		[
			'name'     => esc_html__( 'One Click Demo Import', 'univet' ),
			'slug'     => 'one-click-demo-import',
			'required' => true,
		],
		[
			'name'     => esc_html__( 'Contact Form 7', 'univet' ),
			'slug'     => 'contact-form-7',
			'required' => true,
		],		
		[
			'name'     => esc_html__( 'CompactForm Form Builder', 'univet' ),
			'slug'     => 'compactform',
			'required' => true,
		],

		[
			'name'     => esc_html__( 'Ultimate Data Table Addon For Elementor', 'univet' ),
			'slug'     => 'ultimate-data-table-addon-for-elementor',
			'required' => true,
		],
	];
}

add_action( 'tgmpa_register', function () {
	$plugins = univet_required_plugin();

	$config = [
		'id'           => 'univet_theme_plugins',
		'default_path' => '',
		'menu'         => 'univet-required-plugins',
		'capability'   => 'manage_options',
		'has_notices'  => true,
		'dismissable'  => true,
		'dismiss_msg'  => '',
		'is_automatic' => true,
		'message'      => '',
		'strings'      => [
			'menu_title' => esc_html__( 'Required Plugins', 'univet' ),
			'page_title' => esc_html__( 'Required Plugins', 'univet' ),
		],
	];

	tgmpa( $plugins, $config );
} );
