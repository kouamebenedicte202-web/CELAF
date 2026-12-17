<?php

namespace RSAddons\PostTypes;

defined( 'ABSPATH' ) || die();

class Research {

	public function __construct() {
		$this->register_cpt();
		$this->register_cpt_taxonomies();
	}

	public function register_cpt(): void {
		$cpt_slug = get_theme_mod( 'univet_research_cpt_slug', 'researches' );
		$cpt_slug = ! empty( $cpt_slug ) ? $cpt_slug : 'researches';

		register_post_type( 'research', [
			'labels'        => [
				'name'               => __( 'Researches', 'univet-addons' ),
				'singular_name'      => __( 'Research', 'univet-addons' ),
				'add_new'            => __( 'Add Research', 'univet-addons' ),
				'add_new_item'       => __( 'Add New Research', 'univet-addons' ),
				'edit_item'          => __( 'Edit Research', 'univet-addons' ),
				'new_item'           => __( 'New Research', 'univet-addons' ),
				'view_item'          => __( 'View Research', 'univet-addons' ),
				'view_items'         => __( 'View Researches', 'univet-addons' ),
				'search_items'       => __( 'Search Researches', 'univet-addons' ),
				'not_found'          => __( 'No Researches found', 'univet-addons' ),
				'not_found_in_trash' => __( 'No Researches found in Trash', 'univet-addons' ),
				'all_items'          => __( 'All Researches', 'univet-addons' ),
				'menu_name'          => __( 'Researches', 'univet-addons' ),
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
		$tax_slug = get_theme_mod( 'univet_research_cat_tax_slug', 'research-category' );
		$tax_slug = ! empty( $tax_slug ) ? $tax_slug : 'research-category';

		register_taxonomy( 'research-category', 'research', [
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