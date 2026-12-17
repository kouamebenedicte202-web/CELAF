<?php

namespace RSAddons\PostTypes;

defined( 'ABSPATH' ) || die();

class Alumni {

	public function __construct() {
		$this->register_cpt();
		$this->register_cpt_taxonomies();
	}

	public function register_cpt(): void {
		$cpt_slug = get_theme_mod( 'univet_alumni_cpt_slug', 'alumni' );
		$cpt_slug = ! empty( $cpt_slug ) ? $cpt_slug : 'alumni';

		register_post_type( 'alumni', [
			'labels'        => [
				'name'               => __( 'Alumni', 'univet-addons' ),
				'singular_name'      => __( 'Alumni Member', 'univet-addons' ),
				'add_new'            => __( 'Add Alumni Member', 'univet-addons' ),
				'add_new_item'       => __( 'Add New Alumni Member', 'univet-addons' ),
				'edit_item'          => __( 'Edit Alumni Member', 'univet-addons' ),
				'new_item'           => __( 'New Alumni Member', 'univet-addons' ),
				'view_item'          => __( 'View Alumni Member', 'univet-addons' ),
				'view_items'         => __( 'View Alumni', 'univet-addons' ),
				'search_items'       => __( 'Search Alumni', 'univet-addons' ),
				'not_found'          => __( 'No Alumni found', 'univet-addons' ),
				'not_found_in_trash' => __( 'No Alumni found in Trash', 'univet-addons' ),
				'all_items'          => __( 'All Alumni', 'univet-addons' ),
				'menu_name'          => __( 'Alumni', 'univet-addons' ),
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
		$tax_slug = get_theme_mod( 'univet_alumni_cat_tax_slug', 'alumni-category' );
		$tax_slug = ! empty( $tax_slug ) ? $tax_slug : 'alumni-category';

		register_taxonomy( 'alumni-category', 'alumni', [
			'labels'       => [
				'name'              => __( 'Categories', 'univet-addons' ),
				'singular_name'     => __( 'Category', 'univet-addons' ),
				'search_items'      => __( 'Search Categories', 'univet-addons' ),
				'all_items'         => __( 'All Categories', 'univet-addons' ),
				'parent_item'       => __( 'Parent Category', 'univet-addons' ),
				'parent_item_colon' => __( 'Parent Category:', 'univet-addons' ),
				'edit_item'         => __( 'Edit Category', 'univet-addons' ),
				'update_item'       => __( 'Update Category', 'univet-addons' ),
				'add_new_item'      => __( 'Add New Category', 'univet-addons' ),
				'new_item_name'     => __( 'New Category Name', 'univet-addons' ),
				'menu_name'         => __( 'Categories', 'univet-addons' ),
				'not_found'         => __( 'No Categories found', 'univet-addons' ),
				'back_to_items'     => __( 'Back to Categories', 'univet-addons' ),
			],
			'public'       => true,
			'hierarchical' => true,
			'rewrite'      => [ 'slug' => $tax_slug ],
		] );
	}
}