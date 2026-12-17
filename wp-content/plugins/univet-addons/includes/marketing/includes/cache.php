<?php

/**
 * Cache — transient storage and failure backoff for marketing content.
 *
 * Content is stored with a long (stale) TTL and a separate freshness
 * timestamp, so an API outage serves stale content instead of nothing.
 *
 * @package RSTheme\Marketing\Nerio
 */

namespace RSTheme\Marketing\Univet_Addons;

defined('ABSPATH') || exit;

final class Cache {
	/**
	 * How long a fetched payload counts as fresh (no refetch needed).
	 */
	public const FRESH_TTL = 12 * HOUR_IN_SECONDS;

	/**
	 * How long stale content is kept as a fallback while the API is down.
	 */
	public const STALE_TTL = 7 * DAY_IN_SECONDS;

	/**
	 * Backoff after a failed request: no retry until this expires.
	 */
	public const RETRY_TTL = 6 * HOUR_IN_SECONDS;

	/**
	 * @var Manager
	 */
	private $manager;

	public function __construct(Manager $manager) {
		$this->manager = $manager;
	}

	/**
	 * Cached placements array, fresh or stale. Null when nothing usable.
	 */
	public function get(): ?array {
		$record = get_transient($this->manager->key('content'));

		return (is_array($record) && isset($record['data']) && is_array($record['data'])) ? $record['data'] : null;
	}

	/**
	 * Whether the cached payload is still fresh (fetched within FRESH_TTL).
	 */
	public function is_fresh(): bool {
		$record = get_transient($this->manager->key('content'));

		return is_array($record) && isset($record['fetched_at']) && (time() - (int) $record['fetched_at']) < self::FRESH_TTL;
	}

	/**
	 * Store a validated payload and clear any failure lock.
	 *
	 * @param array $data Placements array from the API client.
	 */
	public function set(array $data): void {
		set_transient(
			$this->manager->key('content'),
			array(
				'fetched_at' => time(),
				'data'       => $data,
			),
			self::STALE_TTL
		);

		delete_transient($this->manager->key('retry_lock'));
	}

	/**
	 * Record a failed fetch: blocks retries for RETRY_TTL while any
	 * stale content keeps being served.
	 */
	public function mark_failed(): void {
		set_transient($this->manager->key('retry_lock'), time(), self::RETRY_TTL);
	}

	/**
	 * Whether a new fetch attempt is allowed.
	 */
	public function can_retry(): bool {
		return false === get_transient($this->manager->key('retry_lock'));
	}

	/**
	 * Drop everything (used when the user disables the module or on
	 * product uninstall).
	 */
	public function clear(): void {
		delete_transient($this->manager->key('content'));
		delete_transient($this->manager->key('retry_lock'));
	}
}
