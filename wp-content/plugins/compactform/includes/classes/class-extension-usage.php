<?php

namespace CompactForm\Classes;

use CompactForm\Helpers\Extensions_Catalog;

defined('ABSPATH') || die();

/**
 * Read-only index of which forms use which extension.
 *
 * Reads `_fcf7_builder_schema` of every Contact Form 7 form in one query and
 * never writes form data. Classic CF7 forms (no builder schema) are skipped.
 * The result is cached in a transient that is cleared whenever a form changes.
 */
class Extension_Usage {

	public const TRANSIENT = 'fcf7_ext_usage_v1';
	private const CACHE_TTL = 12 * HOUR_IN_SECONDS;
	private const MAX_FORMS = 2000;

	public static function register_hooks(): void {
		$flush = [ __CLASS__, 'flush' ];

		add_action('save_post_wpcf7_contact_form', $flush);
		add_action('wpcf7_after_save', $flush);
		add_action('updated_post_meta', [ __CLASS__, 'maybe_flush_meta' ], 10, 3);
		add_action('added_post_meta', [ __CLASS__, 'maybe_flush_meta' ], 10, 3);
		add_action('deleted_post', $flush);
		add_action('trashed_post', $flush);
		add_action('untrashed_post', $flush);
	}

	public static function maybe_flush_meta($meta_id, $object_id, $meta_key): void {
		if ('_fcf7_builder_schema' === $meta_key) {
			self::flush();
		}
	}

	public static function flush(): void {
		delete_transient(self::TRANSIENT);
	}

	/**
	 * @return array{forms: array<int, array{title: string, editUrl: string}>, usage: array<string, int[]>, scanned: int, truncated: bool}
	 */
	public static function get(): array {
		$cached = get_transient(self::TRANSIENT);

		if (is_array($cached) && isset($cached['version']) && FCF7_VERSION === $cached['version']) {
			return $cached['data'];
		}

		$data = self::build();
		set_transient(self::TRANSIENT, [ 'version' => FCF7_VERSION, 'data' => $data ], self::CACHE_TTL);

		return $data;
	}

	private static function build(): array {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- one read-only query instead of N get_post_meta() calls; cached above.
		$rows = $wpdb->get_results($wpdb->prepare(
			"SELECT p.ID, p.post_title, pm.meta_value
			 FROM {$wpdb->posts} p
			 INNER JOIN {$wpdb->postmeta} pm ON pm.post_id = p.ID AND pm.meta_key = %s
			 WHERE p.post_type = %s AND p.post_status IN ('publish', 'draft', 'private')
			 ORDER BY p.post_title ASC
			 LIMIT %d",
			'_fcf7_builder_schema',
			'wpcf7_contact_form',
			self::MAX_FORMS + 1
		));

		$truncated = count($rows) > self::MAX_FORMS;
		$rows      = array_slice((array) $rows, 0, self::MAX_FORMS);

		$meta      = Extensions_Catalog::meta();
		$detectors = self::detectors();
		$forms     = [];
		$usage     = [];

		foreach ($rows as $row) {
			$schema = json_decode((string) $row->meta_value, true);

			if (! is_array($schema)) {
				continue;
			}

			$form_id           = (int) $row->ID;
			$forms[ $form_id ] = [
				'title'   => '' !== $row->post_title ? $row->post_title : sprintf(
					/* translators: %d: form ID. */
					__('Form #%d', 'compactform'),
					$form_id
				),
				'editUrl' => admin_url('admin.php?page=wpcf7&post=' . $form_id . '&action=edit'),
			];

			$types = [];
			foreach ((array) ($schema['fields'] ?? []) as $field) {
				if (is_array($field) && ! empty($field['type'])) {
					$types[ (string) $field['type'] ] = true;
				}
			}

			foreach ($meta as $slug => $m) {
				$rule = $m['usage'] ?? null;

				if (! is_array($rule) || ! self::matches($slug, $m, $rule, $schema, $types, $form_id, $detectors)) {
					continue;
				}

				$usage[ $slug ][] = $form_id;
			}
		}

		return [
			'forms'     => $forms,
			'usage'     => $usage,
			'scanned'   => count($forms),
			'truncated' => $truncated,
		];
	}

	private static function matches(string $slug, array $m, array $rule, array $schema, array $types, int $form_id, array $detectors): bool {
		if (! empty($rule['field'])) {
			foreach (Extensions_Catalog::field_types_for($slug, $m) as $type) {
				if (isset($types[ $type ])) {
					return true;
				}
			}

			return false;
		}

		if (! empty($rule['path'])) {
			$value = $schema;
			foreach (explode('.', (string) $rule['path']) as $key) {
				if (! is_array($value) || ! array_key_exists($key, $value)) {
					return false;
				}
				$value = $value[ $key ];
			}

			return ! empty($value);
		}

		if (! empty($rule['detector']) && isset($detectors[ $rule['detector'] ]) && is_callable($detectors[ $rule['detector'] ])) {
			return (bool) call_user_func($detectors[ $rule['detector'] ], $schema, $form_id);
		}

		return false;
	}

	/** Named detectors. Each mirrors the runtime defaults of the module it describes. */
	private static function detectors(): array {
		$detectors = [
			// Mirrors Spam_Protection::get_form_settings(): honeypot is ON when the key is absent.
			'spam-protection'       => static function (array $schema): bool {
				$sp = $schema['configuration']['spamProtection'] ?? [];
				$sp = is_array($sp) ? $sp : [];

				return ! array_key_exists('honeypotEnabled', $sp) || ! empty($sp['honeypotEnabled'])
					|| ! empty($sp['minTimeEnabled'])
					|| ( ! empty($sp['bannedEnabled']) && '' !== trim((string) ($sp['bannedWords'] ?? '')) );
			},
			// Mirrors Pro's Spam_Protection_Guard: email allow/deny list or throttle.
			'spam-protection-guard' => static function (array $schema): bool {
				$sp   = $schema['configuration']['spamProtection'] ?? [];
				$sp   = is_array($sp) ? $sp : [];
				$mode = (string) ($sp['emailMode'] ?? 'none');

				return in_array($mode, [ 'allow', 'deny' ], true) || ! empty($sp['throttleEnabled']);
			},
		];

		return (array) apply_filters('fcf7_extension_usage_detectors', $detectors);
	}
}
