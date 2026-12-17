<?php

namespace CompactForm\Classes;

use CompactForm\Helpers\Config;

defined( 'ABSPATH' ) || die();

final class CF7_Init {

	private static ?self $instance = null;

	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
		add_action( 'wp_enqueue_scripts', [ $this, 'register_vendor_assets' ], 5 );
		add_action( 'admin_enqueue_scripts', [ $this, 'register_vendor_assets' ], 5 );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_theme_css' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_theme_css' ] );
		add_action( 'init', [ $this, 'load_extensions' ], 0 );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_list_row_action' ] );
		// Catch-all for styles enqueued too late for wp_head (a page builder rendering a form
		// at wp_footer priority). WP_Styles::do_items() skips anything already printed, so this
		// is a no-op on every normal page and only flushes what a late renderer queued.
		add_action( 'wp_footer', 'wp_print_styles', 999 );
	}

	public function load_extensions(): void {
		require_once FCF7_INCLUDES . '/extensions/class-form-builder.php';
		new \CompactForm\Extensions\Form_Builder();

		foreach ( Config::get_extensions_flat_map() as $slug => $data ) {
			if ( ! Config::is_extension_active( $slug ) ) {
				continue;
			}

			$class = $this->load_component( $slug, ! empty( $data['is_pro'] ) );

			if ( $class && class_exists( $class ) ) {
				new $class();
			}
		}
	}

	private function load_component( string $slug, bool $is_pro = false ): ?string {
		$file = FCF7_INCLUDES . '/extensions/class-' . $slug . '.php';

		if ( ! file_exists( $file ) ) {
			return null;
		}

		include_once $file;

		return '\\CompactForm\\Extensions\\' . $this->slug_to_class_name( $slug );
	}

	private function slug_to_class_name( string $slug ): string {
		return str_replace( ' ', '_', ucwords( str_replace( [ '-', '_' ], ' ', $slug ) ) );
	}

	/**
	 * Adds an "Edit with CompactForm" row action to the CF7 forms list table.
	 *
	 * CF7's WPCF7_Contact_Form_List_Table::handle_row_actions() hardcodes its actions and
	 * WP_List_Table::row_actions() has no filter, so the link is added client-side. It points at
	 * the same edit URL as the core Edit action.
	 */
	public function enqueue_list_row_action( string $hook ): void {
		if ( 'toplevel_page_wpcf7' !== $hook ) {
			return;
		}

		// Read-only page-context flags (list screen, or a single form's screen?), not
		// submitted/processed data — nothing is mutated here, so there's no CSRF surface a
		// nonce would protect.
		if ( isset( $_GET['post'] ) || isset( $_GET['action'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		wp_register_script( 'fcf7-list-row-action', false, [], FCF7_VERSION, true );
		wp_enqueue_script( 'fcf7-list-row-action' );
		wp_add_inline_script(
			'fcf7-list-row-action',
			'(function(){'
			. 'var label=' . wp_json_encode( __( 'Edit with CompactForm', 'compactform' ) ) . ';'
			. 'var rows=document.querySelectorAll("#the-list .row-actions");'
			. 'Array.prototype.forEach.call(rows,function(row){'
			. 'var edit=row.querySelector(".edit a");'
			. 'if(!edit||row.querySelector(".fcf7-builder-edit")){return;}'
			// row_actions() puts its " | " separator inside every span but the last one.
			. 'var last=row.lastElementChild;'
			. 'if(last){last.appendChild(document.createTextNode(" | "));}'
			. 'var span=document.createElement("span");span.className="fcf7-builder-edit";'
			. 'var link=document.createElement("a");link.href=edit.href;link.textContent=label;'
			. 'span.appendChild(link);row.appendChild(span);'
			. '});})();'
		);
	}

	public function register_vendor_assets(): void {
		foreach ( Config::get_vendor_assets() as $key => $config ) {
			$handle = $config['handle'] ?? $key;
			$url    = FCF7_ASSETS . 'vendor/' . $config['path'];

			if ( 'style' === $config['type'] ) {
				wp_register_style( $handle, $url, $config['deps'] ?? [], $config['version'] );
			} else {
				wp_register_script( $handle, $url, $config['deps'] ?? [], $config['version'], $config['in_footer'] ?? true );
			}
		}
	}

	public function enqueue_theme_css(): void {
		wp_enqueue_style( 'fcf7-theme', FCF7_ASSETS . 'css/fcf7-theme.min.css', [], FCF7_VERSION );
	}

	public function enqueue_admin_theme_css($hook): void {
		if ( ! $hook || strpos($hook, "wpcf7") === false ) {
			return;
		}

		wp_enqueue_style( 'fcf7-theme', FCF7_ASSETS . 'css/fcf7-theme.min.css', [], FCF7_VERSION );
	}
}
