<?php

namespace CompactForm\Classes;

use CompactForm\Helpers\Config;
use CompactForm\Helpers\Extensions_Catalog;
use CompactForm\Helpers\Utils;

defined('ABSPATH') || die();

class Admin_Dashboard {
	public const MENU_SLUG = 'compactform';

	public const RECAPTCHA_SETTINGS_OPTION = 'fcf7_recaptcha_settings';

	private string $hook_suffix = 'toplevel_page_compactform';

	public function __construct() {
		add_action('admin_menu', [ $this, 'register_menu' ]);
		add_action('admin_enqueue_scripts', [ $this, 'enqueue_assets' ]);
		add_action('wp_ajax_fcf7_save_elements_config', [ $this, 'ajax_save_elements_config' ]);
		add_action('wp_ajax_fcf7_save_recaptcha_settings', [ $this, 'ajax_save_recaptcha_settings' ]);
		add_action('wp_ajax_fcf7_extensions_usage', [ $this, 'ajax_extensions_usage' ]);
		add_action('wp_ajax_fcf7_set_extension_state', [ $this, 'ajax_set_extension_state' ]);
		add_action('wp_ajax_fcf7_set_field_hidden', [ $this, 'ajax_set_field_hidden' ]);
	}

	public function register_menu(): void {
		$this->hook_suffix = add_menu_page(
			__('CompactForm', 'compactform'),
			__('CompactForm', 'compactform'),
			'manage_options',
			self::MENU_SLUG,
			[ $this, 'render_page' ],
			FCF7_URL . 'assets/branding/menu-icon.png',
			58
		);
	}

	public function enqueue_assets(string $hook): void {
		if ($hook !== $this->hook_suffix) {
			return;
		}

		$asset_file = FCF7_PATH . 'assets/dashboard/index.asset.php';

		if (! file_exists($asset_file)) {
			return;
		}

		$asset = include $asset_file;

		wp_enqueue_style(
			'fcf7-dashboard',
			FCF7_URL . 'assets/dashboard/index.css',
			[ 'wp-components' ],
			$asset['version']
		);

		wp_enqueue_script(
			'fcf7-dashboard',
			FCF7_URL . 'assets/dashboard/index.js',
			$asset['dependencies'],
			$asset['version'],
			true
		);

		wp_set_script_translations('fcf7-dashboard', 'compactform', FCF7_PATH . 'languages');

		wp_localize_script('fcf7-dashboard', 'FCF7Local', $this->get_local_var());
	}

	private function get_local_var(): array {
		$flat     = Config::get_extensions_flat_map();
		$inactive = Config::get_inactive_extensions();

		$active_count = 0;
		foreach (array_keys($flat) as $slug) {
			if (! in_array($slug, $inactive, true)) {
				$active_count++;
			}
		}

		return [
			'nonce'              => wp_create_nonce('fcf7_admin_nonce'),
			'ajaxUrl'            => admin_url('admin-ajax.php'),
			'version'            => FCF7_VERSION,
			'logoUrl'            => FCF7_URL . 'assets/branding/logo.png',
			'isProActive'        => Utils::is_pro_active(),
			'extensionsMap'      => $this->get_extensions_map(),
			'inactiveExtensions' => $inactive,
			'activeCount'        => $active_count,
			'totalCount'         => count($flat),
			'extensionMeta'      => Extensions_Catalog::meta(),
			'extensionGroups'    => Extensions_Catalog::groups(),
			'hiddenFields'       => Extensions_Catalog::get_hidden_fields(),
			'keyStatus'          => Extensions_Catalog::key_status(),
			'recaptchaSettings'  => $this->public_recaptcha_settings(get_option(self::RECAPTCHA_SETTINGS_OPTION, [])),
			'links'              => [
				'forms'   => admin_url('admin.php?page=wpcf7'),
				'support' => 'https://rstheme.com/support',
				'docs'    => 'https://compactform.rstheme.com/docs/compactform/getting-started/',
				'review'  => 'https://wordpress.org/support/plugin/compactform/reviews/#new-post',
				'upgrade' => 'https://compactform.rstheme.com/',
			],
		];
	}

	private function get_extensions_map(): array {
		$map = Config::get_extensions_map();

		foreach ($map as $group_key => &$group) {
			foreach ($group['elements'] as $slug => &$element) {
				$element['docUrl'] = $element['docUrl'] ?? '#';
			}
			unset($element);
		}
		unset($group);

		return $map;
	}

	public function render_page(): void {
		if (! current_user_can('manage_options')) {
			return;
		}

		if (! file_exists(FCF7_PATH . 'assets/dashboard/index.asset.php')) {
			echo '<div class="wrap"><div class="notice notice-warning"><p>';
			echo esc_html__('The CompactForm dashboard has not been built yet. Run "npm install && npm run build:dashboard" in the plugin folder.', 'compactform');
			echo '</p></div></div>';

			return;
		}

		echo '<div id="fcf7-dashboard" class="fcf7-dashboard"></div>';
	}

	public function ajax_save_elements_config(): void {
		check_ajax_referer('fcf7_admin_nonce', 'nonce');

		if (! current_user_can('manage_options')) {
			wp_send_json_error([ 'message' => __('Unauthorized.', 'compactform') ], 403);
		}

		$raw     = isset($_POST['config']) ? sanitize_text_field(wp_unslash($_POST['config'])) : '[]';
		$decoded = json_decode($raw, true);

		if (! is_array($decoded)) {
			wp_send_json_error([ 'message' => __('Invalid data.', 'compactform') ], 400);
		}

		Config::set_inactive_extensions($decoded);

		wp_send_json_success([ 'message' => __('Settings saved.', 'compactform') ]);
	}

	private function guard_ajax(): void {
		check_ajax_referer('fcf7_admin_nonce', 'nonce');

		if (! current_user_can('manage_options')) {
			wp_send_json_error([ 'message' => __('Unauthorized.', 'compactform') ], 403);
		}
	}

	/** Slugs the page may change: everything in the extensions map. */
	private function known_slug(string $slug): bool {
		return '' !== $slug && array_key_exists($slug, Config::get_extensions_flat_map());
	}

	public function ajax_extensions_usage(): void {
		$this->guard_ajax();

		if (! empty($_POST['refresh'])) {
			Extension_Usage::flush();
		}

		wp_send_json_success([
			'usage'     => Extension_Usage::get(),
			'keyStatus' => Extensions_Catalog::key_status(),
		]);
	}

	/** Site-wide on/off. Writes the same `fcf7_inactive_addons` option the legacy page writes. */
	public function ajax_set_extension_state(): void {
		$this->guard_ajax();

		$slug   = isset($_POST['slug']) ? sanitize_key(wp_unslash($_POST['slug'])) : '';
		$active = ! empty($_POST['active']) && '0' !== $_POST['active'];

		if (! $this->known_slug($slug)) {
			wp_send_json_error([ 'message' => __('Unknown extension.', 'compactform') ], 400);
		}

		$inactive = array_values(array_diff(Config::get_inactive_extensions(), [ $slug ]));
		if (! $active) {
			$inactive[] = $slug;
		}

		Config::set_inactive_extensions($inactive);

		wp_send_json_success([ 'inactiveExtensions' => Config::get_inactive_extensions() ]);
	}

	/** Palette-only visibility. The field stays registered, so existing forms render as before. */
	public function ajax_set_field_hidden(): void {
		$this->guard_ajax();

		$slug   = isset($_POST['slug']) ? sanitize_key(wp_unslash($_POST['slug'])) : '';
		$hidden = ! empty($_POST['hidden']) && '0' !== $_POST['hidden'];

		if (! $this->known_slug($slug)) {
			wp_send_json_error([ 'message' => __('Unknown field.', 'compactform') ], 400);
		}

		$list = array_values(array_diff(Extensions_Catalog::get_hidden_fields(), [ $slug ]));
		if ($hidden) {
			$list[] = $slug;
		}

		Extensions_Catalog::set_hidden_fields($list);

		wp_send_json_success([ 'hiddenFields' => Extensions_Catalog::get_hidden_fields() ]);
	}

	public function ajax_save_recaptcha_settings(): void {
		check_ajax_referer('fcf7_admin_nonce', 'nonce');

		if (! current_user_can('manage_options')) {
			wp_send_json_error([ 'message' => __('Unauthorized.', 'compactform') ], 403);
		}

		$existing = get_option(self::RECAPTCHA_SETTINGS_OPTION, []);
		$existing = is_array($existing) ? $existing : [];

		$secret_key = isset($_POST['secret_key']) ? sanitize_text_field(wp_unslash($_POST['secret_key'])) : '';

		$settings = [
			'site_key'   => isset($_POST['site_key']) ? sanitize_text_field(wp_unslash($_POST['site_key'])) : '',
			'secret_key' => '' !== $secret_key ? $secret_key : ($existing['secret_key'] ?? ''),
		];

		update_option(self::RECAPTCHA_SETTINGS_OPTION, $settings);

		wp_send_json_success([
			'message'  => __('Google reCAPTCHA settings saved.', 'compactform'),
			'settings' => $this->public_recaptcha_settings($settings),
		]);
	}

	private function public_recaptcha_settings(array $settings): array {
		return [
			'siteKey'      => $settings['site_key'] ?? '',
			'hasSecretKey' => ! empty($settings['secret_key']),
		];
	}

}
