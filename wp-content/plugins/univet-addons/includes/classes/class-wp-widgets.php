<?php


namespace RSAddons\Classes;


defined( 'ABSPATH' ) || die();

class WP_Widgets {
	public function __construct() {
		$this->load_widgets_files();
		add_action( 'widgets_init', [ $this, 'register_widgets' ] );
	}

	public function load_widgets_files(): void {
		include_once RSADDONS_INCLUDES . 'wp-widgets/class-recent-post.php';
		include_once RSADDONS_INCLUDES . 'wp-widgets/class-social-icons.php';
	}

	public function register_widgets(): void {
		register_widget( 'RSAddons\WPWidgets\Recent_Post' );
		register_widget( 'RSAddons\WPWidgets\Social_Icons' );
	}
}