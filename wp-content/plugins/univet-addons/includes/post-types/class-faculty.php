<?php

namespace RSAddons\PostTypes;

defined( 'ABSPATH' ) || die();

class Faculty {

	public function __construct() {
		$this->register_cpt();
	}

	public function register_cpt(): void {
		$cpt_slug = get_theme_mod( 'univet_faculty_cpt_slug', 'faculties' );
		$cpt_slug = ! empty( $cpt_slug ) ? $cpt_slug : 'faculties';

		register_post_type( 'faculty', [
			'labels'        => [
				'name'               => __( 'Faculties', 'univet-addons' ),
				'singular_name'      => __( 'Faculty', 'univet-addons' ),
				'add_new'            => __( 'Add Faculty', 'univet-addons' ),
				'add_new_item'       => __( 'Add New Faculty', 'univet-addons' ),
				'edit_item'          => __( 'Edit Faculty', 'univet-addons' ),
				'new_item'           => __( 'New Faculty', 'univet-addons' ),
				'view_item'          => __( 'View Faculty', 'univet-addons' ),
				'view_items'         => __( 'View Faculties', 'univet-addons' ),
				'search_items'       => __( 'Search Faculties', 'univet-addons' ),
				'not_found'          => __( 'No Faculties found', 'univet-addons' ),
				'not_found_in_trash' => __( 'No Faculties found in Trash', 'univet-addons' ),
				'all_items'          => __( 'All Faculties', 'univet-addons' ),
				'menu_name'          => __( 'Faculties', 'univet-addons' ),
			],
			'public'        => true,
			'has_archive'   => true,
			'menu_position' => 20,
			'menu_icon'     => RSADDONS_ASSETS . 'img/menu-icon.png',
			'supports'      => [ 'title', 'editor', 'thumbnail', 'excerpt', 'elementor' ],
			'rewrite'       => [ 'slug' => $cpt_slug ],
		] );
	}
}
