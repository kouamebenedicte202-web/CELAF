<?php

namespace RSAddons\PostTypes;

defined( 'ABSPATH' ) || die();

class Department {

	public function __construct() {
		$this->register_cpt();
	}

	public function register_cpt(): void {
		$cpt_slug = get_theme_mod( 'univet_department_cpt_slug', 'departments' );
		$cpt_slug = ! empty( $cpt_slug ) ? $cpt_slug : 'departments';

		register_post_type( 'department', [
			'labels'        => [
				'name'               => __( 'Departments', 'univet-addons' ),
				'singular_name'      => __( 'Department', 'univet-addons' ),
				'add_new'            => __( 'Add Department', 'univet-addons' ),
				'add_new_item'       => __( 'Add New Department', 'univet-addons' ),
				'edit_item'          => __( 'Edit Department', 'univet-addons' ),
				'new_item'           => __( 'New Department', 'univet-addons' ),
				'view_item'          => __( 'View Department', 'univet-addons' ),
				'view_items'         => __( 'View Departments', 'univet-addons' ),
				'search_items'       => __( 'Search Departments', 'univet-addons' ),
				'not_found'          => __( 'No Departments found', 'univet-addons' ),
				'not_found_in_trash' => __( 'No Departments found in Trash', 'univet-addons' ),
				'all_items'          => __( 'All Departments', 'univet-addons' ),
				'menu_name'          => __( 'Departments', 'univet-addons' ),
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
