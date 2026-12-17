<?php

/**
 * Sanitizer — strict wp_kses allowlist for API-delivered HTML.
 *
 * This is the supply-chain safety layer: every HTML blob coming from
 * the marketing API MUST pass through Sanitizer::sanitize() before
 * output. Only layout/text markup survives — no script, iframe, form,
 * event attributes or javascript: URLs, even if the API is compromised.
 *
 * Inline `style` attributes are allowed but their values are filtered
 * by WordPress' safecss_filter_attr(), which strips dangerous and
 * unknown CSS properties.
 *
 * @package RSTheme\Marketing\Nerio
 */

namespace RSTheme\Marketing\Univet_Addons;

defined('ABSPATH') || exit;

final class Sanitizer {
	/**
	 * URL protocols allowed in href/src. Everything else (javascript:,
	 * data:, etc.) is stripped by wp_kses.
	 */
	public const PROTOCOLS = array( 'http', 'https' );

	/**
	 * Extra CSS properties allowed in `style` attributes on top of
	 * WordPress' defaults (position/fixed overlays stay blocked).
	 */
	public const EXTRA_CSS = array( 'box-shadow', 'gap', 'row-gap', 'column-gap', 'display' );

	/**
	 * Sanitize an API HTML blob for output in wp-admin.
	 *
	 * @param string $html Raw HTML from the marketing API.
	 * @return string Safe HTML, ready to echo.
	 */
	public static function sanitize(string $html): string {
		if ('' === $html) {
			return '';
		}

		$filter = static function (array $properties): array {
			return array_merge($properties, self::EXTRA_CSS);
		};

		// Scope the CSS extension to this one wp_kses call so it never
		// loosens style filtering elsewhere on the site.
		add_filter('safe_style_css', $filter);
		$clean = wp_kses($html, self::allowed_html(), self::PROTOCOLS);
		remove_filter('safe_style_css', $filter);

		return $clean;
	}

	/**
	 * The tag/attribute allowlist, in wp_kses format.
	 *
	 * Products can extend it via the `{product}_marketing_allowed_html`
	 * filter, but should never add script-capable tags or on* attributes.
	 */
	public static function allowed_html(): array {
		$global = array(
			'class' => true,
			'id'    => true,
			'style' => true,
			'title' => true,
		);

		$tags = array(
			'div'    => $global,
			'span'   => $global,
			'p'      => $global,
			'h1'     => $global,
			'h2'     => $global,
			'h3'     => $global,
			'h4'     => $global,
			'h5'     => $global,
			'h6'     => $global,
			'ul'     => $global,
			'ol'     => $global,
			'li'     => $global,
			'strong' => $global,
			'em'     => $global,
			'br'     => array(),
			'button' => $global,
			'a'      => array_merge(
				$global,
				array(
					'href'   => true,
					'target' => true,
					'rel'    => true,
				)
			),
			'img'    => array_merge(
				$global,
				array(
					'src'     => true,
					'alt'     => true,
					'width'   => true,
					'height'  => true,
					'loading' => true,
				)
			),
		);

		/**
		 * Filters the marketing HTML allowlist.
		 *
		 * @param array $tags Allowed tags/attributes in wp_kses format.
		 */
		return apply_filters(Manager::instance()->key('allowed_html'), $tags);
	}
}
