<?php

/**
 * Settings — the enable/disable switch for the marketing module.
 *
 * Adds a single checkbox to Settings → General via the Settings API.
 * Deliberately registered at file load, NOT on the manager's `loaded`
 * hook: that hook only fires while the module is enabled, and the
 * switch must stay visible so users can turn promotions back on.
 *
 * Disabling is a real opt-out: the manager stops wiring the module
 * (no API requests, no output) and this class also clears the cached
 * content and any pending refresh event.
 *
 * @package RSTheme\Marketing\Nerio
 */

namespace RSTheme\Marketing\Univet_Addons;

defined('ABSPATH') || exit;

final class Settings {
	/**
	 * Wire the Settings API hooks.
	 */
	public static function register(): void {
		add_action('admin_init', array( self::class, 'register_setting' ));

		$manager = Manager::instance();
		$option  = $manager->key('enabled');

		// Fires on both first save and later toggles.
		add_action('add_option_' . $option, array( self::class, 'on_added' ), 10, 2);
		add_action('update_option_' . $option, array( self::class, 'on_toggled' ), 10, 2);

		add_action('admin_post_' . $manager->key('reset_dismissed'), array( self::class, 'handle_reset_dismissed' ));
	}

	/**
	 * Register the option and its checkbox on Settings → General.
	 */
	public static function register_setting(): void {
		$manager = Manager::instance();
		$option  = $manager->key('enabled');

		register_setting(
			'general',
			$option,
			array(
				'type'              => 'boolean',
				'default'           => true,
				'sanitize_callback' => static function ($value) {
					return $value ? 1 : 0;
				},
			)
		);

		add_settings_field(
			$option,
			ucfirst($manager->config('name', 'Product')) . ' promotions',
			array( self::class, 'render_field' ),
			'general',
			'default',
			array( 'label_for' => $option )
		);
	}

	/**
	 * Render the checkbox with a data-use disclosure, plus a button to
	 * reset dismissed notices for the current user.
	 */
	public static function render_field(): void {
		$manager = Manager::instance();
		$option  = $manager->key('enabled');
		$action  = $manager->key('reset_dismissed');

		$reset_url = wp_nonce_url(
			add_query_arg('action', $action, admin_url('admin-post.php')),
			$action
		);
		?>
		<label for="<?php echo esc_attr($option); ?>">
			<input type="checkbox" name="<?php echo esc_attr($option); ?>" id="<?php echo esc_attr($option); ?>" value="1" <?php checked($manager->is_enabled()); ?>/>
			Show news and special offers in the dashboard
		</label>

		<?php if (isset($_GET[ $action ])) : ?>
			<p><strong>Dismissed promotions have been reset for your account.</strong></p>
		<?php endif; ?>

		<p>
			<a href="<?php echo esc_url($reset_url); ?>" class="button button-secondary">Reset dismissed promotions</a>
			<span class="description" style="margin-left:8px;">Makes notices you've previously dismissed appear again — for your account only.</span>
		</p>
		<?php
	}

	/**
	 * admin-post handler: clear the current user's dismissed campaign
	 * ids so previously-dismissed notices can appear again.
	 */
	public static function handle_reset_dismissed(): void {
		$manager = Manager::instance();
		$action  = $manager->key('reset_dismissed');

		check_admin_referer($action);

		if (! current_user_can('manage_options')) {
			wp_die(esc_html__('You are not allowed to do this.'), 403);
		}

		delete_user_meta(get_current_user_id(), $manager->key('dismissed'));

		wp_safe_redirect(add_query_arg($action, '1', admin_url('options-general.php')));
		exit;
	}

	/**
	 * First save of the option (add_option_{key} passes name, value).
	 *
	 * @param string $option Option name.
	 * @param mixed  $value  Saved value.
	 */
	public static function on_added(string $option, $value): void {
		if (! $value) {
			self::cleanup();
		}
	}

	/**
	 * Later toggles (update_option_{key} passes old, new).
	 *
	 * @param mixed $old_value Previous value.
	 * @param mixed $value     New value.
	 */
	public static function on_toggled($old_value, $value): void {
		if (! $value) {
			self::cleanup();
		}
	}

	/**
	 * Opt-out housekeeping: drop cached content and cancel any pending
	 * refresh. User dismissal meta is kept so a re-enable doesn't
	 * resurrect notices the user already dismissed.
	 */
	private static function cleanup(): void {
		$manager = Manager::instance();

		(new Cache($manager))->clear();
		wp_clear_scheduled_hook($manager->key('refresh'));
	}
}

// Register at load time so the switch works even while disabled.
Settings::register();
