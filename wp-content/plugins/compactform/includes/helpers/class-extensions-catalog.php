<?php

namespace CompactForm\Helpers;

defined('ABSPATH') || die();

/**
 * Display metadata for the Extensions page (fields catalog + modules list).
 *
 * Purely additive: nothing here changes which extensions load. Loading is still
 * decided only by Config::is_extension_active() / the `fcf7_inactive_addons`
 * option, exactly as before. Slugs and storage groups in Config::get_extensions_map()
 * are untouched; this class only describes how each slug is *shown*.
 *
 * Pro slugs are described here too, so the free plugin can (a) show them locked
 * when Pro is not active and (b) give an older Pro build the new layout without
 * Pro having to ship any metadata of its own. Anything without an entry here
 * (e.g. a future Pro slug) falls back to the legacy toggle row.
 *
 * canTurnOff => false hides "Turn off on whole site" where turning off is unsafe
 * or misleading: field-backed modules (reCAPTCHA, Save & Continue, Stripe) would
 * print raw tags or skip their checks, and Default Mail / Global Fields keep their
 * last written values in forms, so "off" would not stop them.
 *
 * kind:
 *   field   – a builder field. Shown in the Fields tab.
 *   perform – turned on inside each form's settings.
 *   keys    – credentials saved once on the Integrations page.
 *   toggle  – whole-site behaviour with a real on/off switch.
 */
class Extensions_Catalog {

	public const HIDDEN_FIELDS_OPTION = 'fcf7_hidden_fields';

	/** Display groups, in order. */
	public static function groups(): array {
		return [
			'fields'  => [
				'basic'    => __('Basic', 'compactform'),
				'choice'   => __('Choice', 'compactform'),
				'advanced' => __('Advanced', 'compactform'),
				'payments' => __('Payments & pricing', 'compactform'),
				'layout'   => __('Layout', 'compactform'),
			],
			'modules' => [
				'integrations' => __('Integrations', 'compactform'),
				'email'        => __('Email', 'compactform'),
				'security'     => __('Security', 'compactform'),
				'payments'     => __('Payments', 'compactform'),
				'workflow'     => __('Workflow', 'compactform'),
			],
		];
	}

	/**
	 * slug => meta. `usage` describes how Extension_Usage detects that a form uses it:
	 *   [ 'field' => true ]                      schema has a field of this slug's type(s)
	 *   [ 'path' => 'integrations.slack.enabled' ] truthy value at that schema path
	 *   [ 'detector' => 'spam-protection' ]      named callback in Extension_Usage
	 */
	public static function meta(): array {
		$f = static function (string $group, string $icon, string $desc, array $extra = []): array {
			return array_merge([
				'kind'        => 'field',
				'uiGroup'     => $group,
				'icon'        => $icon,
				'description' => $desc,
				'usage'       => [ 'field' => true ],
			], $extra);
		};

		$meta = [
			// Basic.
			'text'       => $f('basic', 'LuType', __('Single-line text input', 'compactform')),
			'email'      => $f('basic', 'LuMail', __('Validated email address', 'compactform')),
			'tel'        => $f('basic', 'LuPhone', __('Phone number with format check', 'compactform')),
			'url'        => $f('basic', 'LuLink', __('Website or link input', 'compactform')),
			'number'     => $f('basic', 'LuHash', __('Numeric input with min and max', 'compactform')),
			'date'       => $f('basic', 'LuCalendar', __('Browser’s built-in date input', 'compactform'), [ 'title' => __('Date (native)', 'compactform') ]),
			'textarea'   => $f('basic', 'LuAlignLeft', __('Multi-line message box', 'compactform')),
			'quiz'       => $f('basic', 'LuCircleHelp', __('Question with a required answer', 'compactform')),
			'file'       => $f('basic', 'LuPaperclip', __('Attach files to the submission', 'compactform')),
			'hidden'     => $f('basic', 'LuEyeOff', __('Pass values without showing them', 'compactform')),
			'submit'     => $f('basic', 'LuSend', __('Sends the form', 'compactform')),

			// Choice.
			'select'     => $f('choice', 'LuChevronsUpDown', __('Pick one from a list', 'compactform')),
			'radio'      => $f('choice', 'LuCircleDot', __('Pick one, all options visible', 'compactform')),
			'checkbox'   => $f('choice', 'LuSquareCheck', __('Pick any number of options', 'compactform')),
			'acceptance' => $f('choice', 'LuBadgeCheck', __('Terms or consent checkbox', 'compactform')),

			// Advanced.
			'star-rating'      => $f('advanced', 'LuStar', __('Rate from 1 to 5 stars', 'compactform')),
			'country-dropdown' => $f('advanced', 'LuGlobe', __('Searchable list of countries', 'compactform')),
			'date-picker'      => $f('advanced', 'LuCalendarDays', __('Calendar popup with date rules', 'compactform')),
			'time-picker'      => $f('advanced', 'LuClock', __('Pick a time with intervals', 'compactform')),
			'datetime-picker'  => $f('advanced', 'LuCalendarClock', __('Date and time in one input', 'compactform')),
			'signature'        => $f('advanced', 'LuPenTool', __('Draw a signature with mouse or finger', 'compactform')),
			'range-slider'     => $f('advanced', 'LuSlidersHorizontal', __('Pick a value on a slider', 'compactform')),
			'slot-picker'      => $f('advanced', 'LuCalendarCheck', __('Book an available time slot', 'compactform'), [ 'isPro' => true, 'title' => __('Slot Picker', 'compactform') ]),
			'rich-text'        => $f('advanced', 'LuBold', __('Formatted text editor', 'compactform'), [ 'isPro' => true, 'title' => __('Rich Text', 'compactform') ]),
			'dnd-upload'       => $f('advanced', 'LuCloudUpload', __('Multi-file upload with progress', 'compactform'), [ 'isPro' => true, 'title' => __('Drag & Drop Upload', 'compactform') ]),

			// Payments & pricing (fields).
			'stripe-payment'       => $f('payments', 'LuCreditCard', __('Take card payments on submit', 'compactform'), [ 'isPro' => true, 'title' => __('Stripe Payment', 'compactform') ]),
			'calculator'           => $f('payments', 'LuCalculator', __('Live totals from other fields', 'compactform'), [ 'isPro' => true, 'title' => __('Calculator', 'compactform') ]),
			'woo-product-selector' => $f('payments', 'LuShoppingCart', __('Choose products from your store', 'compactform'), [ 'isPro' => true, 'title' => __('WooCommerce Product Selector', 'compactform') ]),
			'select-pricing'       => $f('payments', 'LuTag', __('Attach prices to dropdown options', 'compactform'), [ 'isPro' => true, 'title' => __('Dropdown Pricing', 'compactform'), 'usage' => null, 'addon' => true ]),
			'radio-pricing'        => $f('payments', 'LuTag', __('Attach prices to radio options', 'compactform'), [ 'isPro' => true, 'title' => __('Radio Pricing', 'compactform'), 'usage' => null, 'addon' => true ]),
			'checkbox-pricing'     => $f('payments', 'LuTag', __('Attach prices to checkbox options', 'compactform'), [ 'isPro' => true, 'title' => __('Checkbox Pricing', 'compactform'), 'usage' => null, 'addon' => true ]),

			// Layout.
			'heading'   => $f('layout', 'LuHeading', __('Section title inside a form', 'compactform')),
			'icon'      => $f('layout', 'LuSmile', __('Decorative icon', 'compactform')),
			'divider'   => $f('layout', 'LuMinus', __('Horizontal separator line', 'compactform')),
			'html'      => $f('layout', 'LuCode', __('Custom markup between fields', 'compactform')),
			'container' => $f('layout', 'LuColumns2', __('Place fields in columns', 'compactform')),
			'multistep' => $f('layout', 'LuListOrdered', __('Split a form into steps', 'compactform'), [ 'isPro' => true, 'title' => __('Multistep Form', 'compactform') ]),
			'repeater'  => $f('layout', 'LuCopyPlus', __('Let users add rows of fields', 'compactform'), [ 'isPro' => true, 'title' => __('Repeatable Field Group', 'compactform') ]),

			// Modules: integrations.
			'google-sheet'    => [
				'kind' => 'keys', 'uiGroup' => 'integrations', 'icon' => 'LuSheet', 'isPro' => true,
				'title'         => __('Google Sheet', 'compactform'),
				'description'   => __('Add each entry as a row in a spreadsheet', 'compactform'),
				'usage'         => [ 'path' => 'integrations.googleSheet.enabled' ],
				'configSection' => 'google-sheet-settings',
				'builderPanel'  => 'googleSheet',
			],
			'slack'           => [
				'kind' => 'perform', 'uiGroup' => 'integrations', 'icon' => 'LuHash', 'isPro' => true,
				'title'        => __('Slack', 'compactform'),
				'description'  => __('Post new entries to a Slack channel', 'compactform'),
				'usage'        => [ 'path' => 'integrations.slack.enabled' ],
				'builderPanel' => 'slack',
			],
			'telegram'        => [
				'kind' => 'perform', 'uiGroup' => 'integrations', 'icon' => 'LuSend', 'isPro' => true,
				'title'        => __('Telegram', 'compactform'),
				'description'  => __('Post new entries to a Telegram chat', 'compactform'),
				'usage'        => [ 'path' => 'integrations.telegram.enabled' ],
				'builderPanel' => 'telegram',
			],
			'webhook'         => [
				'kind' => 'perform', 'uiGroup' => 'integrations', 'icon' => 'LuWebhook',
				'description'  => __('Send entry data to any URL', 'compactform'),
				'usage'        => [ 'path' => 'integrations.webhook.enabled' ],
				'builderPanel' => 'webhook',
			],
			'post-submission' => [
				'kind' => 'perform', 'uiGroup' => 'integrations', 'icon' => 'LuFilePlus', 'isPro' => true,
				'title'        => __('Post Submission', 'compactform'),
				'description'  => __('Create a WordPress post from an entry', 'compactform'),
				'usage'        => [ 'path' => 'configuration.postSubmission.enabled' ],
				'builderPanel' => 'postSubmission',
			],

			// Modules: email.
			'default-mail'          => [
				'kind' => 'perform', 'uiGroup' => 'email', 'icon' => 'LuMail',
				'description' => __('Ready-made admin and user email templates', 'compactform'),
				'usage'       => [ 'path' => 'configuration.defaultMail' ],
				'canTurnOff'  => false,
			],
			'spam-protection-guard' => [
				'kind' => 'perform', 'uiGroup' => 'email', 'icon' => 'LuGauge', 'isPro' => true,
				'title'        => __('Rate Limit & Email Lists', 'compactform'),
				'description'  => __('Cap submissions and block listed addresses', 'compactform'),
				'usage'        => [ 'detector' => 'spam-protection-guard' ],
				'builderPanel' => 'spamProtection',
			],
			'imap-sync'             => [
				'kind' => 'keys', 'uiGroup' => 'email', 'icon' => 'LuInbox', 'isPro' => true,
				'title'         => __('Email Reply Sync (IMAP)', 'compactform'),
				'description'   => __('Show email replies inside the entry thread', 'compactform'),
				'usage'         => null,
				'configSection' => 'imap-settings',
			],

			// Modules: security.
			'spam-protection'           => [
				'kind' => 'perform', 'uiGroup' => 'security', 'icon' => 'LuShield',
				'description'  => __('Honeypot, minimum fill time and banned words', 'compactform'),
				'usage'        => [ 'detector' => 'spam-protection' ],
				'builderPanel' => 'spamProtection',
			],
			'google-recaptcha'          => [
				'kind' => 'keys', 'uiGroup' => 'security', 'icon' => 'LuShieldCheck',
				'description'   => __('Invisible v3 bot check from Google', 'compactform'),
				'usage'         => [ 'field' => true ],
				'canTurnOff'    => false,
				'configSection' => 'recaptcha',
			],
			'prevent-duplicate-entries' => [
				'kind' => 'perform', 'uiGroup' => 'security', 'icon' => 'LuCopyX', 'isPro' => true,
				'title'        => __('Prevent Duplicate Entries', 'compactform'),
				'description'  => __('Reject repeat submissions of the same data', 'compactform'),
				'usage'        => [ 'path' => 'configuration.preventDuplicate.enabled' ],
				'builderPanel' => 'preventDuplicate',
			],

			// Modules: payments. Virtual row: no slug of its own in the map; it
			// follows `stripe-payment` and only reports the account keys.
			'stripe-account'            => [
				'kind' => 'keys', 'uiGroup' => 'payments', 'icon' => 'LuCreditCard', 'isPro' => true,
				'virtual'       => true,
				'canTurnOff'    => false,
				'parent'        => 'stripe-payment',
				'title'         => __('Stripe Account', 'compactform'),
				'description'   => __('API keys used by every Stripe Payment field', 'compactform'),
				'usage'         => [ 'field' => true, 'types' => [ 'fcf7_stripe_payment' ] ],
				'configSection' => 'stripe-settings',
			],

			// Modules: workflow.
			'database'                   => [
				'kind' => 'toggle', 'uiGroup' => 'workflow', 'icon' => 'LuDatabase', 'isPro' => true,
				'title'       => __('Form Entries', 'compactform'),
				'description' => __('Store submissions in the dashboard', 'compactform'),
				'usage'       => null,
			],
			'save-continue'              => [
				'kind' => 'perform', 'uiGroup' => 'workflow', 'icon' => 'LuBookmark', 'isPro' => true,
				'title'       => __('Save & Continue Later', 'compactform'),
				'description' => __('Let users resume a half-filled form', 'compactform'),
				'usage'       => [ 'field' => true ],
				'canTurnOff'  => false,
			],
			'submit-redirect-conditions' => [
				'kind' => 'perform', 'uiGroup' => 'workflow', 'icon' => 'LuGitBranch', 'isPro' => true,
				'title'       => __('Conditional Redirect', 'compactform'),
				'description' => __('Send users to different pages after submit, set on the Submit button', 'compactform'),
				'usage'       => null,
			],
			'global-fields'              => [
				'kind' => 'perform', 'uiGroup' => 'workflow', 'icon' => 'LuLayers', 'isPro' => true,
				'title'       => __('Global Fields', 'compactform'),
				'description' => __('One shared setup per field type, applied from the builder', 'compactform'),
				'usage'       => null,
				'canTurnOff'  => false,
			],
			'admin-bar'                  => [
				'kind' => 'toggle', 'uiGroup' => 'workflow', 'icon' => 'LuPencil',
				'description' => __('“Edit form” link on the front end for admins', 'compactform'),
				'usage'       => null,
			],
		];

		return (array) apply_filters('fcf7_extension_meta', $meta);
	}

	/** Schema field types a slug can appear as: `star-rating` → `star-rating`, `fcf7_star_rating`. */
	public static function field_types_for(string $slug, array $meta = []): array {
		if (! empty($meta['usage']['types'])) {
			return array_values((array) $meta['usage']['types']);
		}

		return [ $slug, 'fcf7_' . str_replace('-', '_', $slug) ];
	}

	public static function get_hidden_fields(): array {
		$hidden = get_option(self::HIDDEN_FIELDS_OPTION, []);

		return is_array($hidden) ? array_values(array_filter($hidden, 'is_string')) : [];
	}

	public static function set_hidden_fields(array $slugs): void {
		update_option(self::HIDDEN_FIELDS_OPTION, array_values(array_unique(array_filter(array_map('sanitize_key', $slugs)))), false);
	}

	/** Schema types hidden from the builder palette (fields stay registered and render as before). */
	public static function get_hidden_field_types(): array {
		$meta  = self::meta();
		$types = [];

		foreach (self::get_hidden_fields() as $slug) {
			$types = array_merge($types, self::field_types_for($slug, $meta[ $slug ] ?? []));
		}

		return array_values(array_unique($types));
	}

	/**
	 * Read-only status of site-wide credentials. Never returns secrets.
	 *
	 * @return array<string, array{state: string, label: string}>
	 */
	public static function key_status(): array {
		$status = [];

		$rc                         = (array) get_option('fcf7_recaptcha_settings', []);
		$status['google-recaptcha'] = ! empty($rc['site_key']) && ! empty($rc['secret_key'])
			? [ 'state' => 'ok', 'label' => __('Keys saved', 'compactform') ]
			: [ 'state' => 'missing', 'label' => '' ];

		$gs                     = (array) get_option('fcf7_google_sheet_settings', []);
		$status['google-sheet'] = ! empty($gs['refresh_token'])
			? [ 'state' => 'ok', 'label' => __('Account connected', 'compactform') ]
			: [ 'state' => 'missing', 'label' => '' ];

		$st                       = (array) get_option('fcf7_stripe_settings', []);
		$mode                     = ( $st['mode'] ?? 'test' ) === 'live' ? 'live' : 'test';
		$status['stripe-account'] = ! empty($st[ "{$mode}_publishable_key" ]) && ! empty($st[ "{$mode}_secret_key" ])
			? [ 'state' => 'ok', 'label' => 'live' === $mode ? __('Live keys saved', 'compactform') : __('Test keys saved', 'compactform') ]
			: [ 'state' => 'missing', 'label' => '' ];

		$im                  = (array) get_option('fcf7_imap_settings', []);
		$status['imap-sync'] = ! empty($im['host']) && ! empty($im['username']) && ! empty($im['password'])
			? [ 'state' => 'ok', 'label' => __('Mailbox connected', 'compactform') ]
			: [ 'state' => 'missing', 'label' => '' ];

		return (array) apply_filters('fcf7_extension_key_status', $status);
	}
}
