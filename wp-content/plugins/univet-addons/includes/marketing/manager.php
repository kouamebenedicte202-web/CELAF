<?php

/**
 * Marketing Manager — bootstrap class for the marketing module.
 *
 * Standalone module: drop the /marketing directory into any product
 * (theme or plugin) and boot it with a product-specific config.
 *
 */

namespace RSTheme\Marketing\Univet_Addons;

// Exit if accessed directly.
defined('ABSPATH') || exit;

final class Manager {
	/**
	 * Module version (independent of the product version).
	 */
	public const VERSION = '1.0.0';

	/**
	 * @var Manager|null
	 */
	private static $instance = null;

	/**
	 * Whether boot() has already run.
	 *
	 * @var bool
	 */
	private $booted = false;

	/**
	 * Product-specific configuration.
	 *
	 * @var array
	 */
	private $config = array(
		'product'  => '',
		'id'       => '',
		'version'  => '',
		'api_base' => '',
		'license'  => '',
	);

	/**
	 * Singleton accessor.
	 */
	public static function instance(): Manager {
		if (null === self::$instance) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
	}

	private function __clone() {
	}

	public function __wakeup() {
		_doing_it_wrong(__METHOD__, 'Unserializing is not allowed.', self::VERSION);
	}

	/**
	 * Boot the module. Safe to call once; later calls are no-ops.
	 *
	 * The whole module is admin-only: on front-end requests nothing is
	 * loaded and no hooks are registered.
	 *
	 * @param array $config See class docblock for supported keys.
	 */
	public function boot(array $config = array()): void {
		if ($this->booted) {
			return;
		}
		$this->booted = true;

		$this->config = array_merge($this->config, $config);

		// Admin-only, plus cron requests so the scheduled refresh can run.
		if (! is_admin() && ! wp_doing_cron()) {
			return;
		}

		$this->load_files();
		$this->register_hooks();
	}

	/**
	 * Load module files.
	 *
	 * Files are added to the list as they are implemented; missing ones
	 * are skipped so the module keeps working during progressive builds.
	 */
	private function load_files(): void {
		$files = array(
			'includes/api-client.php',      // Talks to /v1/marketing/content.
			'includes/cache.php',           // Transient storage + failure backoff.
			'includes/sanitizer.php',       // wp_kses allowlist for API HTML.
			'includes/settings.php',        // Enable/disable option UI.
			'placements/dashboard.php',     // Dashboard widget.
			'placements/notice.php',        // Dismissible admin notice.
			'placements/promotion-page.php',// Admin submenu page.
		);

		foreach ($files as $file) {
			$path = $this->path($file);

			if (file_exists($path)) {
				require_once $path;
			}
		}
	}

	/**
	 * Register admin hooks. Placement classes hook themselves in here
	 * once they exist; this method only wires what is loaded.
	 */
	private function register_hooks(): void {
		if (! $this->is_enabled()) {
			return; // Disabled = no requests, no output. Settings UI still loads via includes/settings.php.
		}

		/**
		 * Fires when the marketing module is booted and enabled.
		 * Placement/API classes attach themselves on this hook.
		 *
		 * @param Manager $this
		 */
		do_action($this->key('loaded'), $this);
	}

	/* ---------------------------------------------------------------------
	 * Helpers used by the rest of the module.
	 * ------------------------------------------------------------------ */

	/**
	 * Whether the user has the promotion system enabled.
	 * Disabling stops API requests entirely, not just output.
	 */
	public function is_enabled(): bool {
		return (bool) get_option($this->key('enabled'), true);
	}

	/**
	 * Read a config value.
	 *
	 * @param string $name    Config key.
	 * @param mixed  $default Fallback when unset/empty.
	 * @return mixed
	 */
	public function config(string $name, $default = '') {
		return (isset($this->config[ $name ]) && '' !== $this->config[ $name ]) ? $this->config[ $name ] : $default;
	}

	/**
	 * Product-prefixed key for options, transients, hooks and user meta,
	 * e.g. `nerio_marketing_enabled`, `nerio_marketing_dismissed`.
	 */
	public function key(string $suffix): string {
		return $this->config('id', 'rstheme') . '_marketing_' . $suffix;
	}

	/**
	 * Absolute path inside the module directory.
	 */
	public function path(string $relative = ''): string {
		return __DIR__ . ($relative ? '/' . ltrim($relative, '/') : '');
	}
}

\RSTheme\Marketing\Univet_Addons\Manager::instance()->boot(array(
		  'product'  => 'univet_addons',
		  'name'     => 'Univet theme',
		  'id'       => 'univet_addons',
		  'version'  => '',
		  'api_base' => 'https://api.rstheme.com/api/v1/',
		  'license'  => '', 
));
