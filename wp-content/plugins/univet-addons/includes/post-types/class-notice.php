<?php

namespace RSAddons\PostTypes;

defined( 'ABSPATH' ) || die();

class Notice {

	public function __construct() {
		$this->register_cpt();
		$this->register_cpt_taxonomies();
	}

	public function register_cpt(): void {
		$cpt_slug = get_theme_mod( 'notice_cpt_slug', 'notices' );
		$cpt_slug = ! empty( $cpt_slug ) ? $cpt_slug : 'notices';

		register_post_type( 'notice', [
			'labels'        => [
				'name'               => __( 'Notices', 'univet-addons' ),
				'singular_name'      => __( 'Notice', 'univet-addons' ),
				'add_new'            => __( 'Add Notice', 'univet-addons' ),
				'add_new_item'       => __( 'Add New Notice', 'univet-addons' ),
				'edit_item'          => __( 'Edit Notice', 'univet-addons' ),
				'new_item'           => __( 'New Notice', 'univet-addons' ),
				'view_item'          => __( 'View Notice', 'univet-addons' ),
				'view_items'         => __( 'View Notices', 'univet-addons' ),
				'search_items'       => __( 'Search Notices', 'univet-addons' ),
				'not_found'          => __( 'No Notices found', 'univet-addons' ),
				'not_found_in_trash' => __( 'No Notices found in Trash', 'univet-addons' ),
				'all_items'          => __( 'All Notices', 'univet-addons' ),
				'menu_name'          => __( 'Notices', 'univet-addons' ),
			],
			'public'        => true,
			'has_archive'   => true,
			'menu_position' => 20,
			'menu_icon'     => RSADDONS_ASSETS . 'img/menu-icon.png',
			'supports'      => [ 'title' ],
			'rewrite'       => [ 'slug' => $cpt_slug ],
		] );
	}

	public function register_cpt_taxonomies(): void {
		$tax_slug = get_theme_mod( 'univet_notice_cat_tax_slug', 'notice-category' );
		$tax_slug = ! empty( $tax_slug ) ? $tax_slug : 'notice-category';

		register_taxonomy( 'notice-category', 'notice', [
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
