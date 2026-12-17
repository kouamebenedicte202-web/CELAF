<?php

/**
 * Notice placement — dismissible banner at the top of admin pages.
 *
 * Dismissal is per campaign id, per user, permanent: the X button
 * posts the id to admin-ajax and it is stored in user meta, so the
 * same campaign never comes back for that user — but a future
 * campaign (new id) will show again.
 *
 * @package RSTheme\Marketing\Nerio
 */

namespace RSTheme\Marketing\Univet_Addons;

defined('ABSPATH') || exit;

final class Notice {
	/**
	 * Wire the placement. Runs on the manager's `loaded` action.
	 */
	public static function register(): void {
		add_action('admin_notices', array( self::class, 'render' ));
		add_action('wp_ajax_' . Manager::instance()->key('dismiss'), array( self::class, 'handle_dismiss' ));
	}

	/**
	 * Output the notice unless the user dismissed this campaign.
	 */
	public static function render(): void {
		if (! current_user_can('manage_options')) {
			return;
		}

		$entry = ApiClient::instance()->get_placement('top');

		if (! $entry || in_array($entry['id'], self::dismissed_ids(), true)) {
			return;
		}

		$manager = Manager::instance();
		$action  = $manager->key('dismiss');
		?>
		<div class="notice notice-info is-dismissible" id="<?php echo esc_attr($manager->key('notice')); ?>" data-campaign="<?php echo esc_attr($entry['id']); ?>" data-nonce="<?php echo esc_attr(wp_create_nonce($action)); ?>" >
			<?php echo Sanitizer::sanitize($entry['html']); // phpcs:ignore WordPress.Security.EscapeOutput -- sanitized via wp_kses allowlist.?>
		</div>
		<script>
		jQuery(function ($) {
			$(document).on('click', '#<?php echo esc_js($manager->key('notice')); ?> .notice-dismiss', function () {
				var $notice = $(this).closest('.notice');
				$.post(ajaxurl, {
					action: '<?php echo esc_js($action); ?>',
					campaign: $notice.data('campaign'),
					_ajax_nonce: $notice.data('nonce')
				});
			});
		});
		</script>
		<?php
	}

	/**
	 * AJAX handler: persist the dismissed campaign id in user meta.
	 */
	public static function handle_dismiss(): void {
		$action = Manager::instance()->key('dismiss');

		check_ajax_referer($action);

		if (! current_user_can('manage_options')) {
			wp_send_json_error(null, 403);
		}

		$campaign = sanitize_text_field(wp_unslash($_POST['campaign'] ?? ''));

		if ('' === $campaign) {
			wp_send_json_error(null, 400);
		}

		$dismissed = self::dismissed_ids();

		if (! in_array($campaign, $dismissed, true)) {
			$dismissed[] = $campaign;
			update_user_meta(get_current_user_id(), Manager::instance()->key('dismissed'), $dismissed);
		}

		wp_send_json_success();
	}

	/**
	 * Campaign ids the current user has dismissed.
	 *
	 * @return string[]
	 */
	private static function dismissed_ids(): array {
		$ids = get_user_meta(get_current_user_id(), Manager::instance()->key('dismissed'), true);

		return is_array($ids) ? $ids : array();
	}
}

add_action(Manager::instance()->key('loaded'), array( Notice::class, 'register' ));
