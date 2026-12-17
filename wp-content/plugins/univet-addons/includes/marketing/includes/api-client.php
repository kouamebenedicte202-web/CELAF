<?php

/**
 * ApiClient — talks to the marketing REST API and orchestrates refreshes.
 *
 * The API is never called synchronously on an admin page load: when the
 * cache is missing or stale, a single WP-Cron event is scheduled and the
 * fetch happens on that separate request. Placements read whatever the
 * cache currently holds (fresh or stale).
 *
 * @package RSTheme\Marketing\Nerio
 */

namespace RSTheme\Marketing\Univet_Addons;

use WP_Error;

defined('ABSPATH') || exit;

final class ApiClient {
	/**
	 * Request timeout in seconds.
	 */
	public const TIMEOUT = 5;

	/**
	 * Endpoint path appended to the configured api_base.
	 */
	public const ENDPOINT = 'marketing/content';

	/**
	 * Hook-driven placement slots expected in the API response. Each is
	 * a single entry, auto-rendered by its own placement class.
	 */
	public const PLACEMENTS = array( 'dashboard', 'top', 'promotion_page' );

	/**
	 * The `global` slot: an indexed array of entries, not wired to any
	 * WordPress hook. The developer fetches/renders these manually,
	 * wherever they want (e.g. a custom dashboard page's sidebar).
	 */
	public const GLOBAL_SLOT = 'global';

	/**
	 * @var ApiClient|null
	 */
	private static $instance = null;

	/**
	 * @var Manager
	 */
	private $manager;

	/**
	 * @var Cache
	 */
	private $cache;

	public static function instance(): ApiClient {
		if (null === self::$instance) {
			$manager        = Manager::instance();
			self::$instance = new self($manager, new Cache($manager));
		}

		return self::$instance;
	}

	private function __construct(Manager $manager, Cache $cache) {
		$this->manager = $manager;
		$this->cache   = $cache;
	}

	/**
	 * Wire the refresh cycle. Runs on the manager's `loaded` action,
	 * i.e. only when the module is booted and enabled.
	 */
	public static function register(): void {
		$client = self::instance();

		// Cron callback doing the actual fetch (runs on a cron request).
		add_action($client->manager->key('refresh'), array( $client, 'refresh' ));

		// On admin loads, only *schedule* a refresh when needed.
		add_action('admin_init', array( $client, 'maybe_schedule_refresh' ));
	}

	/**
	 * Get one placement's cached entry, or null when there is nothing
	 * to show (empty slot = server-side kill switch, expired campaign,
	 * or no cache yet).
	 *
	 * The returned `html` is RAW — callers must run it through the
	 * sanitizer before output.
	 *
	 * @param string $placement One of self::PLACEMENTS.
	 * @return array|null { id: string, expires: ?string, html: string }
	 */
	public function get_placement(string $placement): ?array {
		$data = $this->cache->get();

		return $this->live_entry($data[ $placement ] ?? null);
	}

	/**
	 * Get one entry from the `global` slot by its index.
	 *
	 * Not wired to any hook — call this (or render_global()) manually
	 * wherever the content should appear.
	 *
	 * @param int|string $index Index as defined in the API's campaign config.
	 * @return array|null { id: string, expires: ?string, html: string }
	 */
	public function get_global($index): ?array {
		$data = $this->cache->get();

		return $this->live_entry($data[ self::GLOBAL_SLOT ][ $index ] ?? null);
	}

	/**
	 * All live `global` entries, keyed by their original index.
	 * Empty/expired indexes are dropped rather than returned as null.
	 *
	 * @return array<int|string, array>
	 */
	public function get_global_slots(): array {
		$data  = $this->cache->get();
		$items = $data[ self::GLOBAL_SLOT ] ?? array();
		$live  = array();

		foreach ($items as $index => $entry) {
			$checked = $this->live_entry($entry);

			if ($checked) {
				$live[ $index ] = $checked;
			}
		}

		return $live;
	}

	/**
	 * Output a placement's sanitized HTML, wherever it's called from.
	 *
	 * Convenience wrapper around get_placement() + Sanitizer::sanitize()
	 * for embedding a slot's campaign outside its usual hook (e.g. a
	 * custom admin page's sidebar). Prints nothing when the slot is
	 * empty, expired, or not yet cached.
	 *
	 * @param string $placement One of self::PLACEMENTS.
	 * @return bool Whether anything was echoed.
	 */
	public function render(string $placement): bool {
		return $this->output($this->get_placement($placement));
	}

	/**
	 * Output one `global` entry by index. Same rules as render(), for
	 * the manually-placed slot.
	 *
	 * @param int|string $index Index as defined in the API's campaign config.
	 * @return bool Whether anything was echoed.
	 */
	public function render_global($index): bool {
		return $this->output($this->get_global($index));
	}

	/**
	 * Shared empty/expired check applied to any single entry.
	 *
	 * @param array|null $entry Raw cached entry.
	 */
	private function live_entry(?array $entry): ?array {
		if (empty($entry['html'])) {
			return null;
		}

		// Expired campaigns die on the client even while still cached.
		if (! empty($entry['expires']) && strtotime($entry['expires']) < time()) {
			return null;
		}

		return $entry;
	}

	/**
	 * Sanitize and echo a single entry.
	 *
	 * @param array|null $entry Result of live_entry().
	 */
	private function output(?array $entry): bool {
		if (! $entry) {
			return false;
		}

		echo Sanitizer::sanitize($entry['html']); // phpcs:ignore WordPress.Security.EscapeOutput -- sanitized via wp_kses allowlist.

		return true;
	}

	/**
	 * Schedule a background refresh when the cache is missing/stale,
	 * unless a recent failure put us in backoff or one is already queued.
	 */
	public function maybe_schedule_refresh(): void {
		if ($this->cache->is_fresh() || ! $this->cache->can_retry()) {
			return;
		}

		$hook = $this->manager->key('refresh');

		if (! wp_next_scheduled($hook)) {
			wp_schedule_single_event(time() + 10, $hook);
		}
	}

	/**
	 * Cron callback: fetch from the API and update the cache.
	 * On failure the stale cache is kept and a retry lock is set.
	 */
	public function refresh(): void {
		if (! $this->manager->is_enabled()) {
			return;
		}

		$data = $this->request();

		if (is_wp_error($data)) {
			$this->cache->mark_failed();
			return;
		}

		$this->cache->set($data);
	}

	/**
	 * Perform the HTTP request and validate the response into a clean
	 * placements array.
	 *
	 * @return array|WP_Error Placements keyed by slot name; a slot is
	 *                        null when the API sent nothing valid for it.
	 */
	private function request() {
		$api_base = $this->manager->config('api_base');

		if (! $api_base) {
			return new WP_Error('marketing_no_api_base', 'No api_base configured.');
		}

		$url = add_query_arg(
			array(
				'product' => $this->manager->config('product'),
				'id'      => $this->manager->config('id'),
				'version' => $this->manager->config('version'),
				'site'    => home_url(),
				'license' => $this->manager->config('license'),
			),
			trailingslashit($api_base) . self::ENDPOINT
		);

		$response = wp_remote_get(
			$url,
			array(
				'timeout'   => self::TIMEOUT,
				'sslverify' => true,
			)
		);

		if (is_wp_error($response)) {
			return $response;
		}



		if (200 !== wp_remote_retrieve_response_code($response)) {
			return new WP_Error('marketing_bad_status', 'Unexpected HTTP status.');
		}

		$body = json_decode(wp_remote_retrieve_body($response), true);

		if (! is_array($body) || 'success' !== ($body['status'] ?? '') || ! is_array($body['data'] ?? null)) {
			return new WP_Error('marketing_bad_body', 'Malformed API response.');
		}

		return $this->validate_placements($body['data']);
	}

	/**
	 * Keep only well-formed placement entries; anything else becomes
	 * null (renders nothing) rather than failing the whole payload.
	 * The `global` slot is validated the same way, entry by entry, but
	 * kept as an indexed array instead of collapsing to one value.
	 *
	 * @param array $data Raw `data` object from the API.
	 */
	private function validate_placements(array $data): array {
		$clean = array();

		foreach (self::PLACEMENTS as $slot) {
			$clean[ $slot ] = $this->validate_entry($data[ $slot ] ?? null);
		}

		$clean[ self::GLOBAL_SLOT ] = array();

		foreach ((array) ($data[ self::GLOBAL_SLOT ] ?? array()) as $index => $entry) {
			$clean[ self::GLOBAL_SLOT ][ $index ] = $this->validate_entry($entry);
		}

		return $clean;
	}

	/**
	 * Validate a single raw entry from the API into the clean shape,
	 * or null when it's malformed.
	 *
	 * @param mixed $entry Raw entry from the API response.
	 */
	private function validate_entry($entry): ?array {
		if (! is_array($entry) || empty($entry['id']) || ! is_string($entry['id']) || empty($entry['html']) || ! is_string($entry['html'])) {
			return null;
		}

		return array(
			'id'      => $entry['id'],
			'expires' => (isset($entry['expires']) && is_string($entry['expires'])) ? $entry['expires'] : null,
			'html'    => $entry['html'],
		);
	}
}

// Attach to the manager's loaded hook (fires only when booted + enabled).
add_action(Manager::instance()->key('loaded'), array( ApiClient::class, 'register' ));
