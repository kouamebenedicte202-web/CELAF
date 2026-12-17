<?php

namespace Univet\Customizer;

use Univet\Customizer\Control\Dimensions_Control;
use Univet\Customizer\Control\Heading_Control;
use Univet\Customizer\Control\Sortable_Control;
use Univet\Customizer\Control\Switcher_Control;
use WP_Customize_Color_Control;
use WP_Customize_Image_Control;
use WP_Customize_Manager;

class Univet_Customizer {

	private string $prefix = RS_PREFIX;

	public function __construct() {
		$this->include_classes();
		add_action( 'customize_controls_enqueue_scripts', [ $this, 'customizer_scripts' ] );
		add_action( 'customize_controls_print_styles', [ $this, 'customizer_style' ] );

		// Register options
		add_action( 'customize_register', [ $this, 'register_customizer_options' ] );
	}

	public function include_classes(): void {
		require_once RS_INCLUDES . '/customizer/panel/class-custom-panel.php';
		require_once RS_INCLUDES . '/customizer/control/class-switcher-control.php';
		require_once RS_INCLUDES . '/customizer/control/class-heading-control.php';
		require_once RS_INCLUDES . '/customizer/control/class-dimensions-control.php';
		require_once RS_INCLUDES . '/customizer/control/class-sortable-control.php';
	}

	public function customizer_scripts(): void {
		wp_enqueue_script( 'univet-customizer', RS_ASSETS . '/js/customizer.min.js', [ 'jquery' ], RS_THEME_VERSION, true );
	}

	public function customizer_style(): void {
		wp_enqueue_style( 'univet-customizer', RS_ASSETS . '/css/customizer.min.css', [], RS_THEME_VERSION );
	}

	public function register_customizer_options( WP_Customize_Manager $customizer ): void {
		$customizer->add_panel( $this->prefix . 'options_panel', [
			'title'    => esc_html__( 'Univet Options', 'univet' ),
			'priority' => 10,
		] );

		// Resister Nested Panel
		foreach ( $this->register_panels() as $panel ) {
			$customizer->add_panel( new Custom_Panel( $customizer, $this->prefix . $panel[ 'id' ], [
				'title' => $panel[ 'label' ],
				'panel' => $this->prefix . $panel[ 'panel' ],
			] ) );
		}

		// Register Sections
		foreach ( $this->register_sections() as $section ) {
			$customizer->add_section( $this->prefix . $section[ 'id' ], [
				'title' => $section[ 'label' ],
				'panel' => $this->prefix . $section[ 'section' ],
			] );
		}

		foreach ( $this->register_controls() as $section_key => $controls ) {
			foreach ( $controls as $control ) {
				$id      = $this->prefix . $control[ 'id' ];
				$section = $this->prefix . $section_key;

				// Add setting
				$customizer->add_setting( $id, [
					'default'           => $control[ 'default' ] ?? '',
					'sanitize_callback' => $control[ 'sanitize_callback' ] ?? $this->get_sanitize_callback( $control[ 'type' ] ),
					'transport'         => $control[ 'transport' ] ?? 'refresh',
				] );

				// Prepare control arguments
				$args = [
					'label'    => $control[ 'label' ],
					'section'  => $section,
					'settings' => $id,
				];

				if ( ! empty( $control[ 'choices' ] ) ) {
					$args[ 'choices' ] = $control[ 'choices' ];
				}

				if ( ! empty( $control[ 'input_attrs' ] ) ) {
					$args[ 'input_attrs' ] = $control[ 'input_attrs' ];
				}

				if ( ! empty( $control[ 'description' ] ) ) {
					$args[ 'description' ] = $control[ 'description' ];
				}

				if ( ! empty( $control[ 'separator' ] ) ) {
					$args[ 'separator' ] = $control[ 'separator' ];
				}

				if ( isset( $control[ 'active_callback' ] ) ) {
					$args[ 'active_callback' ] = $control[ 'active_callback' ];
				}

				// Register control based on type
				switch ( $control[ 'type' ] ) {
					case 'color':
						$customizer->add_control( new WP_Customize_Color_Control( $customizer, $id, $args ) );
						break;

					case 'image':
						$customizer->add_control( new WP_Customize_Image_Control( $customizer, $id, $args ) );
						break;

					case 'rs-switcher':
						$customizer->add_control( new Switcher_Control( $customizer, $id, $args ) );
						break;

					case 'rs-heading':
						$customizer->add_control( new Heading_Control( $customizer, $id, $args ) );
						break;

					case 'rs-dimensions':
						$customizer->add_control( new Dimensions_Control( $customizer, $id, $args ) );
						break;

					case 'rs-sortable':
						$customizer->add_control( new Sortable_Control( $customizer, $id, $args ) );
						break;

					default:
						$args[ 'type' ] = $control[ 'type' ];
						$customizer->add_control( $id, $args );
						break;
				}
			}
		}
	}

	public function register_panels(): array {
		return [
			[
				'id'    => 'general_options',
				'label' => esc_html__( 'General', 'univet' ),
				'panel' => 'options_panel'
			],
			[
				'id'    => 'color_typography',
				'label' => esc_html__( 'Color & Typography', 'univet' ),
				'panel' => 'options_panel'
			],
			[
				'id'    => 'header_options',
				'label' => esc_html__( 'Header', 'univet' ),
				'panel' => 'options_panel'
			],
			[
				'id'    => 'blog_options',
				'label' => esc_html__( 'Blog', 'univet' ),
				'panel' => 'options_panel'
			]
		];
	}

	public function register_sections(): array {
		return [
			[
				'id'      => 'layout_options',
				'label'   => esc_html__( 'Layout', 'univet' ),
				'section' => 'general_options'
			],
			[
				'id'      => 'preloader_options',
				'label'   => esc_html__( 'Preloader', 'univet' ),
				'section' => 'general_options'
			],
			[
				'id'      => 'back_to_top_options',
				'label'   => esc_html__( 'Back To Top', 'univet' ),
				'section' => 'general_options'
			],
			[
				'id'      => 'color_options',
				'label'   => esc_html__( 'Color', 'univet' ),
				'section' => 'color_typography'
			],
			[
				'id'      => 'typography_options',
				'label'   => esc_html__( 'Typography', 'univet' ),
				'section' => 'color_typography'
			],
			[
				'id'      => 'branding_options',
				'label'   => esc_html__( 'Branding', 'univet' ),
				'section' => 'options_panel'
			],
			[
				'id'      => 'header_btn_options',
				'label'   => esc_html__( 'Button', 'univet' ),
				'section' => 'header_options'
			],
			[
				'id'      => 'header_sp_options',
				'label'   => esc_html__( 'Slide Panel (Mobile)', 'univet' ),
				'section' => 'header_options'
			],
			[
				'id'      => 'footer_options',
				'label'   => esc_html__( 'Footer', 'univet' ),
				'section' => 'options_panel'
			],
			[
				'id'      => 'page_title_options',
				'label'   => esc_html__( 'Page Title', 'univet' ),
				'section' => 'options_panel'
			],
			[
				'id'      => 'blog_archive_options',
				'label'   => esc_html__( 'Blog Archive', 'univet' ),
				'section' => 'blog_options'
			],
			[
				'id'      => 'blog_details_options',
				'label'   => esc_html__( 'Blog Details', 'univet' ),
				'section' => 'blog_options'
			],
			[
				'id'      => 'cpt_options',
				'label'   => esc_html__( 'Custom Post Type', 'univet' ),
				'section' => 'options_panel'
			],
			[
				'id'      => '404_options',
				'label'   => esc_html__( '404 Page', 'univet' ),
				'section' => 'options_panel'
			],
			[
				'id'      => 'woocommerce_options',
				'label'   => esc_html__( 'Woocommerce', 'univet' ),
				'section' => 'options_panel'
			],
			[
				'id'      => 'custom_scripts_options',
				'label'   => esc_html__( 'Custom Scripts', 'univet' ),
				'section' => 'options_panel'
			],
		];
	}

	public function register_controls(): array {
		return [
			// Site Layout settings
			'layout_options'         => [
				[
					'id'          => 'container_width',
					'label'       => esc_html__( 'Container Width', 'univet' ),
					'type'        => 'number',
					'description' => esc_html__( 'Site default container width', 'univet' ),
					'input_attrs' => [
						'min'         => 0,
						'step'        => 1,
						'placeholder' => esc_html__( '1320', 'univet' ),
					],
				],
				[
					'id'          => 'body_bg_heading',
					'type'        => 'rs-heading',
					'label'       => esc_html__( 'Body Background', 'univet' ),
					'description' => esc_html__( 'Set the <body> background.', 'univet' ),
				],
				[
					'id'      => 'body_bg_color',
					'label'   => esc_html__( 'Background Color', 'univet' ),
					'type'    => 'color',
					'default' => '',
				],
				[
					'id'    => 'body_bg_img',
					'label' => esc_html__( 'Background Image', 'univet' ),
					'type'  => 'image',
				],
				[
					'id'      => 'body_bg_img_position',
					'label'   => esc_html__( 'Background Position', 'univet' ),
					'type'    => 'select',
					'default' => 'center center',
					'choices' => [
						'center center' => esc_html__( 'Center Center', 'univet' ),
						'center left'   => esc_html__( 'Center Left', 'univet' ),
						'center right'  => esc_html__( 'Center Right', 'univet' ),
						'top center'    => esc_html__( 'Top Center', 'univet' ),
						'top left'      => esc_html__( 'Top Left', 'univet' ),
						'top right'     => esc_html__( 'Top Right', 'univet' ),
						'bottom center' => esc_html__( 'Bottom Center', 'univet' ),
						'bottom left'   => esc_html__( 'Bottom Left', 'univet' ),
						'bottom right'  => esc_html__( 'Bottom Right', 'univet' ),
						'unset'         => esc_html__( 'Unset', 'univet' ),
					],
				],
				[
					'id'      => 'body_bg_img_size',
					'label'   => esc_html__( 'Background Position', 'univet' ),
					'type'    => 'select',
					'default' => 'cover',
					'choices' => [
						'auto'    => esc_html__( 'Auto', 'univet' ),
						'cover'   => esc_html__( 'Cover', 'univet' ),
						'contain' => esc_html__( 'Contain', 'univet' ),
						'unset'   => esc_html__( 'Unset', 'univet' ),
					],
				],
				[
					'id'      => 'body_bg_img_repeat',
					'label'   => esc_html__( 'Background Repeat', 'univet' ),
					'type'    => 'select',
					'default' => 'no-repeat',
					'choices' => [
						'repeat'    => esc_html__( 'Repeat', 'univet' ),
						'repeat-x'  => esc_html__( 'Repeat X', 'univet' ),
						'repeat-y'  => esc_html__( 'Repeat Y', 'univet' ),
						'no-repeat' => esc_html__( 'No Repeat', 'univet' ),
						'space'     => esc_html__( 'Space', 'univet' ),
						'round'     => esc_html__( 'Round', 'univet' ),
						'unset'     => esc_html__( 'Unset', 'univet' ),
					],
				]
			],

			// Preloader Options
			'preloader_options'      => [
				[
					'id'      => 'show_preloader',
					'label'   => esc_html__( 'Show Preloader', 'univet' ),
					'type'    => 'rs-switcher',
					'default' => false,
				],
				[
					'id'              => 'preloader_img',
					'label'           => esc_html__( 'Preloader Image', 'univet' ),
					'type'            => 'image',
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_preloader' );
					},
					'default'         => RS_ASSETS . '/img/preloader.png'
				],
				[
					'id'              => 'preloader_style_heading',
					'type'            => 'rs-heading',
					'label'           => esc_html__( 'Style', 'univet' ),
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_preloader' );
					},
				],
				[
					'id'              => 'preloader_circle_color',
					'label'           => esc_html__( 'Animate Circle Color', 'univet' ),
					'type'            => 'color',
					'default'         => '',
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_preloader' );
					},
				],
				[
					'id'              => 'preloader_border_color',
					'label'           => esc_html__( 'Animate Border Color', 'univet' ),
					'type'            => 'color',
					'default'         => '',
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_preloader' );
					},
				],
				[
					'id'              => 'preloader_bg_color',
					'label'           => esc_html__( 'Wrapper Background Color', 'univet' ),
					'type'            => 'color',
					'default'         => '',
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_preloader' );
					},
				],
			],

			// Back to the top Options
			'back_to_top_options'    => [
				[
					'id'      => 'show_back_to_top',
					'label'   => esc_html__( 'Show Back to Top', 'univet' ),
					'type'    => 'rs-switcher',
					'default' => false,
				],
				[
					'id'              => 'btt_bg_color',
					'label'           => esc_html__( 'Background Color', 'univet' ),
					'type'            => 'color',
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_back_to_top' );
					}
				],
				[
					'id'              => 'btt_bg_hover_color',
					'label'           => esc_html__( 'Background Color(Hover)', 'univet' ),
					'type'            => 'color',
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_back_to_top' );
					}
				],
				[
					'id'              => 'btt_icon_color',
					'label'           => esc_html__( 'Icon Color', 'univet' ),
					'type'            => 'color',
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_back_to_top' );
					}
				],
				[
					'id'              => 'btt_icon_hover_color',
					'label'           => esc_html__( 'Icon Color(Hover)', 'univet' ),
					'type'            => 'color',
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_back_to_top' );
					}
				],
				[
					'id'              => 'btt_circle_b_c',
					'label'           => esc_html__( 'Circle Border Color', 'univet' ),
					'type'            => 'color',
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_back_to_top' );
					}
				],
				[
					'id'              => 'btt_circle_hover_b_c',
					'label'           => esc_html__( 'Circle Border Color(Hover)', 'univet' ),
					'type'            => 'color',
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_back_to_top' );
					}
				],
			],

			// Color Options
			'color_options'          => [
				// Primary
				[
					'id'        => 'primary_color_heading',
					'label'     => esc_html__( 'Primary Color', 'univet' ),
					'type'      => 'rs-heading',
					'separator' => 'none'
				],
				[
					'id'    => 'primary_color',
					'label' => esc_html__( 'Pick Color', 'univet' ),
					'type'  => 'color',
				],
				[
					'id'    => 'primary_fg_color',
					'label' => esc_html__( 'Foreground Color', 'univet' ),
					'type'  => 'color',
				],
				// Secondary
				[
					'id'    => 'secondary_color_heading',
					'label' => esc_html__( 'Secondary Color', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'    => 'secondary_color',
					'label' => esc_html__( 'Pick Color', 'univet' ),
					'type'  => 'color',
				],
				[
					'id'    => 'secondary_fg_color',
					'label' => esc_html__( 'Foreground Color', 'univet' ),
					'type'  => 'color',
				],
				// Body
				[
					'id'    => 'body_color_heading',
					'label' => esc_html__( 'Body Text Color', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'    => 'body_color',
					'label' => esc_html__( 'Pick Color', 'univet' ),
					'type'  => 'color',
				],
				// Heading
				[
					'id'    => 'heading_color_heading',
					'label' => esc_html__( 'Heading Color', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'    => 'heading_color',
					'label' => esc_html__( 'Pick Color', 'univet' ),
					'type'  => 'color',
				],
				// Border Color
				[
					'id'    => 'border_color_heading',
					'label' => esc_html__( 'Border Color', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'    => 'border_color',
					'label' => esc_html__( 'Pick Color', 'univet' ),
					'type'  => 'color',
				],
				// Shade Color
				[
					'id'    => 'shade_color_heading',
					'label' => esc_html__( 'Shade Color', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'    => 'shade_color',
					'label' => esc_html__( 'Pick Color', 'univet' ),
					'type'  => 'color',
				],
			],

			// Typography Options
			'typography_options'     => [
				[
					'id'          => 'typo_settings_info',
					'label'       => esc_html__( 'Note:', 'univet' ),
					'type'        => 'rs-heading',
					'description' => esc_html__( 'Please set your typography using Elementor’s Site Settings. This ensures better responsive control across all devices', 'univet' ),
					'separator'   => 'none'
				],
				// Body Font
				[
					'id'    => 'body_typography_heading',
					'label' => esc_html__( 'Body Typography', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'      => 'body_font',
					'label'   => esc_html__( 'Select Font', 'univet' ),
					'type'    => 'select',
					'default' => '',
					'choices' => $this->common_google_fonts()
				],
				[
					'id'      => 'body_font_weight',
					'label'   => esc_html__( 'Font Weight', 'univet' ),
					'type'    => 'select',
					'default' => '',
					'choices' => [
						''    => 'Default',
						'900' => 'Black',
						'800' => 'Extra Bold',
						'700' => 'Bold',
						'600' => 'Semi Bold',
						'500' => 'Medium',
						'400' => 'Normal',
						'300' => 'Light',
					]
				],
				[
					'id'      => 'body_font_size',
					'label'   => esc_html__( 'Font Size (PX)', 'univet' ),
					'type'    => 'number',
					'default' => '',
				],
				[
					'id'      => 'body_font_lh',
					'label'   => esc_html__( 'Line Height (EM)', 'univet' ),
					'type'    => 'number',
					'default' => '',
				],
				// Heading Font
				[
					'id'    => 'all_heading_typography_heading',
					'label' => esc_html__( 'All Heading Typography', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'      => 'all_heading_font',
					'label'   => esc_html__( 'Select Font', 'univet' ),
					'type'    => 'select',
					'default' => '',
					'choices' => $this->common_google_fonts()
				],
				[
					'id'      => 'all_heading_font_weight',
					'label'   => esc_html__( 'Font Weight', 'univet' ),
					'type'    => 'select',
					'default' => '',
					'choices' => [
						''    => 'Default',
						'900' => 'Black',
						'800' => 'Extra Bold',
						'700' => 'Bold',
						'600' => 'Semi Bold',
						'500' => 'Medium',
						'400' => 'Normal',
						'300' => 'Light',
					]
				],
				// Heading H1 Font
				[
					'id'    => 'h1_typography_heading',
					'label' => esc_html__( 'H1 Typography', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'      => 'h1_heading_font',
					'label'   => esc_html__( 'Select Font', 'univet' ),
					'type'    => 'select',
					'default' => '',
					'choices' => $this->common_google_fonts()
				],
				[
					'id'      => 'h1_heading_font_weight',
					'label'   => esc_html__( 'Font Weight', 'univet' ),
					'type'    => 'select',
					'default' => '',
					'choices' => [
						''    => 'Default',
						'900' => 'Black',
						'800' => 'Extra Bold',
						'700' => 'Bold',
						'600' => 'Semi Bold',
						'500' => 'Medium',
						'400' => 'Normal',
						'300' => 'Light',
					]
				],
				[
					'id'      => 'h1_heading_font_size',
					'label'   => esc_html__( 'Font Size (PX)', 'univet' ),
					'type'    => 'number',
					'default' => '',
				],
				[
					'id'      => 'h1_heading_font_lh',
					'label'   => esc_html__( 'Line Height (EM)', 'univet' ),
					'type'    => 'number',
					'default' => '',
				],
				// Heading H2 Font
				[
					'id'    => 'h2_typography_heading',
					'label' => esc_html__( 'H2 Typography', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'      => 'h2_heading_font',
					'label'   => esc_html__( 'Select Font', 'univet' ),
					'type'    => 'select',
					'default' => '',
					'choices' => $this->common_google_fonts()
				],
				[
					'id'      => 'h2_heading_font_weight',
					'label'   => esc_html__( 'Font Weight', 'univet' ),
					'type'    => 'select',
					'default' => '',
					'choices' => [
						''    => 'Default',
						'900' => 'Black',
						'800' => 'Extra Bold',
						'700' => 'Bold',
						'600' => 'Semi Bold',
						'500' => 'Medium',
						'400' => 'Normal',
						'300' => 'Light',
					]
				],
				[
					'id'      => 'h2_heading_font_size',
					'label'   => esc_html__( 'Font Size (PX)', 'univet' ),
					'type'    => 'number',
					'default' => '',
				],
				[
					'id'      => 'h2_heading_font_lh',
					'label'   => esc_html__( 'Line Height (EM)', 'univet' ),
					'type'    => 'number',
					'default' => '',
				],
				// Heading H3 Font
				[
					'id'    => 'h3_typography_heading',
					'label' => esc_html__( 'H3 Typography', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'      => 'h3_heading_font',
					'label'   => esc_html__( 'Select Font', 'univet' ),
					'type'    => 'select',
					'default' => '',
					'choices' => $this->common_google_fonts()
				],
				[
					'id'      => 'h3_heading_font_weight',
					'label'   => esc_html__( 'Font Weight', 'univet' ),
					'type'    => 'select',
					'default' => '',
					'choices' => [
						''    => 'Default',
						'900' => 'Black',
						'800' => 'Extra Bold',
						'700' => 'Bold',
						'600' => 'Semi Bold',
						'500' => 'Medium',
						'400' => 'Normal',
						'300' => 'Light',
					]
				],
				[
					'id'      => 'h3_heading_font_size',
					'label'   => esc_html__( 'Font Size (PX)', 'univet' ),
					'type'    => 'number',
					'default' => '',
				],
				[
					'id'      => 'h3_heading_font_lh',
					'label'   => esc_html__( 'Line Height (EM)', 'univet' ),
					'type'    => 'number',
					'default' => '',
				],
				// Heading H4 Font
				[
					'id'    => 'h4_typography_heading',
					'label' => esc_html__( 'H4 Typography', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'      => 'h4_heading_font',
					'label'   => esc_html__( 'Select Font', 'univet' ),
					'type'    => 'select',
					'default' => '',
					'choices' => $this->common_google_fonts()
				],
				[
					'id'      => 'h4_heading_font_weight',
					'label'   => esc_html__( 'Font Weight', 'univet' ),
					'type'    => 'select',
					'default' => '',
					'choices' => [
						''    => 'Default',
						'900' => 'Black',
						'800' => 'Extra Bold',
						'700' => 'Bold',
						'600' => 'Semi Bold',
						'500' => 'Medium',
						'400' => 'Normal',
						'300' => 'Light',
					]
				],
				[
					'id'      => 'h4_heading_font_size',
					'label'   => esc_html__( 'Font Size (PX)', 'univet' ),
					'type'    => 'number',
					'default' => '',
				],
				[
					'id'      => 'h4_heading_font_lh',
					'label'   => esc_html__( 'Line Height (EM)', 'univet' ),
					'type'    => 'number',
					'default' => '',
				],
				// Heading H5 Font
				[
					'id'    => 'h5_typography_heading',
					'label' => esc_html__( 'H5 Typography', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'      => 'h5_heading_font',
					'label'   => esc_html__( 'Select Font', 'univet' ),
					'type'    => 'select',
					'default' => '',
					'choices' => $this->common_google_fonts()
				],
				[
					'id'      => 'h5_heading_font_weight',
					'label'   => esc_html__( 'Font Weight', 'univet' ),
					'type'    => 'select',
					'default' => '',
					'choices' => [
						''    => 'Default',
						'900' => 'Black',
						'800' => 'Extra Bold',
						'700' => 'Bold',
						'600' => 'Semi Bold',
						'500' => 'Medium',
						'400' => 'Normal',
						'300' => 'Light',
					]
				],
				[
					'id'      => 'h5_heading_font_size',
					'label'   => esc_html__( 'Font Size (PX)', 'univet' ),
					'type'    => 'number',
					'default' => '',
				],
				[
					'id'      => 'h5_heading_font_lh',
					'label'   => esc_html__( 'Line Height (EM)', 'univet' ),
					'type'    => 'number',
					'default' => '',
				],
				// Heading H6 Font
				[
					'id'    => 'h6_typography_heading',
					'label' => esc_html__( 'H6 Typography', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'      => 'h6_heading_font',
					'label'   => esc_html__( 'Select Font', 'univet' ),
					'type'    => 'select',
					'default' => '',
					'choices' => $this->common_google_fonts()
				],
				[
					'id'      => 'h6_heading_font_weight',
					'label'   => esc_html__( 'Font Weight', 'univet' ),
					'type'    => 'select',
					'default' => '',
					'choices' => [
						''    => 'Default',
						'900' => 'Black',
						'800' => 'Extra Bold',
						'700' => 'Bold',
						'600' => 'Semi Bold',
						'500' => 'Medium',
						'400' => 'Normal',
						'300' => 'Light',
					]
				],
				[
					'id'      => 'h6_heading_font_size',
					'label'   => esc_html__( 'Font Size (PX)', 'univet' ),
					'type'    => 'number',
					'default' => '',
				],
				[
					'id'      => 'h6_heading_font_lh',
					'label'   => esc_html__( 'Line Height (EM)', 'univet' ),
					'type'    => 'number',
					'default' => '',
				],
			],

			// Branding Options
			'branding_options'       => [
				[
					'id'    => 'site_logo_heading',
					'type'  => 'rs-heading',
					'label' => esc_html__( 'Site Logo', 'univet' ),
				],
				[
					'id'      => 'primary_logo',
					'label'   => esc_html__( 'Primary Logo', 'univet' ),
					'type'    => 'image',
					'default' => RS_ASSETS . '/img/logo.png'
				],
				[
					'id'      => 'secondary_logo',
					'label'   => esc_html__( 'Secondary Logo', 'univet' ),
					'type'    => 'image',
					'default' => RS_ASSETS . '/img/logo.png'
				],
			],

			// Header Button Options
			'header_btn_options'     => [
				[
					'id'      => 'show_header_btn',
					'label'   => esc_html__( 'Show Button', 'univet' ),
					'type'    => 'rs-switcher',
					'default' => false,
				],
				[
					'id'              => 'header_btn_text',
					'label'           => esc_html__( 'Button Text', 'univet' ),
					'type'            => 'text',
					'default'         => esc_html__( 'Get a Quote', 'univet' ),
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_header_btn' );
					}
				],
				[
					'id'              => 'header_btn_url',
					'label'           => esc_html__( 'Button URL', 'univet' ),
					'type'            => 'url',
					'default'         => '#',
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_header_btn' );
					}
				],
				[
					'id'              => 'header_btn_icon',
					'label'           => esc_html__( 'Button Icon', 'univet' ),
					'type'            => 'select',
					'choices'         => $this->common_remix_icon_options(),
					'default'         => 'default',
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_header_btn' );
					}
				],
				[
					'id'              => 'header_btn_custom_icon',
					'label'           => esc_html__( 'Custom Icon', 'univet' ),
					'type'            => 'image',
					'default'         => 'default',
					'active_callback' => function () {
						$icon = get_theme_mod( $this->prefix . 'header_btn_icon' );
						$show = get_theme_mod( $this->prefix . 'show_header_btn' );

						return $icon === 'custom' && (bool) $show;
					}
				],
				[
					'id'              => 'header_btn_icon_dir',
					'label'           => esc_html__( 'Button Icon Direction', 'univet' ),
					'type'            => 'select',
					'choices'         => [
						'icon-right' => esc_html__( 'Right', 'univet' ),
						'icon-left'  => esc_html__( 'Left', 'univet' ),
					],
					'default'         => 'icon-right',
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_header_btn' );
					}
				],
				[
					'id'              => 'header_btn_style_heading',
					'type'            => 'rs-heading',
					'label'           => esc_html__( 'Button Style', 'univet' ),
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_header_btn' );
					}
				],
				[
					'id'              => 'header_btn_color',
					'type'            => 'color',
					'label'           => esc_html__( 'Color', 'univet' ),
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_header_btn' );
					}
				],
				[
					'id'              => 'header_btn_bg',
					'type'            => 'color',
					'label'           => esc_html__( 'Background Color', 'univet' ),
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_header_btn' );
					}
				],
				[
					'id'              => 'header_btn_hover_color',
					'type'            => 'color',
					'label'           => esc_html__( 'Color (Hover)', 'univet' ),
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_header_btn' );
					}
				],
				[
					'id'              => 'header_btn_hover_bg',
					'type'            => 'color',
					'label'           => esc_html__( 'Background Color (Hover)', 'univet' ),
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_header_btn' );
					}
				],
			],

			// Header Slide Panel Mobile
			'header_sp_options'      => [
				[
					'id'      => 'show_slide_panel_btn',
					'label'   => esc_html__( 'Display button on panel', 'univet' ),
					'type'    => 'rs-switcher',
					'default' => false,
				],
			],

			// Footer Options
			'footer_options'         => [
				[
					'id'      => 'copyright_text',
					'label'   => esc_html__( 'Copyright Text', 'univet' ),
					'type'    => 'textarea',
					'default' => esc_html__( 'Copyright © 2026. All rights reserved.', 'univet' )
				],
				[
					'id'    => 'footer_style_heading',
					'label' => esc_html__( 'Footer Styling', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'    => 'footer_text_color',
					'label' => esc_html__( 'Text Color', 'univet' ),
					'type'  => 'color',
				],
				[
					'id'    => 'footer_bg_color',
					'label' => esc_html__( 'Background Color', 'univet' ),
					'type'  => 'color'
				]
			],

			// Page title options
			'page_title_options'     => [
				[
					'id'      => 'show_page_title',
					'label'   => esc_html__( 'Page Title', 'univet' ),
					'type'    => 'rs-switcher',
					'default' => true,
				],
				[
					'id'              => 'show_breadcrumb',
					'label'           => esc_html__( 'Show Breadcrumb', 'univet' ),
					'type'            => 'rs-switcher',
					'default'         => true,
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_page_title' );
					}
				],
				[
					'id'              => 'page_title_heading',
					'label'           => esc_html__( 'Page Title Style', 'univet' ),
					'type'            => 'rs-heading',
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_page_title' );
					}
				],
				[
					'id'              => 'page_title_bg_color',
					'label'           => esc_html__( 'Background Color', 'univet' ),
					'type'            => 'color',
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_page_title' );
					}
				],
				[
					'id'              => 'page_title_bg_img',
					'label'           => esc_html__( 'Background Image', 'univet' ),
					'type'            => 'image',
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_page_title' );
					}
				],
				[
					'id'              => 'pt_bg_img_position',
					'label'           => esc_html__( 'Background Position', 'univet' ),
					'type'            => 'select',
					'default'         => 'center center',
					'choices'         => [
						'center center' => esc_html__( 'Center Center', 'univet' ),
						'center left'   => esc_html__( 'Center Left', 'univet' ),
						'center right'  => esc_html__( 'Center Right', 'univet' ),
						'top center'    => esc_html__( 'Top Center', 'univet' ),
						'top left'      => esc_html__( 'Top Left', 'univet' ),
						'top right'     => esc_html__( 'Top Right', 'univet' ),
						'bottom center' => esc_html__( 'Bottom Center', 'univet' ),
						'bottom left'   => esc_html__( 'Bottom Left', 'univet' ),
						'bottom right'  => esc_html__( 'Bottom Right', 'univet' ),
						'unset'         => esc_html__( 'Unset', 'univet' ),
					],
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_page_title' );
					}
				],
				[
					'id'              => 'pt_bg_img_size',
					'label'           => esc_html__( 'Background Position', 'univet' ),
					'type'            => 'select',
					'default'         => 'cover',
					'choices'         => [
						'auto'    => esc_html__( 'Auto', 'univet' ),
						'cover'   => esc_html__( 'Cover', 'univet' ),
						'contain' => esc_html__( 'Contain', 'univet' ),
						'unset'   => esc_html__( 'Unset', 'univet' ),
					],
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_page_title' );
					}
				],
				[
					'id'              => 'pt_bg_img_repeat',
					'label'           => esc_html__( 'Background Repeat', 'univet' ),
					'type'            => 'select',
					'default'         => 'no-repeat',
					'choices'         => [
						'repeat'    => esc_html__( 'Repeat', 'univet' ),
						'repeat-x'  => esc_html__( 'Repeat X', 'univet' ),
						'repeat-y'  => esc_html__( 'Repeat Y', 'univet' ),
						'no-repeat' => esc_html__( 'No Repeat', 'univet' ),
						'space'     => esc_html__( 'Space', 'univet' ),
						'round'     => esc_html__( 'Round', 'univet' ),
						'unset'     => esc_html__( 'Unset', 'univet' ),
					],
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'show_page_title' );
					}
				],
			],

			// Blog Archive Options
			'blog_archive_options'   => [
				[
					'id'      => 'blog_archive_title',
					'label'   => esc_html__( 'Blog Archive Title', 'univet' ),
					'type'    => 'text',
					'default' => esc_html__( 'Latest News', 'univet' ),
				],
				[
					'id'          => 'blog_archive_sidebar',
					'label'       => esc_html__( 'Sidebar', 'univet' ),
					'type'        => 'select',
					'choices'     => [
						'left-sidebar'  => esc_html__( 'Left Sidebar', 'univet' ),
						'right-sidebar' => esc_html__( 'Right Sidebar', 'univet' ),
						'no-sidebar'    => esc_html__( 'No Sidebar', 'univet' ),
					],
					'default'     => 'right-sidebar',
					'description' => esc_html__( 'Choose a sidebar layout for the blog archive page.', 'univet' ),
				],
				[
					'id'          => 'blog_archive_meta',
					'label'       => esc_html__( 'Show Post Meta', 'univet' ),
					'type'        => 'rs-switcher',
					'default'     => true,
					'description' => esc_html__( 'Show or hide post meta on the blog archive page.', 'univet' )
				],
				[
					'id'              => 'archive_meta_items',
					'label'           => esc_html__( 'Meta Items', 'univet' ),
					'type'            => 'rs-sortable',
					'choices'         => [
						'category' => esc_html__( 'Category', 'univet' ),
						'author'   => esc_html__( 'Author', 'univet' ),
						'date'     => esc_html__( 'Date', 'univet' ),
						'comments' => esc_html__( 'Comments', 'univet' ),
					],
					'default'         => [ 'author', 'date', 'comments' ],
					'description'     => esc_html__( 'Select the post meta you want to display on the blog archive page.', 'univet' ),
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'blog_archive_meta' );
					}
				],
				[
					'id'              => 'archive_meta_icon',
					'label'           => esc_html__( 'Show Meta Icon', 'univet' ),
					'type'            => 'rs-switcher',
					'default'         => true,
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'blog_archive_meta' );
					}
				],
				[
					'id'              => 'archive_meta_divider',
					'label'           => esc_html__( 'Show Meta Divider', 'univet' ),
					'type'            => 'rs-switcher',
					'default'         => false,
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'blog_archive_meta' );
					}
				],
				[
					'id'              => 'archive_meta_first_cat',
					'label'           => esc_html__( 'Display first category only?', 'univet' ),
					'type'            => 'rs-switcher',
					'default'         => true,
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'blog_archive_meta' );
					}
				],
				[
					'id'      => 'archive_excerpt',
					'label'   => esc_html__( 'Post Excerpt', 'univet' ),
					'type'    => 'rs-switcher',
					'default' => true,
				],
				[
					'id'              => 'archive_excerpt_word',
					'label'           => esc_html__( 'Excerpt Word Count', 'univet' ),
					'type'            => 'number',
					'default'         => 25,
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'archive_excerpt' );
					}
				],
				[
					'id'      => 'archive_read_more',
					'label'   => esc_html__( 'Read More Button', 'univet' ),
					'type'    => 'rs-switcher',
					'default' => true,
				],
				[
					'id'              => 'archive_read_more_text',
					'label'           => esc_html__( 'Read More Text', 'univet' ),
					'type'            => 'text',
					'default'         => esc_html__( 'Read More', 'univet' ),
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'archive_read_more' );
					}
				]
			],

			// Blog Details options
			'blog_details_options'   => [
				[
					'id'          => 'blog_details_sidebar',
					'label'       => esc_html__( 'Sidebar', 'univet' ),
					'type'        => 'select',
					'choices'     => [
						'left-sidebar'  => esc_html__( 'Left Sidebar', 'univet' ),
						'right-sidebar' => esc_html__( 'Right Sidebar', 'univet' ),
						'no-sidebar'    => esc_html__( 'No Sidebar', 'univet' ),
					],
					'default'     => 'right-sidebar',
					'description' => esc_html__( 'Choose a sidebar layout for the blog details page.', 'univet' ),
				],
				[
					'id'          => 'blog_details_meta',
					'label'       => esc_html__( 'Show Post Meta', 'univet' ),
					'type'        => 'rs-switcher',
					'default'     => true,
					'description' => esc_html__( 'Show or hide post meta on the blog details page.', 'univet' )
				],
				[
					'id'              => 'details_meta_items',
					'label'           => esc_html__( 'Meta Items', 'univet' ),
					'type'            => 'rs-sortable',
					'choices'         => [
						'category' => esc_html__( 'Category', 'univet' ),
						'author'   => esc_html__( 'Author', 'univet' ),
						'date'     => esc_html__( 'Date', 'univet' ),
						'comments' => esc_html__( 'Comments', 'univet' ),
					],
					'default'         => [ 'author', 'date', 'comments' ],
					'description'     => esc_html__( 'Select the post meta you want to display on the blog details page.', 'univet' ),
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'blog_details_meta' );
					}
				],
				[
					'id'              => 'details_meta_icon',
					'label'           => esc_html__( 'Show Meta Icon', 'univet' ),
					'type'            => 'rs-switcher',
					'default'         => true,
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'blog_details_meta' );
					}
				],
				[
					'id'              => 'details_meta_divider',
					'label'           => esc_html__( 'Show Meta Divider', 'univet' ),
					'type'            => 'rs-switcher',
					'default'         => false,
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'blog_details_meta' );
					}
				],
				[
					'id'              => 'details_meta_first_cat',
					'label'           => esc_html__( 'Display first category only?', 'univet' ),
					'type'            => 'rs-switcher',
					'default'         => true,
					'active_callback' => function () {
						return (bool) get_theme_mod( $this->prefix . 'blog_details_meta' );
					}
				],
				[
					'id'      => 'details_post_tags',
					'label'   => esc_html__( 'Show Post Tags', 'univet' ),
					'type'    => 'rs-switcher',
					'default' => true,
				],
				[
					'id'      => 'details_post_author',
					'label'   => esc_html__( 'Post Author', 'univet' ),
					'type'    => 'rs-switcher',
					'default' => false,
				],
				[
					'id'      => 'details_post_nav',
					'label'   => esc_html__( 'Post Navigation', 'univet' ),
					'type'    => 'rs-switcher',
					'default' => true,
				],
			],

			// CPT Options
			'cpt_options'            => [
				[
					'id'          => 'cpt_heading',
					'label'       => esc_html__( 'Custom Post Type', 'univet' ),
					'type'        => 'rs-heading',
					'description' => esc_html__( 'After updating the CPT options, go to Settings > Permalinks and save your changes.', 'univet' ),
				],
				[
					'id'    => 'faculty_cpt_heading',
					'label' => esc_html__( 'Faculty', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'    => 'faculty_cpt_slug',
					'label' => esc_html__( 'Slug', 'univet' ),
					'type'  => 'text',
				],
				[
					'id'    => 'department_cpt_heading',
					'label' => esc_html__( 'Department', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'    => 'department_cpt_slug',
					'label' => esc_html__( 'Slug', 'univet' ),
					'type'  => 'text',
				],
				[
					'id'    => 'program_cpt_heading',
					'label' => esc_html__( 'Program', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'    => 'program_cpt_slug',
					'label' => esc_html__( 'Slug', 'univet' ),
					'type'  => 'text',
				],
				[
					'id'    => 'program_level_tax_title',
					'label' => esc_html__( 'Level Taxonomy Title', 'univet' ),
					'type'  => 'text',
				],
				[
					'id'    => 'faculty_member_cpt_heading',
					'label' => esc_html__( 'Faculty Member', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'    => 'faculty_member_cpt_slug',
					'label' => esc_html__( 'Slug', 'univet' ),
					'type'  => 'text',
				],
				[
					'id'    => 'faculty_member_role_tax_slug',
					'label' => esc_html__( 'Role Taxonomy Slug', 'univet' ),
					'type'  => 'text',
				],
				[
					'id'    => 'notice_cpt_heading',
					'label' => esc_html__( 'Notice', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'    => 'notice_cpt_slug',
					'label' => esc_html__( 'Slug', 'univet' ),
					'type'  => 'text',
				],
				[
					'id'    => 'notice_cat_tax_slug',
					'label' => esc_html__( 'Category Taxonomy Slug', 'univet' ),
					'type'  => 'text',
				],
				[
					'id'    => 'research_cpt_heading',
					'label' => esc_html__( 'Research', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'    => 'research_cpt_slug',
					'label' => esc_html__( 'Slug', 'univet' ),
					'type'  => 'text',
				],
				[
					'id'    => 'research_cat_tax_slug',
					'label' => esc_html__( 'Category Taxonomy Slug', 'univet' ),
					'type'  => 'text',
				],
				[
					'id'    => 'alumni_cpt_heading',
					'label' => esc_html__( 'Alumni', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'    => 'alumni_cpt_slug',
					'label' => esc_html__( 'Slug', 'univet' ),
					'type'  => 'text',
				],
				[
					'id'    => 'alumni_cat_tax_slug',
					'label' => esc_html__( 'Category Taxonomy Slug', 'univet' ),
					'type'  => 'text',
				],
				[
					'id'    => 'career_cpt_heading',
					'label' => esc_html__( 'Career', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'    => 'career_cpt_slug',
					'label' => esc_html__( 'Slug', 'univet' ),
					'type'  => 'text',
				],
				[
					'id'    => 'career_cat_tax_slug',
					'label' => esc_html__( 'Category Taxonomy Slug', 'univet' ),
					'type'  => 'text',
				],
				[
					'id'    => 'event_cpt_heading',
					'label' => esc_html__( 'Event', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'    => 'event_cpt_slug',
					'label' => esc_html__( 'Slug', 'univet' ),
					'type'  => 'text',
				],
				[
					'id'    => 'event_cat_tax_slug',
					'label' => esc_html__( 'Category Taxonomy Slug', 'univet' ),
					'type'  => 'text',
				],
			],

			// 404 Options
			'404_options'            => [
				[
					'id'      => '404_title',
					'label'   => esc_html__( 'title', 'univet' ),
					'type'    => 'text',
					'default' => esc_html__( '404', 'univet' ),

				],
				[
					'id'      => '404_subtitle',
					'label'   => esc_html__( 'Subtitle', 'univet' ),
					'type'    => 'text',
					'default' => esc_html__( 'Oops! Nothing Was Found!', 'univet' ),
				],
				[
					'id'      => '404_message',
					'label'   => esc_html__( 'Message', 'univet' ),
					'type'    => 'text',
					'default' => esc_html__( 'The page you are looking for does not exist or has been moved', 'univet' ),
				],
				[
					'id'      => '404_button_text',
					'label'   => esc_html__( 'Button text', 'univet' ),
					'type'    => 'text',
					'default' => esc_html__( 'Go to Home', 'univet' ),
				],
			],

			// Woocommerce
			'woocommerce_options'    => [
				[
					'id'          => 'product_loop_per_page',
					'label'       => esc_html__( 'Products per page', 'univet' ),
					'description' => esc_html__( 'Show number of products per page', 'univet' ),
					'type'        => 'number',
					'default'     => 12,
				],
				[
					'id'          => 'product_loop_per_row',
					'label'       => esc_html__( 'Products per row', 'univet' ),
					'description' => esc_html__( 'Show number of products per row', 'univet' ),
					'type'        => 'number',
					'default'     => 3,
				],
				[
					'id'    => 'related_products_heading',
					'label' => esc_html__( 'Related Products', 'univet' ),
					'type'  => 'rs-heading',
				],
				[
					'id'      => 'details_post_nav',
					'label'   => esc_html__( 'Show Related Products', 'univet' ),
					'type'    => 'rs-switcher',
					'default' => true,
				],
				[
					'id'          => 'related_product_per_page',
					'label'       => esc_html__( 'Products per page', 'univet' ),
					'type'        => 'number',
					'description' => esc_html__( 'Show number of products per page', 'univet' ),
					'default'     => 3,
				],
				[
					'id'          => 'related_product_per_row',
					'label'       => esc_html__( 'Products per row', 'univet' ),
					'description' => esc_html__( 'Show number of products per row', 'univet' ),
					'type'        => 'number',
					'default'     => 3,
				],
			],

			// Custom scripts options
			'custom_scripts_options' => [
				[
					'id'          => 'custom_js_code_head',
					'label'       => esc_html__( 'Js Code(Head)', 'univet' ),
					'type'        => 'textarea',
					'description' => esc_html__( 'Add your custom JavaScript code here (without <script> tags). The code will be inserted via the wp_head hook.', 'univet' )
				],
				[
					'id'          => 'custom_js_code_footer',
					'label'       => esc_html__( 'Js Code(Footer)', 'univet' ),
					'type'        => 'textarea',
					'description' => esc_html__( 'Add your custom JavaScript code here (without <script> tags). The code will be inserted via the wp_footer hook.', 'univet' )
				]
			]
		];
	}

	public function get_sanitize_callback( $type ): callable {
		switch ( $type ) {
			case 'rs-sortable':
				return [ $this, 'sanitize_array_value' ];

			case 'number':
				return [ $this, 'sanitize_nullable_int' ];

			case 'checkbox':
			case 'rs-switcher':
				return 'rest_sanitize_boolean';

			case 'color':
				return 'sanitize_hex_color';

			case 'url':
				return 'esc_url_raw';

			case 'email':
				return 'sanitize_email';

			default:
				return 'sanitize_text_field';
		}
	}

	public function sanitize_nullable_int( $value ): int {
		$value = trim( $value );

		if ( $value === '' ) {
			return 0;
		}

		return intval( $value );
	}

	public function sanitize_array_value( $value ): array {
		$value = (array) $value;

		foreach ( $value as $key => $sub_value ) {
			$value[ $key ] = sanitize_text_field( $sub_value );
		}

		return $value;
	}

	public function common_remix_icon_options(): array {
		return [
			''                       => esc_html__( 'None', 'univet' ),
			'default'                => esc_html__( 'Default', 'univet' ),
			'custom'                 => esc_html__( 'Custom', 'univet' ),
			'ri-arrow-right-line'    => esc_html__( 'Arrow Right', 'univet' ),
			'ri-arrow-left-line'     => esc_html__( 'Arrow Left', 'univet' ),
			'ri-arrow-down-line'     => esc_html__( 'Arrow Down', 'univet' ),
			'ri-arrow-up-line'       => esc_html__( 'Arrow Up', 'univet' ),
			'ri-arrow-right-up-line' => esc_html__( 'Arrow Right Up', 'univet' ),
			'ri-arrow-left-up-line'  => esc_html__( 'Arrow Left Up', 'univet' ),
			'ri-link'                => esc_html__( 'Link', 'univet' ),
			'ri-user-line'           => esc_html__( 'User', 'univet' ),
			'ri-login-box-line'      => esc_html__( 'Login', 'univet' ),
			'ri-logout-box-line'     => esc_html__( 'Logout', 'univet' ),
			'ri-add-line'            => esc_html__( 'Plus', 'univet' ),
			'ri-settings-3-line'     => esc_html__( 'Gear', 'univet' ),
			'ri-download-line'       => esc_html__( 'Download', 'univet' ),
			'ri-upload-line'         => esc_html__( 'Upload', 'univet' ),
		];
	}

	public function common_google_fonts(): array {
		return [
			''                    => esc_html__( 'Default', 'univet' ),
			'Space Grotesk'       => esc_html__( 'Space Grotesk', 'univet' ),
			'Open Sans'           => esc_html__( 'Open Sans', 'univet' ),
			'Oswald'              => esc_html__( 'Oswald', 'univet' ),
			'Playfair Display'    => esc_html__( 'Playfair Display', 'univet' ),
			'Montserrat'          => esc_html__( 'Montserrat', 'univet' ),
			'Nunito Sans'         => esc_html__( 'Nunito Sans', 'univet' ),
			'Inter'               => esc_html__( 'Inter', 'univet' ),
			'Rajdhani'            => esc_html__( 'Rajdhani', 'univet' ),
			'Comfortaa'           => esc_html__( 'Comfortaa', 'univet' ),
			'Raleway'             => esc_html__( 'Raleway', 'univet' ),
			'Droid Sans'          => esc_html__( 'Droid Sans', 'univet' ),
			'Lato'                => esc_html__( 'Lato', 'univet' ),
			'Arvo'                => esc_html__( 'Arvo', 'univet' ),
			'EB Garamond'         => esc_html__( 'EB Garamond', 'univet' ),
			'Noto Sans'           => esc_html__( 'Noto Sans', 'univet' ),
			'Lora'                => esc_html__( 'Lora', 'univet' ),
			'Poppins'             => esc_html__( 'Poppins', 'univet' ),
			'Merriweather'        => esc_html__( 'Merriweather', 'univet' ),
			'Oxygen'              => esc_html__( 'Oxygen', 'univet' ),
			'PT Serif'            => esc_html__( 'PT Serif', 'univet' ),
			'PT Sans'             => esc_html__( 'PT Sans', 'univet' ),
			'PT Sans Narrow'      => esc_html__( 'PT Sans Narrow', 'univet' ),
			'Public Sans'         => esc_html__( 'Public Sans', 'univet' ),
			'Cabin'               => esc_html__( 'Cabin', 'univet' ),
			'Oranienbaum'         => esc_html__( 'Oranienbaum', 'univet' ),
			'Fjalla One'          => esc_html__( 'Fjalla One', 'univet' ),
			'Francois One'        => esc_html__( 'Francois One', 'univet' ),
			'Rubik'               => esc_html__( 'Rubik', 'univet' ),
			'Jost'                => esc_html__( 'Jost', 'univet' ),
			'Suranna'             => esc_html__( 'Suranna', 'univet' ),
			'Barlow'              => esc_html__( 'Barlow', 'univet' ),
			'Josefin Sans'        => esc_html__( 'Josefin Sans', 'univet' ),
			'Teko'                => esc_html__( 'Teko', 'univet' ),
			'Kanit'               => esc_html__( 'Kanit', 'univet' ),
			'Libre Baskerville'   => esc_html__( 'Libre Baskerville', 'univet' ),
			'Plus Jakarta Sans'   => esc_html__( 'Plus Jakarta Sans', 'univet' ),
			'Sarabun'             => esc_html__( 'Sarabun', 'univet' ),
			'Fira Sans'           => esc_html__( 'Fira Sans', 'univet' ),
			'Arimo'               => esc_html__( 'Arimo', 'univet' ),
			'Ubuntu'              => esc_html__( 'Ubuntu', 'univet' ),
			'Bitter'              => esc_html__( 'Bitter', 'univet' ),
			'Yantramanav'         => esc_html__( 'Yantramanav', 'univet' ),
			'Droid Serif'         => esc_html__( 'Droid Serif', 'univet' ),
			'Roboto'              => esc_html__( 'Roboto', 'univet' ),
			'Open Sans Condensed' => esc_html__( 'Open Sans Condensed', 'univet' ),
			'Roboto Condensed'    => esc_html__( 'Roboto Condensed', 'univet' ),
			'Roboto Slab'         => esc_html__( 'Roboto Slab', 'univet' ),
			'Yanone Kaffeesatz'   => esc_html__( 'Yanone Kaffeesatz', 'univet' ),
			'Rokkitt'             => esc_html__( 'Rokkitt', 'univet' ),
			'Outfit'              => esc_html__( 'Outfit', 'univet' ),
			'Maitree'             => esc_html__( 'Maitree', 'univet' ),
			'Saira Condensed'     => esc_html__( 'Saira Condensed', 'univet' ),
			'Oxanium'             => esc_html__( 'Oxanium', 'univet' ),
			'Source Code Pro'     => esc_html__( 'Source Code Pro', 'univet' ),
			'Rozha One'           => esc_html__( 'Rozha One', 'univet' ),
			'Urbanist'            => esc_html__( 'Urbanist', 'univet' ),
			'Livvic'              => esc_html__( 'Livvic', 'univet' ),
		];
	}
}

new Univet_Customizer;
