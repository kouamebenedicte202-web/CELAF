<?php

namespace RSAddons\PostTypes;

defined( 'ABSPATH' ) || die();

class Event {

	public function __construct() {
		$this->register_cpt();
		$this->register_cpt_taxonomies();
	}

	public function register_cpt(): void {
		$cpt_slug = get_theme_mod( 'univet_event_cpt_slug', 'events' );
		$cpt_slug = ! empty( $cpt_slug ) ? $cpt_slug : 'events';

		register_post_type( 'event', [
			'labels'        => [
				'name'               => __( 'Events', 'univet-addons' ),
				'singular_name'      => __( 'Event', 'univet-addons' ),
				'add_new'            => __( 'Add Event', 'univet-addons' ),
				'add_new_item'       => __( 'Add New Event', 'univet-addons' ),
				'edit_item'          => __( 'Edit Event', 'univet-addons' ),
				'new_item'           => __( 'New Event', 'univet-addons' ),
				'view_item'          => __( 'View Event', 'univet-addons' ),
				'view_items'         => __( 'View Events', 'univet-addons' ),
				'search_items'       => __( 'Search Events', 'univet-addons' ),
				'not_found'          => __( 'No Events found', 'univet-addons' ),
				'not_found_in_trash' => __( 'No Events found in Trash', 'univet-addons' ),
				'all_items'          => __( 'All Events', 'univet-addons' ),
				'menu_name'          => __( 'Events', 'univet-addons' ),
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
		$tax_slug = get_theme_mod( 'univet_event_cat_tax_slug', 'event-category' );
		$tax_slug = ! empty( $tax_slug ) ? $tax_slug : 'event-category';

		register_taxonomy( 'event-category', 'event', [
			'labels'       => [
				'name'          => __( 'Event Categories', 'univet-addons' ),
				'singular_name' => __( 'Event Category', 'univet-addons' ),
				'search_items'  => __( 'Search Event Categories', 'univet-addons' ),
				'all_items'     => __( 'All Event Categories', 'univet-addons' ),
				'edit_item'     => __( 'Edit Event Category', 'univet-addons' ),
				'update_item'   => __( 'Update Event Category', 'univet-addons' ),
				'add_new_item'  => __( 'Add New Event Category', 'univet-addons' ),
				'new_item_name' => __( 'New Event Category', 'univet-addons' ),
				'menu_name'     => __( 'Categories', 'univet-addons' )
			],
			'public'       => true,
			'hierarchical' => true,
			'rewrite'      => [ 'slug' => $tax_slug ],
		] );
	}
}