<?php

namespace RSAddons\PostTypes;

defined( 'ABSPATH' ) || die();

class Program {

	public function __construct() {
		$this->register_cpt();
		$this->register_cpt_taxonomies();
	}

	public function register_cpt(): void {
		$cpt_slug = get_theme_mod( 'univet_program_cpt_slug', 'programs' );
		$cpt_slug = ! empty( $cpt_slug ) ? $cpt_slug : 'programs';

		register_post_type( 'program', [
			'labels'        => [
				'name'               => __( 'Programs', 'univet-addons' ),
				'singular_name'      => __( 'Program', 'univet-addons' ),
				'add_new'            => __( 'Add Program', 'univet-addons' ),
				'add_new_item'       => __( 'Add New Program', 'univet-addons' ),
				'edit_item'          => __( 'Edit Program', 'univet-addons' ),
				'new_item'           => __( 'New Program', 'univet-addons' ),
				'view_item'          => __( 'View Program', 'univet-addons' ),
				'view_items'         => __( 'View Programs', 'univet-addons' ),
				'search_items'       => __( 'Search Programs', 'univet-addons' ),
				'not_found'          => __( 'No Programs found', 'univet-addons' ),
				'not_found_in_trash' => __( 'No Programs found in Trash', 'univet-addons' ),
				'all_items'          => __( 'All Programs', 'univet-addons' ),
				'menu_name'          => __( 'Programs', 'univet-addons' ),
			],
			'public'        => true,
			'has_archive'   => true,
			'menu_position' => 20,
			'menu_icon'     => RSADDONS_ASSETS . 'img/menu-icon.png',
			'supports'      => [ 'title', 'editor', 'thumbnail', 'excerpt', 'elementor' ],
			'rewrite'       => [ 'slug' => $cpt_slug ],
		] );
	}

	// Taxonomies
	public function register_cpt_taxonomies(): void {
		$tax_slug = get_theme_mod( 'univet_program_level_tax_slug', 'level' );
		$tax_slug = ! empty( $tax_slug ) ? $tax_slug : 'level';

		register_taxonomy( 'program-level', 'program', [
			'labels'       => [
				'name'              => __( 'Levels', 'univet-addons' ),
				'singular_name'     => __( 'Level', 'univet-addons' ),
				'search_items'      => __( 'Search Levels', 'univet-addons' ),
				'all_items'         => __( 'All Levels', 'univet-addons' ),
				'parent_item'       => __( 'Parent Level', 'univet-addons' ),
				'parent_item_colon' => __( 'Parent Level:', 'univet-addons' ),
				'edit_item'         => __( 'Edit Level', 'univet-addons' ),
				'update_item'       => __( 'Update Level', 'univet-addons' ),
				'add_new_item'      => __( 'Add New Level', 'univet-addons' ),
				'new_item_name'     => __( 'New Level Name', 'univet-addons' ),
				'menu_name'         => __( 'Levels', 'univet-addons' ),
				'not_found'         => __( 'No Levels found', 'univet-addons' ),
				'back_to_items'     => __( 'Back to Levels', 'univet-addons' ),
			],
			'public'       => true,
			'hierarchical' => true,
			'rewrite'      => [ 'slug' => $tax_slug ],
		] );
	}
}
