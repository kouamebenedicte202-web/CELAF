<?php

/**
 * Dashboard placement — marketing widget on the wp-admin dashboard.
 *
 * The widget is only registered when the cache holds a valid,
 * non-expired campaign for the `dashboard` slot, so an empty slot
 * (server-side kill switch) leaves the dashboard untouched.
 *
 * @package RSTheme\Marketing\Nerio
 */

namespace RSTheme\Marketing\Univet_Addons;

defined('ABSPATH') || exit;

final class Dashboard {
	/**
	 * Wire the placement. Runs on the manager's `loaded` action.
	 */
	public static function register(): void {
		add_action('wp_dashboard_setup', array( self::class, 'add_widget' ));
	}

	/**
	 * Add the widget when there is something to show.
	 */
	public static function add_widget(): void {
		if (! current_user_can('manage_options')) {
			return;
		}

		if (! ApiClient::instance()->get_placement('dashboard')) {
			return;
		}


		$manager = Manager::instance();

		wp_add_dashboard_widget(
			$manager->key('dashboard'),
			ucfirst($manager->config('product', 'Product')) . ' — News & Offers',
			array( self::class, 'render' )
		);
	}

	/**
	 * Output the sanitized campaign HTML inside the widget box.
	 */
	public static function render(): void {
		ApiClient::instance()->render('dashboard');
	}
}

add_action(Manager::instance()->key('loaded'), array( Dashboard::class, 'register' ));
