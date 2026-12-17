<?php

namespace RSAddons\Classes;

use RSAddons\Helpers\Config;

defined( 'ABSPATH' ) || die();

class Admin_Dashboard {

	public function __construct() {
		add_action( 'admin_menu', [ $this, 'register_admin_menu' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
		add_action( 'wp_ajax_rs_save_settings', [ $this, 'ajax_save_settings' ] );
	}

	public function register_admin_menu(): void {
		add_menu_page(
			__( 'Univet Addons', 'univet-addons' ),
			__( 'Univet Addons', 'univet-addons' ),
			'manage_options',
			'univet-addons',
			[ $this, 'render_admin_page' ],
			'dashicons-welcome-learn-more',
			3
		);
	}

	public function enqueue_admin_assets( $hook ): void {
		if ( 'toplevel_page_univet-addons' !== $hook ) {
			return;
		}

		$ver = defined( 'WP_DEBUG' ) && WP_DEBUG ? time() : RSADDONS_VERSION;

		wp_enqueue_style(
			'rs-admin',
			RSADDONS_ASSETS . 'admin/css/admin.min.css',
			[],
			$ver
		);

		wp_enqueue_script(
			'rs-admin',
			RSADDONS_ASSETS . 'admin/js/admin.min.js',
			[ 'jquery' ],
			$ver,
			true
		);

		wp_localize_script(
			'rs-admin',
			'rsAdmin',
			[
				'nonce'   => wp_create_nonce( 'rs_save_settings' ),
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'strings' => [
					'saved'     => __( 'Settings saved successfully!', 'univet-addons' ),
					'error'     => __( 'Error saving settings. Please try again.', 'univet-addons' ),
					'noChanges' => __( 'No changes to save.', 'univet-addons' ),
				]
			]
		);
	}

	public function render_admin_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$widgets    = Config::get_widgets_map();
		$extensions = Config::get_extensions_map();
		$post_types = Config::get_post_types_maps();

		$inactive_widgets    = get_option( Config::$inactive_widgets_key, [] );
		$inactive_extensions = get_option( Config::$inactive_extensions_key, [] );
		$inactive_post_types = get_option( Config::$inactive_post_types_key, [] );

		if ( ! is_array( $inactive_widgets ) ) {
			$inactive_widgets = [];
		}

		if ( ! is_array( $inactive_extensions ) ) {
			$inactive_extensions = [];
		}
		if ( ! is_array( $inactive_post_types ) ) {
			$inactive_post_types = [];
		}

		$active_tab = isset( $_GET[ 'tab' ] ) ? sanitize_text_field( $_GET[ 'tab' ] ) : 'widgets';

		?>
        <div class="rs-dashboard">
            <div class="rs-header">
                <div class="header-content">
                    <h1><?php esc_html_e( 'Univet Addons', 'univet-addons' ); ?></h1>
                    <p><?php esc_html_e( 'Manage Univet widgets, extensions, and custom post types from one place.', 'univet-addons' ); ?></p>
                </div>
                <span class="rs-version">
                    <?php
                    esc_html_e( 'Version: ', 'univet-addons' );
                    echo esc_html( RSADDONS_VERSION );
                    ?>
                </span>
            </div>

            <nav class="rs-nav">
                <a href="?page=univet-addons&tab=widgets" class="rs-nav-tab <?php echo $active_tab === 'widgets' ? 'active' : ''; ?>">
					<?php esc_html_e( 'Widgets', 'univet-addons' ); ?>
                </a>
                <a href="?page=univet-addons&tab=extensions" class="rs-nav-tab <?php echo $active_tab === 'extensions' ? 'active' : ''; ?>">
					<?php esc_html_e( 'Extensions', 'univet-addons' ); ?>
                </a>
                <a href="?page=univet-addons&tab=post-types" class="rs-nav-tab <?php echo $active_tab === 'post-types' ? 'active' : ''; ?>">
					<?php esc_html_e( 'Post Types', 'univet-addons' ); ?>
                </a>
            </nav>

            <div class="rs-content">
				<?php
				switch ( $active_tab ) {
					case 'widgets':
						$this->render_tab_content( $widgets, $inactive_widgets, 'widgets' );
						break;
					case 'extensions':
						$this->render_tab_content( $extensions, $inactive_extensions, 'extensions' );
						break;
					case 'post-types':
						$this->render_tab_content( $post_types, $inactive_post_types, 'post-types' );
						break;
				}
				?>
            </div>
        </div>
		<?php
	}

	private function render_tab_content( $active, $inactive, $type ): void {
		?>
        <div class="rs-settings-form" data-type="<?php echo esc_attr( $type ) ?>">
			<?php $this->render_topbar(); ?>
			<?php if ( ! empty( $active ) ) : ?>
                <div class="rs-section">
                    <div class="rs-items-grid">
						<?php foreach ( $active as $key => $data ) :
							$is_active = ! in_array( $key, $inactive, true );
							?>
                            <div class="rs-item <?php echo $is_active ? 'active' : ''; ?>" data-search="<?php echo esc_attr( strtolower( $data[ 'title' ] ) ); ?>" data-id="<?php echo esc_attr( $key ); ?>">
                                <label class="rs-item-switch">
                                    <input type="checkbox" class="rs-item-checkbox" value="<?php echo esc_attr( $key ); ?>" <?php checked( $is_active ); ?> data-initial="<?php echo $is_active ? '1' : '0'; ?>">
                                    <span class="rs-switch-slider"></span>
                                </label>
                                <div class="rs-item-content">
                                    <h4><?php echo esc_html( $data[ 'title' ] ); ?></h4>
                                </div>
                            </div>
						<?php endforeach; ?>
                    </div>
                    <p class="rs-no-results" style="display: none;"><?php esc_html_e( 'No items found matching your search.', 'univet-addons' ); ?></p>
                </div>
			<?php endif; ?>
        </div>
		<?php
	}

	private function render_topbar(): void {
		?>
        <div class="rs-controls">
            <input type="text" class="rs-search-input" placeholder="<?php esc_attr_e( 'Search specific items', 'univet-addons' ); ?>">
            <button type="button" class="rs-btn-enable"><?php esc_html_e( 'Enable All', 'univet-addons' ); ?></button>
            <button type="button" class="rs-btn-disable"><?php esc_html_e( 'Disable All', 'univet-addons' ); ?></button>
            <button type="button" class="rs-btn-save" disabled>
				<?php esc_html_e( 'Save Changes', 'univet-addons' ); ?>
                <span class="loading-icon"></span>
            </button>
        </div>
		<?php
	}

	public function ajax_save_settings(): void {
		check_ajax_referer( 'rs_save_settings', 'nonce' );
		$option_name = '';
		$all_items   = [];

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => __( 'Permission denied.', 'univet-addons' ) ] );
		}

		$type         = isset( $_POST[ 'type' ] ) ? sanitize_text_field( $_POST[ 'type' ] ) : '';
		$active_items = isset( $_POST[ 'active_items' ] ) ? array_map( 'sanitize_text_field', $_POST[ 'active_items' ] ) : [];
		if ( $type === 'widgets' ) {
			$all_items   = array_keys( Config::get_widgets_map() );
			$option_name = Config::$inactive_widgets_key;
		} elseif ( $type === 'extensions' ) {
			$all_items   = array_keys( Config::get_extensions_map() );
			$option_name = Config::$inactive_extensions_key;
		} elseif ( $type === 'post-types' ) {
			$all_items   = array_keys( Config::get_post_types_maps() );
			$option_name = Config::$inactive_post_types_key;
		} else {
			wp_send_json_error( [ 'message' => __( 'Invalid type.', 'univet-addons' ) ] );
		}

		$inactive_items = array_diff( $all_items, $active_items );
		update_option( $option_name, array_values( $inactive_items ) );

		wp_send_json_success( [ 'message' => __( 'Settings saved successfully!', 'univet-addons' ) ] );
	}
}