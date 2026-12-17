<?php

/**
 * Promotion page placement — admin submenu page for offers.
 *
 * The menu item is only added while the cache holds a valid,
 * non-expired campaign for the `promotion_page` slot, so the page
 * disappears cleanly when the API sends nothing (kill switch).
 *
 * Parent menu defaults to Appearance (themes.php); host products can
 * override it via a `menu_parent` key in the boot config.
 *
 * @package RSTheme\Marketing\Nerio
 */

namespace RSTheme\Marketing\Univet_Addons;

defined('ABSPATH') || exit;

final class Promotion_Page {
	/**
	 * Wire the placement. Runs on the manager's `loaded` action.
	 */
	public static function register(): void {
		add_action('admin_menu', array( self::class, 'add_page' ));
	}

	/**
	 * Add the submenu page when there is something to show.
	 */
	public static function add_page(): void {
		if (! ApiClient::instance()->get_placement('promotion_page')) {
			return;
		}

		$manager = Manager::instance();
		$title   = ucfirst($manager->config('product', 'Product')) . ' Offers';

		add_submenu_page(
			$manager->config('menu_parent', 'themes.php'),
			$title,
			$title,
			'manage_options',
			$manager->key('promotions'),
			array( self::class, 'render' )
		);
	}

	/**
	 * Output the sanitized campaign HTML inside the standard wrap.
	 */
	public static function render(): void {
		?>
		<div class="wrap">
			<h1><?php echo esc_html(ucfirst(Manager::instance()->config('product', 'Product')) . ' Offers'); ?></h1>
			<?php ApiClient::instance()->render('promotion_page'); ?>
		</div>
		<?php
	}
}

add_action(Manager::instance()->key('loaded'), array( Promotion_Page::class, 'register' ));
