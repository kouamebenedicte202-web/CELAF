<?php

namespace RSAddons\Classes;

defined( 'ABSPATH' ) || die();

class Metaboxes {

	public const PREFIX = 'rs_';

	private string $prefix = self::PREFIX;

	public function __construct() {
		add_action( 'cmb2_admin_init', [ $this, 'register_metaboxes' ] );
		add_filter( 'cmb2_override_' . $this->prefix . 'social_links_meta_value', [
			$this,
			'set_default_social_links',
		], 10, 4 );
	}

	public function register_metaboxes(): void {
		$this->rs_faculty_metabox();
		$this->rs_department_metabox();
		$this->rs_program_metabox();
		$this->rs_faculty_member_metabox();
		$this->rs_faculty_member_social_handler_metabox();
		$this->rs_notice_metabox();
		$this->rs_event_metabox();
		$this->rs_research_metabox();
		$this->rs_alumni_metabox();
	}

	public function rs_faculty_metabox(): void {
		$metaBox = new_cmb2_box( [
			'id'           => $this->prefix . 'faculty-metabox',
			'title'        => esc_html__( 'Faculty Options', 'univet-addons' ),
			'object_types' => [ 'faculty' ],
		] );

		$metaBox->add_field( [
			'name'         => esc_html__( 'Icon', 'univet-addons' ),
			'desc'         => esc_html__( 'Select faculty icon', 'univet-addons' ),
			'id'           => $this->prefix . 'faculty_icon',
			'type'         => 'file',
			'options'      => [
				'url' => false,
			],
			'text'         => [
				'add_upload_file_text' => esc_html__( 'Upload Icon', 'univet-addons' ),
			],
			'query_args'   => [
				'type' => [
					'image/jpeg',
					'image/png',
					'image/svg+xml',
				],
			],
			'preview_size' => 'thumbnail',
		] );
	}

	// Department metabox
	public function rs_department_metabox(): void {
		$metaBox = new_cmb2_box( [
			'id'           => $this->prefix . 'department-metabox',
			'title'        => esc_html__( 'Department Options', 'univet-addons' ),
			'object_types' => [ 'department' ],
		] );

		$metaBox->add_field( [
			'name'       => esc_html__( 'Select Faculty', 'univet-addons' ),
			'desc'       => esc_html__( 'Choose related faculty', 'univet-addons' ),
			'id'         => $this->prefix . 'related_faculty_id',
			'type'       => 'select',
			'options_cb' => [ $this, 'get_post_type_callback' ],
			'post_type'  => 'faculty',
		] );

		$metaBox->add_field( [
			'name'         => esc_html__( 'Icon', 'univet-addons' ),
			'desc'         => esc_html__( 'Select faculty icon', 'univet-addons' ),
			'id'           => $this->prefix . 'department_icon',
			'type'         => 'file',
			'options'      => [
				'url' => false,
			],
			'text'         => [
				'add_upload_file_text' => esc_html__( 'Upload Icon', 'univet-addons' ),
			],
			'query_args'   => [
				'type' => [
					'image/jpeg',
					'image/png',
					'image/svg+xml',
				],
			],
			'preview_size' => 'thumbnail',
		] );
	}

	// Program metabox
	public function rs_program_metabox(): void {
		$metaBox = new_cmb2_box( [
			'id'           => $this->prefix . 'program-metabox',
			'title'        => esc_html__( 'Program Options', 'univet-addons' ),
			'object_types' => [ 'program' ],
		] );

		$metaBox->add_field( [
			'name'       => esc_html__( 'Select Faculty', 'univet-addons' ),
			'desc'       => esc_html__( 'Choose related faculty', 'univet-addons' ),
			'id'         => $this->prefix . 'related_faculty_id',
			'type'       => 'select',
			'options_cb' => [ $this, 'get_post_type_callback' ],
			'post_type'  => 'faculty',
		] );

		$metaBox->add_field( [
			'name'       => esc_html__( 'Select Department', 'univet-addons' ),
			'desc'       => esc_html__( 'Choose related department', 'univet-addons' ),
			'id'         => $this->prefix . 'related_department_id',
			'type'       => 'select',
			'options_cb' => [ $this, 'get_post_type_callback' ],
			'post_type'  => 'department',
		] );

		$metaBox->add_field( [
			'name'         => esc_html__( 'Icon', 'univet-addons' ),
			'desc'         => esc_html__( 'Upload an image/svg to show in addon.', 'univet-addons' ),
			'id'           => $this->prefix . 'appearance_icon',
			'type'         => 'file',
			'options'      => [
				'url' => true,
			],
			'text'         => [
				'add_upload_file_text' => esc_html__( 'Upload Icon', 'univet-addons' ),
			],
			'query_args'   => [
				'type' => [
					'image/jpeg',
					'image/png',
					'image/svg+xml',
				],
			],
			'preview_size' => 'large',
		] );

		$metaBox->add_field( [
			'name'        => esc_html__( 'Key Features', 'univet-addons' ),
			'description' => wp_kses_post( 'Use _close_ before text to get close icon.<br>Example: _close_ Key Features' ),
			'id'          => $this->prefix . 'key_features',
			'type'        => 'text',
			'repeatable'  => true,
			'attributes'  => [
				'placeholder' => esc_html__( 'Enter feature...', 'univet-addons' ),
			],
			'text'        => [
				'add_row_text' => esc_html__( 'Add Feature', 'univet-addons' ),
			],
		] );

	}

	// Faculty Member Metabox
	public function rs_faculty_member_metabox(): void {
		$metaBox = new_cmb2_box( [
			'id'           => $this->prefix . 'faculty-member-metabox',
			'title'        => esc_html__( 'Faculty Member Options', 'univet-addons' ),
			'object_types' => [ 'faculty_member' ],
		] );

		$metaBox->add_field( [
			'name' => esc_html__( 'Designation', 'univet-addons' ),
			'id'   => $this->prefix . 'member_designation',
			'type' => 'text',
		] );

		$metaBox->add_field( [
			'name'       => esc_html__( 'Select Faculty', 'univet-addons' ),
			'desc'       => esc_html__( 'Choose related faculty', 'univet-addons' ),
			'id'         => $this->prefix . 'related_faculty_ids',
			'type'       => 'multicheck_inline',
			'options_cb' => [ $this, 'get_post_type_callback' ],
			'post_type'  => 'faculty',
		] );

		$metaBox->add_field( [
			'name'       => esc_html__( 'Select Department', 'univet-addons' ),
			'desc'       => esc_html__( 'Choose related department', 'univet-addons' ),
			'id'         => $this->prefix . 'related_department_ids',
			'type'       => 'multicheck_inline',
			'options_cb' => [ $this, 'get_post_type_callback' ],
			'post_type'  => 'department',
		] );

		$metaBox->add_field( [
			'name'       => esc_html__( 'Select Program', 'univet-addons' ),
			'desc'       => esc_html__( 'Choose related program', 'univet-addons' ),
			'id'         => $this->prefix . 'related_program_ids',
			'type'       => 'multicheck_inline',
			'options_cb' => [ $this, 'get_post_type_callback' ],
			'post_type'  => 'program',
		] );
	}

	// Faculty Member Social Metabox
	public function rs_faculty_member_social_handler_metabox(): void {
		$metaBox = new_cmb2_box( [
			'id'           => $this->prefix . 'faculty-member-social-metabox',
			'title'        => esc_html__( 'Social Links', 'univet-addons' ),
			'object_types' => [ 'faculty_member' ],
		] );

		$groupField = $metaBox->add_field( [
			'id'         => $this->prefix . 'social_links',
			'type'       => 'group',
			'repeatable' => true,
			'options'    => [
				'group_title'    => esc_html__( 'Social Link {#}', 'univet-addons' ),
				'add_button'     => esc_html__( 'Add', 'univet-addons' ),
				'remove_button'  => esc_html__( 'Remove', 'univet-addons' ),
				'sortable'       => true,
				'closed'         => true,
				'remove_confirm' => esc_html__( 'Are you sure you want to remove this social link?', 'univet-addons' ),
			],
		] );

		$metaBox->add_group_field( $groupField, [
			'name'             => esc_html__( 'Icon', 'univet-addons' ),
			'id'               => 'icon',
			'type'             => 'select',
			'options'          => $this->get_social_icon_options(),
			'show_option_none' => esc_html__( 'Choose an icon', 'univet-addons' ),
		] );

		$metaBox->add_group_field( $groupField, [
			'name'       => esc_html__( 'URL', 'univet-addons' ),
			'id'         => 'url',
			'type'       => 'text_url',
			'protocols'  => [ 'http', 'https' ],
			'attributes' => [
				'placeholder' => esc_html__( 'https://facebook.com/username', 'univet-addons' ),
			],
		] );
	}

	// Default Social Link Rows
	public function get_default_social_links(): array {
		return [
			[
				'icon' => 'ri-facebook-fill',
				'url'  => '',
			],
			[
				'icon' => 'ri-twitter-x-fill',
				'url'  => '',
			],
			[
				'icon' => 'ri-instagram-line',
				'url'  => '',
			],
			[
				'icon' => 'ri-linkedin-fill',
				'url'  => '',
			],
		];
	}

	/**
	 * Legacy single social meta keys, mapped to their icon class.
	 * Kept for members saved before the repeatable group existed.
	 */
	public static function get_legacy_social_map(): array {
		return [
			self::PREFIX . 'facebook_url'  => 'ri-facebook-fill',
			self::PREFIX . 'x_url'         => 'ri-twitter-x-fill',
			self::PREFIX . 'instagram_url' => 'ri-instagram-line',
			self::PREFIX . 'linkedin_url'  => 'ri-linkedin-fill',
		];
	}

	// Build group rows out of the legacy single meta keys
	public static function get_legacy_social_links( $post_id ): array {
		$links = [];

		foreach ( self::get_legacy_social_map() as $meta_key => $icon ) {
			$url = get_post_meta( $post_id, $meta_key, true );

			if ( ! empty( $url ) ) {
				$links[] = [
					'icon' => $icon,
					'url'  => $url,
				];
			}
		}

		return $links;
	}

	/**
	 * Social links for the front end. Reads the repeatable group, and falls back
	 * to the legacy single meta keys for members that have not been re-saved.
	 */
	public static function get_social_links( $post_id ): array {
		$links = get_post_meta( $post_id, self::PREFIX . 'social_links', true );

		if ( empty( $links ) || ! is_array( $links ) ) {
			$links = self::get_legacy_social_links( $post_id );
		}

		return array_values( array_filter( $links, function ( $link ) {
			return ! empty( $link[ 'url' ] );
		} ) );
	}

	/**
	 * CMB2 ignores the `default` arg on group fields, so pre-fill the rows here.
	 * Only applies while the meta key is absent - so removed rows stay removed,
	 * and existing legacy values are carried into the group instead of the
	 * empty defaults.
	 */
	public function set_default_social_links( $data, $object_id, $args, $field ) {
		if ( 'cmb2_field_no_override_val' !== $data ) {
			return $data;
		}

		if ( ! $object_id || 'post' !== $args[ 'type' ] ) {
			return $data;
		}

		if ( metadata_exists( 'post', $object_id, $args[ 'field_id' ] ) ) {
			return $data;
		}

		$legacy = self::get_legacy_social_links( $object_id );

		return ! empty( $legacy ) ? $legacy : $this->get_default_social_links();
	}

	// Social Icon Options
	public function get_social_icon_options(): array {
		return [
			'ri-facebook-fill'  => esc_html__( 'Facebook', 'univet-addons' ),
			'ri-twitter-x-fill' => esc_html__( 'Twitter/X', 'univet-addons' ),
			'ri-instagram-line' => esc_html__( 'Instagram', 'univet-addons' ),
			'ri-linkedin-fill'  => esc_html__( 'LinkedIn', 'univet-addons' ),
			'ri-youtube-fill'   => esc_html__( 'YouTube', 'univet-addons' ),
			'ri-whatsapp-fill'  => esc_html__( 'WhatsApp', 'univet-addons' ),
			'ri-telegram-fill'  => esc_html__( 'Telegram', 'univet-addons' ),
			'ri-pinterest-fill' => esc_html__( 'Pinterest', 'univet-addons' ),
			'ri-tiktok-fill'    => esc_html__( 'TikTok', 'univet-addons' ),
			'ri-github-fill'    => esc_html__( 'GitHub', 'univet-addons' ),
			'ri-dribbble-fill'  => esc_html__( 'Dribbble', 'univet-addons' ),
			'ri-behance-fill'   => esc_html__( 'Behance', 'univet-addons' ),
			'ri-global-line'    => esc_html__( 'Website', 'univet-addons' ),
			'ri-mail-fill'      => esc_html__( 'Email', 'univet-addons' ),
		];
	}

	// Notice Metabox
	public function rs_notice_metabox(): void {
		$metaBox = new_cmb2_box( [
			'id'           => $this->prefix . 'notice-metabox',
			'title'        => esc_html__( 'Notice Options', 'univet-addons' ),
			'object_types' => [ 'notice' ],
		] );

		$metaBox->add_field( [
			'name' => esc_html__( 'Notice ID', 'univet-addons' ),
			'desc' => esc_html__( 'Enter notice id/reference number/circular id etc', 'univet-addons' ),
			'id'   => $this->prefix . 'notice_id',
			'type' => 'text',
		] );

		$metaBox->add_field( [
			'name'    => esc_html__( 'Notice File', 'univet-addons' ),
			'desc'    => esc_html__( 'Upload notice file pdf, doc, img etc.', 'univet-addons' ),
			'id'      => $this->prefix . 'notice_file',
			'type'    => 'file',
			'options' => [
				'url' => true,
			],
			'text'    => [
				'add_upload_file_text' => esc_html__( 'Chose File', 'univet-addons' ),
			],
		] );
	}

	// Research Metabox
	public function rs_research_metabox(): void {
		$metaBox = new_cmb2_box( [
			'id'           => $this->prefix . 'research-metabox',
			'title'        => esc_html__( 'Research Options', 'univet-addons' ),
			'object_types' => [ 'research' ],
		] );

		$metaBox->add_field( [
			'name'        => esc_html__( 'Publish Date', 'univet-addons' ),
			'id'          => $this->prefix . 'research_publish_date',
			'type'        => 'text_date_timestamp',
			'date_format' => get_option( 'date_format' ),
		] );
		$metaBox->add_field( [
			'name'    => esc_html__( 'Research File', 'univet-addons' ),
			'desc'    => esc_html__( 'Upload research file pdf, doc, img etc.', 'univet-addons' ),
			'id'      => $this->prefix . 'research_file',
			'type'    => 'file',
			'options' => [
				'url' => true,
			],
			'text'    => [
				'add_upload_file_text' => esc_html__( 'Chose File', 'univet-addons' ),
			],
		] );
		$metaBox->add_field( [
			'name'       => esc_html__( 'Label', 'univet-addons' ),
			'id'         => $this->prefix . 'research_label',
			'type'       => 'text',
			'attributes' => [
				'placeholder' => esc_html__( 'By 4 Researchers', 'univet-addons' ),
			],
		] );
	}

	// Alumni Metabox
	public function rs_alumni_metabox(): void {
		$metaBox = new_cmb2_box( [
			'id'           => $this->prefix . 'alumni-metabox',
			'title'        => esc_html__( 'Alumni Options', 'univet-addons' ),
			'object_types' => [ 'alumni' ],
		] );

		$metaBox->add_field( [
			'name'       => esc_html__( 'Designation', 'univet-addons' ),
			'id'         => $this->prefix . 'alumni_designation',
			'type'       => 'text',
			'attributes' => [
				'placeholder' => esc_html__( 'BSc Computer Science, 2018', 'univet-addons' ),
			],
		] );
	}

	// Event Metabox
	public function rs_event_metabox(): void {
		$metaBox = new_cmb2_box( [
			'id'           => $this->prefix . 'event-metabox',
			'title'        => esc_html__( 'Event Information', 'univet-addons' ),
			'object_types' => [ 'event' ],
		] );

		$metaBox->add_field( [
			'name'        => esc_html__( 'Start Date', 'univet-addons' ),
			'id'          => $this->prefix . 'event_date',
			'type'        => 'text_date_timestamp',
			'date_format' => get_option( 'date_format' ),
		] );

		$metaBox->add_field( [
			'name'        => esc_html__( 'End Date', 'univet-addons' ),
			'id'          => $this->prefix . 'event_end_date',
			'type'        => 'text_date_timestamp',
			'date_format' => get_option( 'date_format' ),
		] );

		$metaBox->add_field( [
			'name'        => esc_html__( 'Start Time', 'univet-addons' ),
			'id'          => $this->prefix . 'event_start_time',
			'type'        => 'text_time',
			'time_format' => 'h:i A',
		] );

		$metaBox->add_field( [
			'name'        => esc_html__( 'End Time', 'univet-addons' ),
			'id'          => $this->prefix . 'event_end_time',
			'type'        => 'text_time',
			'time_format' => 'h:i A',
		] );

		$metaBox->add_field( [
			'name'       => esc_html__( 'Location', 'univet-addons' ),
			'id'         => $this->prefix . 'event_location',
			'type'       => 'text',
			'attributes' => [
				'placeholder' => esc_html__( 'Oxford University', 'univet-addons' ),
			],
		] );
	}

	// Get CallBack Options
	public function get_post_type_callback( $field ): array {
		$post_type = $field->args( 'post_type' ) ?: 'post';

		$options = [];

		$args = [
			'post_type'      => $post_type,
			'posts_per_page' => - 1,
			'post_status'    => 'publish',
			'orderby'        => 'title',
			'order'          => 'ASC',
		];

		$posts = get_posts( $args );

		if ( ! empty( $posts ) ) {
			foreach ( $posts as $post ) {
				$options[ $post->ID ] = $post->post_title;
			}
		} else {
			$options[ '' ] = esc_html__( 'No option found', 'univet-addons' );
		}

		return $options;
	}
}
