<?php

namespace RSAddons\Extensions;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || die();

class AOS_Animation {

	public function __construct() {
		add_action( 'elementor/element/container/section_effects/after_section_end', [ $this, 'register_controls' ], 1 );
		add_action( 'elementor/element/section/section_effects/after_section_end', [ $this, 'register_controls' ], 1 );
		add_action( 'elementor/element/column/section_effects/after_section_end', [ $this, 'register_controls' ], 1 );
		add_action( 'elementor/element/common/section_effects/after_section_end', [ $this, 'register_controls' ], 1 );

		add_action( 'elementor/frontend/before_render', [ $this, 'before_render' ], 1 );
		add_action( 'elementor/frontend/after_enqueue_scripts', [ $this, 'enqueue_scripts' ] );
	}

	public function register_controls( $element ): void {
		$element->start_controls_section(
			'rs_section_aos_animations',
			[
				'label' => __( 'RS AOS Animations', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);

		$element->add_control(
			'rs_aos_animation',
			[
				'label'              => esc_html__( 'Animation', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT2,
				'label_block'        => true,
				'frontend_available' => true,
				'options'            => [
					''                => esc_html__( 'Default', 'univet-addons' ),
					'fade'            => esc_html__( 'Fade', 'univet-addons' ),
					'fade-up'         => esc_html__( 'Fade Up', 'univet-addons' ),
					'fade-down'       => esc_html__( 'Fade Down', 'univet-addons' ),
					'fade-left'       => esc_html__( 'Fade Left', 'univet-addons' ),
					'fade-right'      => esc_html__( 'Fade Right', 'univet-addons' ),
					'fade-up-right'   => esc_html__( 'Fade Up Right', 'univet-addons' ),
					'fade-up-left'    => esc_html__( 'Fade Up Left', 'univet-addons' ),
					'fade-down-right' => esc_html__( 'Fade Down Right', 'univet-addons' ),
					'fade-down-left'  => esc_html__( 'Fade Down Left', 'univet-addons' ),
					'flip-up'         => esc_html__( 'Flip Up', 'univet-addons' ),
					'flip-down'       => esc_html__( 'Flip Down', 'univet-addons' ),
					'flip-left'       => esc_html__( 'Flip Left', 'univet-addons' ),
					'flip-right'      => esc_html__( 'Flip Right', 'univet-addons' ),
					'slide-up'        => esc_html__( 'Slide Up', 'univet-addons' ),
					'slide-down'      => esc_html__( 'Slide Down', 'univet-addons' ),
					'slide-left'      => esc_html__( 'Slide Left', 'univet-addons' ),
					'slide-right'     => esc_html__( 'Slide Right', 'univet-addons' ),
					'zoom-in'         => esc_html__( 'Zoom In', 'univet-addons' ),
					'zoom-in-up'      => esc_html__( 'Zoom In Up', 'univet-addons' ),
					'zoom-in-down'    => esc_html__( 'Zoom In Down', 'univet-addons' ),
					'zoom-in-left'    => esc_html__( 'Zoom In Left', 'univet-addons' ),
					'zoom-in-right'   => esc_html__( 'Zoom In Right', 'univet-addons' ),
					'zoom-out'        => esc_html__( 'Zoom Out', 'univet-addons' ),
					'zoom-out-up'     => esc_html__( 'Zoom Out Up', 'univet-addons' ),
					'zoom-out-down'   => esc_html__( 'Zoom Out Down', 'univet-addons' ),
					'zoom-out-left'   => esc_html__( 'Zoom Out Left', 'univet-addons' ),
					'zoom-out-right'  => esc_html__( 'Zoom Out Right', 'univet-addons' ),
				],
				'default'            => '',
			]
		);
		$element->add_control(
			'rs_aos_duration',
			[
				'label'              => esc_html__( 'Duration', 'univet-addons' ),
				'type'               => Controls_Manager::NUMBER,
				'step'               => 50,
				'placeholder'        => 500,
				'frontend_available' => true,
				'condition'          => [
					'rs_aos_animation!' => '',
				],
			]
		);
		$element->add_control(
			'rs_aos_delay',
			[
				'label'              => esc_html__( 'Delay Each', 'univet-addons' ),
				'type'               => Controls_Manager::NUMBER,
				'step'               => 50,
				'placeholder'        => 0,
				'frontend_available' => true,
				'condition'          => [
					'rs_aos_animation!' => '',
				],
			]
		);
		$element->add_control(
			'rs_aos_repeat',
			[
				'label'              => esc_html__( 'Repeat Each Time', 'univet-addons' ),
				'type'               => Controls_Manager::SWITCHER,
				'label_on'           => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'          => esc_html__( 'No', 'univet-addons' ),
				'default'            => '',
				'return_value'       => 'yes',
				'frontend_available' => true,
				'condition'          => [
					'rs_aos_animation!' => '',
				],
			]
		);

		$element->add_control(
			'rs_aos_notice',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => __(
					'View animation on frontend.<br>To see the animation in the editor, enable <strong>"Repeat"</strong> and scroll again to trigger the preview.',
					'univet-addons'
				),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
				'condition'       => [
					'rs_aos_animation!' => '',
					'rs_aos_repeat!'    => 'yes',
				],
			]
		);

		$element->end_controls_section();
	}

	public function before_render( $element ): void {
		$aos_animation  = $element->get_settings_for_display( 'rs_aos_animation' );
		$aos_duration   = $element->get_settings_for_display( 'rs_aos_duration' );
		$aos_delay      = $element->get_settings_for_display( 'rs_aos_delay' );
		$aos_repeat     = $element->get_settings_for_display( 'rs_aos_repeat' );
		$aos_attributes = [];

		if ( ! empty( $aos_animation ) ) {
			$aos_attributes[ 'data-aos' ] = esc_attr( $aos_animation );
		}
		if ( ! empty( $aos_duration ) ) {
			$aos_attributes[ 'data-aos-duration' ] = esc_attr( $aos_duration );
		}
		if ( ! empty( $aos_delay ) ) {
			$aos_attributes[ 'data-aos-delay' ] = esc_attr( $aos_delay );
		}
		if ( 'yes' == $aos_repeat ) {
			$aos_attributes[ 'data-aos-once' ] = 'false';
		} else {
			$aos_attributes[ 'data-aos-once' ] = 'true';
		}

		if ( ! empty( $aos_attributes ) ) {
			$element->add_render_attribute( '_wrapper', $aos_attributes );
		}
	}

	public function enqueue_scripts(): void {
		wp_enqueue_style( 'aos' );
		wp_enqueue_script( 'aos' );
		wp_enqueue_script(
			'rs-aos-init',
			RSADDONS_ASSETS . 'js/aos-init.min.js',
			[ 'jquery', 'aos' ],
			RSADDONS_VERSION
		);
	}
}
