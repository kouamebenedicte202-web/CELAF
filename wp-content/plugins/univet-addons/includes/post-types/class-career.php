<?php

namespace RSAddons\PostTypes;

defined( 'ABSPATH' ) || die();

class Career {

	public function __construct() {
		$this->register_cpt();
		$this->register_cpt_taxonomies();
	}

	public function register_cpt(): void {
		$cpt_slug = get_theme_mod( 'univet_career_cpt_slug', 'careers' );
		$cpt_slug = ! empty( $cpt_slug ) ? $cpt_slug : 'careers';

		register_post_type( 'career', [
			'labels'        => [
				'name'               => __( 'Careers', 'univet-addons' ),
				'singular_name'      => __( 'Career', 'univet-addons' ),
				'add_new'            => __( 'Add Career', 'univet-addons' ),
				'add_new_item'       => __( 'Add New Career', 'univet-addons' ),
				'edit_item'          => __( 'Edit Career', 'univet-addons' ),
				'new_item'           => __( 'New Career', 'univet-addons' ),
				'view_item'          => __( 'View Career', 'univet-addons' ),
				'view_items'         => __( 'View Careers', 'univet-addons' ),
				'search_items'       => __( 'Search Careers', 'univet-addons' ),
				'not_found'          => __( 'No Careers found', 'univet-addons' ),
				'not_found_in_trash' => __( 'No Careers found in Trash', 'univet-addons' ),
				'all_items'          => __( 'All Careers', 'univet-addons' ),
				'menu_name'          => __( 'Careers', 'univet-addons' ),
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
		$tax_slug = get_theme_mod( 'univet_career_cat_tax_slug', 'career-category' );
		$tax_slug = ! empty( $tax_slug ) ? $tax_slug : 'career-category';

		register_taxonomy( 'career-category', 'career', [
			'labels'       => [
				'name'          => __( 'Career Categories', 'univet-addons' ),
				'singular_name' => __( 'Career Category', 'univet-addons' ),
				'search_items'  => __( 'Search Career Categories', 'univet-addons' ),
				'all_items'     => __( 'All Career Categories', 'univet-addons' ),
				'edit_item'     => __( 'Edit Career Category', 'univet-addons' ),
				'update_item'   => __( 'Update Career Category', 'univet-addons' ),
				'add_new_item'  => __( 'Add New Career Category', 'univet-addons' ),
				'new_item_name' => __( 'New Career Category', 'univet-addons' ),
				'menu_name'     => __( 'Categories', 'univet-addons' )
			],
			'public'       => true,
			'hierarchical' => true,
			'rewrite'      => [ 'slug' => $tax_slug ],
		] );
	}
}