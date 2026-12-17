<?php

namespace RSAddons\Extensions;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || die();

class Gsap_Interaction {

	public function __construct() {
		add_action( 'elementor/element/section/section_advanced/after_section_end', [ $this, 'register_controls' ], 10, 1 );
		add_action( 'elementor/element/column/section_advanced/after_section_end', [ $this, 'register_controls' ], 10, 1 );
		add_action( 'elementor/element/common/_section_style/after_section_end', [ $this, 'register_controls' ], 10, 1 );

		add_action( 'elementor/element/container/section_layout/after_section_end', [ $this, 'gsap_scroll_fixed_control' ], 3 );
		add_action( 'elementor/element/section/section_advanced/after_section_end', [ $this, 'gsap_scroll_fixed_control' ], 3 );

		add_action( 'elementor/frontend/before_render', [ $this, 'gsap_before_section_render' ], 3 );

		add_filter( 'body_class', [ $this, 'gsap_body_class' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ] );
	}


	public function register_controls( $section ) {
		$section->start_controls_section(
			'rs_exten_gsap_intaraction_section',
			[
				'label' => 'RS GSAP Interaction',
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);
		$section->add_control(
			'rs_exten_gsap_panal_notice',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => __( '<strong>GSAP Extension</strong> Does not work in Editor page.', 'univet-addons' ),
				'content_classes' => 'rs-panel-notice',
			]
		);

		$section->add_control(
			'rs_exten_gsap_scroll_move_options',
			[
				'label'   => esc_html__( 'Scroll Move Options', 'univet-addons' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);
		$section->add_control(
			'rs_exten_gsap_scroll_move',
			[
				'label'        => __( 'Scroll Move', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
				'render_type'  => 'template',
				'label_on'     => __( 'Enable', 'univet-addons' ),
				'label_off'    => __( 'Disable', 'univet-addons' ),
				'prefix_class' => 'gsap-move-',
			]
		);
		$section->add_control(
			'rs_exten_gsap_scroll_move_dir',
			[
				'label'     => esc_html__( 'Direction', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'right',
				'options'   => [
					'top'    => esc_html__( 'Top', 'univet-addons' ),
					'right'  => esc_html__( 'Right', 'univet-addons' ),
					'bottom' => esc_html__( 'Bottom', 'univet-addons' ),
					'left'   => esc_html__( 'Left', 'univet-addons' ),
				],
				'condition' => [
					'rs_exten_gsap_scroll_move' => 'yes'
				]
			]
		);
		$section->add_control(
			'rs_exten_gsap_scroll_move_top_distance',
			[
				'label'        => esc_html__( 'Distance To Top', 'univet-addons' ),
				'type'         => Controls_Manager::NUMBER,
				'min'          => - 1000,
				'max'          => 1000,
				'step'         => 2,
				'prefix_class' => 'up-',
				'condition'    => [
					'rs_exten_gsap_scroll_move'     => 'yes',
					'rs_exten_gsap_scroll_move_dir' => 'top'
				]
			]
		);
		$section->add_control(
			'rs_exten_gsap_scroll_move_right_distance',
			[
				'label'        => esc_html__( 'Distance To Right', 'univet-addons' ),
				'type'         => Controls_Manager::NUMBER,
				'min'          => - 1000,
				'max'          => 1000,
				'step'         => 2,
				'prefix_class' => 'right-',
				'condition'    => [
					'rs_exten_gsap_scroll_move'     => 'yes',
					'rs_exten_gsap_scroll_move_dir' => 'right'
				]
			]
		);
		$section->add_control(
			'rs_exten_gsap_scroll_move_bottom_distance',
			[
				'label'        => esc_html__( 'Distance To Bottom', 'univet-addons' ),
				'type'         => Controls_Manager::NUMBER,
				'min'          => - 1000,
				'max'          => 1000,
				'step'         => 2,
				'prefix_class' => 'down-',
				'condition'    => [
					'rs_exten_gsap_scroll_move'     => 'yes',
					'rs_exten_gsap_scroll_move_dir' => 'bottom'
				]
			]
		);
		$section->add_control(
			'rs_exten_gsap_scroll_move_left_distance',
			[
				'label'        => esc_html__( 'Distance To Left', 'univet-addons' ),
				'type'         => Controls_Manager::NUMBER,
				'min'          => - 1000,
				'max'          => 1000,
				'step'         => 2,
				'prefix_class' => 'left-',
				'condition'    => [
					'rs_exten_gsap_scroll_move'     => 'yes',
					'rs_exten_gsap_scroll_move_dir' => 'left'
				]
			]
		);
		$section->add_control(
			'rs_exten_gsap_scroll_move_start_from',
			[
				'label'        => esc_html__( 'Start From (0 to 100)', 'univet-addons' ),
				'type'         => Controls_Manager::NUMBER,
				'min'          => - 100,
				'max'          => 100,
				'step'         => 2,
				'prefix_class' => 'start-',
				'condition'    => [
					'rs_exten_gsap_scroll_move' => 'yes',
				]
			]
		);

		$section->add_control(
			'rs_exten_gsap_scroll_rotate_options',
			[
				'label'     => esc_html__( 'Scroll Rotate Options', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
			]
		);
		$section->add_control(
			'rs_exten_gsap_scroll_rotation',
			[
				'label'        => esc_html__( 'Rotation', 'univet-addons' ),
				'type'         => Controls_Manager::SELECT,
				'default'      => '',
				'options'      => [
					''       => esc_html__( 'Not Set', 'univet-addons' ),
					'normal' => esc_html__( 'Clockwise', 'univet-addons' ),
					'anti'   => esc_html__( 'Anti Clockwise', 'univet-addons' ),
				],
				'prefix_class' => 'gsap-rotate-',
			]
		);
		$section->add_control(
			'rs_exten_gsap_scroll_rotation_degree',
			[
				'label'        => esc_html__( 'Degree (0 to 360)', 'univet-addons' ),
				'type'         => Controls_Manager::NUMBER,
				'min'          => - 1000,
				'max'          => 1000,
				'prefix_class' => 'to-',
				'condition'    => [
					'rs_exten_gsap_scroll_rotation' => [ 'normal', 'anti' ],
				]
			]
		);

		$section->add_control(
			'rs_exten_gsap_sticky_ripple_options',
			[
				'label'     => esc_html__( 'Sticky Ripple Options', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
			]
		);
		$section->add_control(
			'rs_exten_gsap_sticky_ripple',
			[
				'label'        => __( 'Sticky Ripple', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
				'render_type'  => 'template',
				'label_on'     => __( 'Enable', 'univet-addons' ),
				'label_off'    => __( 'Disable', 'univet-addons' ),
				'prefix_class' => 'rs-tween_max_btn-',
			]
		);
		$section->add_control(
			'rs_exten_gsap_sticky_ripple_distance_max',
			[
				'label'        => esc_html__( 'Distance Max (0-10)', 'univet-addons' ),
				'placeholder'  => esc_html__( '7', 'univet-addons' ),
				'type'         => Controls_Manager::NUMBER,
				'min'          => 0,
				'max'          => 10,
				'step'         => 5,
				'prefix_class' => 'offset-hover-max-',
				'condition'    => [
					'rs_exten_gsap_sticky_ripple' => 'yes'
				]
			]
		);
		$section->add_control(
			'rs_exten_gsap_sticky_ripple_distance_min',
			[
				'label'        => esc_html__( 'Distance Min (0-10)', 'univet-addons' ),
				'placeholder'  => esc_html__( '5', 'univet-addons' ),
				'type'         => Controls_Manager::NUMBER,
				'min'          => 0,
				'max'          => 10,
				'step'         => 5,
				'prefix_class' => 'offset-hover-min-',
				'condition'    => [
					'rs_exten_gsap_sticky_ripple' => 'yes'
				]
			]
		);
		$section->end_controls_section();
	}

	public function gsap_scroll_fixed_control( $section ) {
		$tabs_field = Controls_Manager::TAB_CONTENT;

		if ( 'section' === $section->get_name() || 'container' === $section->get_name() ) {
			$tabs_field = Controls_Manager::TAB_LAYOUT;
		}

		$section->start_controls_section(
			'_section_rs_gsap_scroll_fixed_control',
			[
				'label' => __( 'RS GSAP Scroll Fixed', 'univet-addons' ),
				'tab'   => $tabs_field,
			]
		);
		$section->add_control(
			'gsap_scroll_fixed_panal_notice',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => __( '<strong>GSAP Scroll Fixed</strong> Does not work in Editor page.', 'univet-addons' ),
				'content_classes' => 'rs-panel-notice',
			]
		);
		$section->add_control(
			'gsap_scroll_fixed',
			[
				'label'       => __( 'Scroll Fixed', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => true,
				'options'     => [
					''               => __( 'Default', 'univet-addons' ),
					'gsap-fixed'     => __( 'For Section Main Container', 'univet-addons' ),
					'gsap-fixed-yes' => __( 'For Inner', 'univet-addons' )
				],
				'default'     => '',
			]
		);
		$section->add_control(
			'gsap_scroll_fixed_start_at',
			[
				'label'        => esc_html__( 'Start at (e.g. 200)', 'univet-addons' ),
				'type'         => Controls_Manager::NUMBER,
				'min'          => - 1000,
				'max'          => 1000,
				'step'         => 2,
				'prefix_class' => 'start-',
				'condition'    => [
					'gsap_scroll_fixed' => [ 'gsap-fixed', 'gsap-fixed-yes' ]
				]
			]
		);
		$section->add_control(
			'gsap_scroll_fixed_responsive_condition',
			[
				'label'     => esc_html__( 'Responsive Condition', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'condition' => [
					'gsap_scroll_fixed' => [ 'gsap-fixed', 'gsap-fixed-yes' ]
				]
			]
		);
		$section->add_control(
			'gsap_scroll_fixed_stop_under',
			[
				'label'       => __( 'Stop Under Devices', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => true,
				'options'     => [
					''       => __( 'None', 'univet-addons' ),
					'laptop' => __( 'Laptop', 'univet-addons' ),
					'tablet' => __( 'Tablet', 'univet-addons' ),
					'mobile' => __( 'Mobile', 'univet-addons' ),
				],
				'default'     => 'mobile',
				'condition'   => [
					'gsap_scroll_fixed' => [ 'gsap-fixed', 'gsap-fixed-yes' ]
				]
			]
		);
		$section->end_controls_section();
	}

	public function gsap_before_section_render( $section ) {
		$gsap_scroll_fixed            = $section->get_settings_for_display( 'gsap_scroll_fixed' );
		$gsap_scroll_fixed_stop_under = $section->get_settings_for_display( 'gsap_scroll_fixed_stop_under' );

		if ( ! empty( $gsap_scroll_fixed ) || ! empty( $gsap_scroll_fixed_stop_under ) ) {
			$section->add_render_attribute(
				'_wrapper',
				[
					'class'           => [ $gsap_scroll_fixed ],
					'data-stop-under' => [ $gsap_scroll_fixed_stop_under ]
				]
			);
		}
	}

	public function gsap_body_class( $classes ) {
		$classes[] = 'gsap-enable';

		return $classes;
	}

	public function enqueue_scripts(): void {
		wp_enqueue_script( 'gsap' );
		wp_enqueue_script( 'scroll-trigger' );
		wp_enqueue_script( 'split-text' );
		wp_enqueue_script( 'tween-max' );
		wp_enqueue_script(
			'rs-gsap-init',
			RSADDONS_ASSETS . 'js/gsap-init.min.js',
			[ 'jquery', 'gsap' ],
			RSADDONS_VERSION,
			true
		);
	}
}