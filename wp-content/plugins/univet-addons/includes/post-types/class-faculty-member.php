<?php

namespace RSAddons\PostTypes;

defined( 'ABSPATH' ) || die();

class Faculty_Member {

	public function __construct() {
		$this->register_cpt();
		$this->register_cpt_taxonomies();
	}

	public function register_cpt(): void {
		$cpt_slug = get_theme_mod( 'univet_faculty_member_cpt_slug', 'faculty-members' );
		$cpt_slug = ! empty( $cpt_slug ) ? $cpt_slug : 'faculty-members';

		register_post_type( 'faculty_member', [
			'labels'        => [
				'name'               => __( 'Faculty Members', 'univet-addons' ),
				'singular_name'      => __( 'Faculty Member', 'univet-addons' ),
				'add_new'            => __( 'Add Member', 'univet-addons' ),
				'add_new_item'       => __( 'Add Member', 'univet-addons' ),
				'edit_item'          => __( 'Edit Member', 'univet-addons' ),
				'new_item'           => __( 'New Member', 'univet-addons' ),
				'view_item'          => __( 'View Member', 'univet-addons' ),
				'view_items'         => __( 'View Members', 'univet-addons' ),
				'search_items'       => __( 'Search Members', 'univet-addons' ),
				'not_found'          => __( 'No Members found', 'univet-addons' ),
				'not_found_in_trash' => __( 'No Members found in Trash', 'univet-addons' ),
				'all_items'          => __( 'All Members', 'univet-addons' ),
				'menu_name'          => __( 'Faculty Members', 'univet-addons' ),
			],
			'public'        => true,
			'has_archive'   => true,
			'menu_position' => 20,
			'menu_icon'     => RSADDONS_ASSETS . 'img/menu-icon.png',
			'supports'      => [ 'title', 'editor', 'thumbnail', 'excerpt', 'elementor' ],
			'rewrite'       => [ 'slug' => $cpt_slug ],
		] );
	}

	public function register_cpt_taxonomies(): void {
		$tax_slug = get_theme_mod( 'univet_faculty_member_role_tax_slug', 'role' );
		$tax_slug = ! empty( $tax_slug ) ? $tax_slug : 'role';

		register_taxonomy( 'faculty_role', 'faculty_member', [
			'labels'       => [
				'name'              => __( 'Faculty Members Roles', 'univet-addons' ),
				'singular_name'     => __( 'Role', 'univet-addons' ),
				'search_items'      => __( 'Search Roles', 'univet-addons' ),
				'all_items'         => __( 'All Roles', 'univet-addons' ),
				'parent_item'       => __( 'Parent Role', 'univet-addons' ),
				'parent_item_colon' => __( 'Parent Role:', 'univet-addons' ),
				'edit_item'         => __( 'Edit Role', 'univet-addons' ),
				'update_item'       => __( 'Update Role', 'univet-addons' ),
				'add_new_item'      => __( 'Add New Role', 'univet-addons' ),
				'new_item_name'     => __( 'New Role Name', 'univet-addons' ),
				'menu_name'         => __( 'Roles', 'univet-addons' ),
				'not_found'         => __( 'No Roles found', 'univet-addons' ),
				'back_to_items'     => __( 'Back to Roles', 'univet-addons' ),
			],
			'public'       => true,
			'hierarchical' => true,
			'rewrite'      => [ 'slug' => $tax_slug ],
		] );
	}
}