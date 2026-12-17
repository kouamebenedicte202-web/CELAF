<?php

namespace RSAddons\Traits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;

defined( 'ABSPATH' ) || die();

trait Swiper_Config {

	protected function rs_sl_config_control( $condition = false ) {
		$sec_condition = [];

		if ( $condition ) {
			$sec_condition[ 'layout' ] = 'slider';
		}

		$this->start_controls_section(
			'slider_config',
			[
				'label'     => esc_html__( 'Slider Configuration', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => $sec_condition
			]
		);
		$this->add_responsive_control(
			'sl_column',
			[
				'label'              => esc_html__( 'Column', 'univet-addons' ),
				'type'               => Controls_Manager::NUMBER,
				'min'                => 1,
				'max'                => 10,
				'step'               => 1,
				'frontend_available' => true
			]
		);
		$this->add_responsive_control(
			'sl_column_gap',
			[
				'label'              => esc_html__( 'Item Gap', 'univet-addons' ),
				'type'               => Controls_Manager::NUMBER,
				'min'                => - 0.1,
				'max'                => 200,
				'step'               => 0.1,
				'frontend_available' => true
			]
		);
		$this->add_responsive_control(
			'sl_vertical',
			[
				'label'              => esc_html__( 'Vertical Mode', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'horizontal',
				'options'            => [
					'horizontal' => esc_html__( 'False', 'univet-addons' ),
					'vertical'   => esc_html__( 'True', 'univet-addons' ),
				],
				'frontend_available' => true
			]
		);

		$this->add_control(
			'slides_to_scroll',
			[
				'label'              => esc_html__( 'Slide To Scroll', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => '1',
				'options'            => [
					'1' => esc_html__( '1 Item', 'univet-addons' ),
					'2' => esc_html__( '2 Item', 'univet-addons' ),
					'3' => esc_html__( '3 Item', 'univet-addons' ),
					'4' => esc_html__( '4 Item', 'univet-addons' ),
				],
				'separator'          => 'before',
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_initial_slide',
			[
				'label'              => esc_html__( 'Initial Slide', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => '0',
				'options'            => [
					'0' => esc_html__( '1st Item', 'univet-addons' ),
					'1' => esc_html__( '2nd Item', 'univet-addons' ),
					'2' => esc_html__( '3rd Item', 'univet-addons' ),
					'3' => esc_html__( '4th Item', 'univet-addons' ),
					'4' => esc_html__( '5th Item', 'univet-addons' ),
					'5' => esc_html__( '6th Item', 'univet-addons' ),
					'6' => esc_html__( '7th Item', 'univet-addons' ),
					'7' => esc_html__( '8th Item', 'univet-addons' ),
					'8' => esc_html__( '9th Item', 'univet-addons' ),
					'9' => esc_html__( '10th Item', 'univet-addons' ),
				],
				'separator'          => 'before',
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_speed',
			[
				'label'              => esc_html__( 'Slide Transition', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 500,
				'options'            => [
					'300'  => esc_html__( '300 ms', 'univet-addons' ),
					'500'  => esc_html__( '500 ms', 'univet-addons' ),
					'700'  => esc_html__( '700 ms', 'univet-addons' ),
					'1000' => esc_html__( '1000 ms', 'univet-addons' ),
					'1500' => esc_html__( '1500 ms', 'univet-addons' ),
					'2000' => esc_html__( '2000 ms', 'univet-addons' ),
					'2500' => esc_html__( '2500 ms', 'univet-addons' ),
					'3000' => esc_html__( '3000 ms', 'univet-addons' ),
					'3500' => esc_html__( '3500 ms', 'univet-addons' ),
					'4000' => esc_html__( '4000 ms', 'univet-addons' ),
					'4500' => esc_html__( '4500 ms', 'univet-addons' ),
					'5000' => esc_html__( '5000 ms', 'univet-addons' ),
				],
				'separator'          => 'before',
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_direction',
			[
				'label'              => esc_html__( 'Direction', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => '',
				'options'            => [
					''      => esc_html__( 'Left', 'univet-addons' ),
					'right' => esc_html__( 'Right', 'univet-addons' ),
				],
				'separator'          => 'before',
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_effect',
			[
				'label'              => esc_html__( 'Slide Effect', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => '',
				'options'            => [
					''          => esc_html__( 'Default', 'univet-addons' ),
					'fade'      => esc_html__( 'Fade', 'univet-addons' ),
					'cube'      => esc_html__( 'Cube', 'univet-addons' ),
					'coverflow' => esc_html__( 'Coverflow', 'univet-addons' ),
					'flip'      => esc_html__( 'Flip', 'univet-addons' ),
					'cards'     => esc_html__( 'Cards', 'univet-addons' ),
					'creative'  => esc_html__( 'Creative', 'univet-addons' )
				],
				'separator'          => 'before',
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_cards_rotation_value',
			[
				'label'              => esc_html__( 'Rotation Value', 'univet-addons' ),
				'type'               => Controls_Manager::NUMBER,
				'min'                => 0,
				'max'                => 40,
				'step'               => 0.01,
				'default'            => 2,
				'condition'          => [
					'slider_effect' => 'cards'
				],
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_cards_rotation_spacing_value',
			[
				'label'              => esc_html__( 'Rotation Spacing', 'univet-addons' ),
				'type'               => Controls_Manager::NUMBER,
				'min'                => - 150,
				'max'                => 150,
				'step'               => 1,
				'default'            => 8,
				'condition'          => [
					'slider_effect' => 'cards'
				],
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_coverflow_style',
			[
				'label'              => esc_html__( 'Coverflow Style', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => '',
				'options'            => [
					''    => esc_html__( 'One', 'univet-addons' ),
					'two' => esc_html__( 'Two', 'univet-addons' )
				],
				'condition'          => [
					'slider_effect' => 'coverflow'
				],
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_creative_style',
			[
				'label'              => esc_html__( 'Creative Style', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => '',
				'options'            => [
					''      => esc_html__( 'One', 'univet-addons' ),
					'two'   => esc_html__( 'Two', 'univet-addons' ),
					'three' => esc_html__( 'Three', 'univet-addons' ),
					'four'  => esc_html__( 'Four', 'univet-addons' )
				],
				'condition'          => [
					'slider_effect' => 'creative'
				],
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_effect_warning',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => __( 'The <strong>cube effect</strong> may not function correctly when displaying more than <strong>one item</strong> simultaneously.', 'univet-addons' ),
				'content_classes' => 'rs-panel-notice',
				'condition'       => [
					'col_desktop!'  => '1',
					'slider_effect' => 'cube'
				]
			]
		);
		$this->add_control(
			'slider_dots',
			[
				'label'              => esc_html__( 'Navigation Bullets', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'false',
				'options'            => [
					'true'  => esc_html__( 'Enable', 'univet-addons' ),
					'false' => esc_html__( 'Disable', 'univet-addons' ),
				],
				'separator'          => 'before',
				'frontend_available' => true
			]

		);
		$this->add_control(
			'slider_bullet_type',
			[
				'label'              => esc_html__( 'Bullets Type', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => '',
				'options'            => [
					''            => esc_html__( 'Dots', 'univet-addons' ),
					'progressbar' => esc_html__( 'Progressbar', 'univet-addons' ),
					'fraction'    => esc_html__( 'Fraction Number', 'univet-addons' ),
				],
				'condition'          => [
					'slider_dots' => 'true',
				],
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_decimal_fraction',
			[
				'label'              => esc_html__( 'Decimal Count (01-10)', 'univet-addons' ),
				'type'               => Controls_Manager::SWITCHER,
				'label_on'           => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'          => esc_html__( 'No', 'univet-addons' ),
				'return_value'       => 'yes',
				'default'            => 'no',
				'render_type'        => 'template',
				'condition'          => [
					'slider_dots'        => 'true',
					'slider_bullet_type' => 'fraction'
				],
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_current_fraction',
			[
				'label'              => esc_html__( 'Hide Total Count', 'univet-addons' ),
				'type'               => Controls_Manager::SWITCHER,
				'label_on'           => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'          => esc_html__( 'No', 'univet-addons' ),
				'return_value'       => 'yes',
				'default'            => 'no',
				'render_type'        => 'template',
				'condition'          => [
					'slider_dots'        => 'true',
					'slider_bullet_type' => 'fraction'
				],
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_dynamic_bullets',
			[
				'label'              => esc_html__( 'Dynamic Bullets', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'false',
				'options'            => [
					'true'  => esc_html__( 'Enable', 'univet-addons' ),
					'false' => esc_html__( 'Disable', 'univet-addons' ),
				],
				'condition'          => [
					'slider_dots'         => 'true',
					'slider_bullet_type!' => [ 'progressbar', 'fraction' ]
				],
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_dots_style',
			[
				'label'     => esc_html__( 'Bullets Style', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'default',
				'options'   => [
					'default' => esc_html__( 'Default', 'univet-addons' ),
					'2'       => esc_html__( 'Style 2', 'univet-addons' )
				],
				'condition' => [
					'slider_dots'         => 'true',
					'slider_bullet_type!' => [ 'progressbar', 'fraction' ]
				]
			]
		);

		$this->add_control(
			'slider_nav',
			[
				'label'              => esc_html__( 'Navigation Nav', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'false',
				'options'            => [
					'true'  => esc_html__( 'Enable', 'univet-addons' ),
					'false' => esc_html__( 'Disable', 'univet-addons' ),
				],
				'separator'          => 'before',
				'frontend_available' => true
			]

		);
		$this->add_control(
			'slider_nav_style',
			[
				'label'     => esc_html__( 'Nav Style', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''  => esc_html__( 'Style 1', 'univet-addons' ),
					'2' => esc_html__( 'Style 2', 'univet-addons' )
				],
				'condition' => [
					'slider_nav' => 'true'
				]
			]

		);
		$this->add_control(
			'slider_nav_icon_style',
			[
				'label'     => esc_html__( 'Icon Style', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''  => esc_html__( 'Icon 1', 'univet-addons' ),
					'2' => esc_html__( 'Icon 2', 'univet-addons' ),
					'3' => esc_html__( 'Icon 3', 'univet-addons' ),
					'4' => esc_html__( 'Icon 4', 'univet-addons' ),
					'5' => esc_html__( 'Icon 5', 'univet-addons' ),
				],
				'condition' => [
					'slider_nav' => 'true'
				]
			]

		);
		$this->add_control(
			'slider_scrollbar',
			[
				'label'              => esc_html__( 'Scrollbar', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'false',
				'options'            => [
					'true'  => esc_html__( 'Enable', 'univet-addons' ),
					'false' => esc_html__( 'Disable', 'univet-addons' ),
				],
				'separator'          => 'before',
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_scrollbar_warning',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => __( 'The <strong>Scrollbar</strong> functionality may not operate as expected when the <strong>loop</strong>  feature is enabled.', 'univet-addons' ),
				'content_classes' => 'rs-panel-notice',
				'condition'       => [
					'slider_loop'      => 'true',
					'slider_scrollbar' => 'true'
				]
			]
		);
		$this->add_control(
			'slider_autoplay',
			[
				'label'              => esc_html__( 'Autoplay', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'false',
				'options'            => [
					'true'  => esc_html__( 'Enable', 'univet-addons' ),
					'false' => esc_html__( 'Disable', 'univet-addons' ),
				],
				'separator'          => 'before',
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slide_item_circle_progress',
			[
				'label'              => esc_html__( 'Auto Play Progress', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'false',
				'options'            => [
					'true'  => esc_html__( 'Enable', 'univet-addons' ),
					'false' => esc_html__( 'Disable', 'univet-addons' ),
				],
				'condition'          => [
					'slider_autoplay' => 'true'
				],
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_stop_on_hover',
			[
				'label'              => esc_html__( 'Stop on Hover', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'false',
				'options'            => [
					'true'  => esc_html__( 'Enable', 'univet-addons' ),
					'false' => esc_html__( 'Disable', 'univet-addons' ),
				],
				'condition'          => [
					'slider_autoplay' => 'true'
				],
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_interval',
			[
				'label'              => esc_html__( 'Autoplay Interval', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 3000,
				'options'            => [
					'500'   => esc_html__( '500 ms', 'univet-addons' ),
					'700'   => esc_html__( '700 ms', 'univet-addons' ),
					'1000'  => esc_html__( '1000 ms', 'univet-addons' ),
					'1500'  => esc_html__( '1500 ms', 'univet-addons' ),
					'2000'  => esc_html__( '2000 ms', 'univet-addons' ),
					'2500'  => esc_html__( '2500 ms', 'univet-addons' ),
					'3000'  => esc_html__( '3000 ms', 'univet-addons' ),
					'3500'  => esc_html__( '3500 ms', 'univet-addons' ),
					'4000'  => esc_html__( '4000 ms', 'univet-addons' ),
					'4500'  => esc_html__( '4500 ms', 'univet-addons' ),
					'5000'  => esc_html__( '5000 ms', 'univet-addons' ),
					'5500'  => esc_html__( '5500 ms', 'univet-addons' ),
					'6000'  => esc_html__( '6000 ms', 'univet-addons' ),
					'6500'  => esc_html__( '6500 ms', 'univet-addons' ),
					'7000'  => esc_html__( '7000 ms', 'univet-addons' ),
					'7500'  => esc_html__( '7500 ms', 'univet-addons' ),
					'8000'  => esc_html__( '8000 ms', 'univet-addons' ),
					'8500'  => esc_html__( '8500 ms', 'univet-addons' ),
					'9000'  => esc_html__( '9000 ms', 'univet-addons' ),
					'9500'  => esc_html__( '9500 ms', 'univet-addons' ),
					'10000' => esc_html__( '10000 ms', 'univet-addons' ),
				],
				'condition'          => [
					'slider_autoplay' => 'true'
				],
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_loop',
			[
				'label'              => esc_html__( 'Loop', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'true',
				'options'            => [
					'true'  => esc_html__( 'Enable', 'univet-addons' ),
					'false' => esc_html__( 'Disable', 'univet-addons' ),
				],
				'separator'          => 'before',
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_auto_height',
			[
				'label'              => esc_html__( 'Auto Height', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'false',
				'options'            => [
					'true'  => esc_html__( 'Enable', 'univet-addons' ),
					'false' => esc_html__( 'Disable', 'univet-addons' ),
				],
				'separator'          => 'before',
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_free_mode',
			[
				'label'              => esc_html__( 'Free Mode', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'false',
				'options'            => [
					'true'  => esc_html__( 'Enable', 'univet-addons' ),
					'false' => esc_html__( 'Disable', 'univet-addons' ),
				],
				'separator'          => 'before',
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_grab_cursor',
			[
				'label'              => esc_html__( 'Grab Cursor', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'false',
				'options'            => [
					'true'  => esc_html__( 'Enable', 'univet-addons' ),
					'false' => esc_html__( 'Disable', 'univet-addons' ),
				],
				'separator'          => 'before',
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_mousewheel',
			[
				'label'              => esc_html__( 'Mousewheel', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'false',
				'options'            => [
					'true'  => esc_html__( 'Enable', 'univet-addons' ),
					'false' => esc_html__( 'Disable', 'univet-addons' ),
				],
				'separator'          => 'before',
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_keyboard_control',
			[
				'label'              => esc_html__( 'Keyboard Control', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'false',
				'options'            => [
					'true'  => esc_html__( 'Enable', 'univet-addons' ),
					'false' => esc_html__( 'Disable', 'univet-addons' ),
				],
				'separator'          => 'before',
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_center_mode',
			[
				'label'              => esc_html__( 'Center Mode', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'false',
				'options'            => [
					'true'  => esc_html__( 'Enable', 'univet-addons' ),
					'false' => esc_html__( 'Disable', 'univet-addons' ),
				],
				'separator'          => 'before',
				'frontend_available' => true
			]
		);
		$this->add_control(
			'slider_slider_center_mode_warning',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => __( "If <strong>center mode</strong> doesn't work as expected, enable the <strong>loop</strong> feature and ensure there are <strong>enough items</strong> to center one properly.", 'univet-addons' ),
				'content_classes' => 'rs-panel-notice',
				'condition'       => [
					'slider_center_mode' => 'true'
				]
			]
		);
		$this->add_responsive_control(
			'slider_vertical_height',
			[
				'label'      => esc_html__( 'Vertical Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 2000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 400,
				],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper.swiper-vertical' => 'height: {{SIZE}}{{UNIT}} !important;',
				],
				'condition'  => [
					'sl_vertical' => 'vertical'
				]
			]
		);
		$this->add_control(
			'swiper_item_wrapper_padding',
			[
				'label'      => esc_html__( 'Swiper Wrapper Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper .swiper-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator'  => 'before',
			]
		);
		$this->end_controls_section();
	}

	// Style
	protected function rs_sl_nav_style_control() {
		// Arrow Section
		$this->start_controls_section(
			'section_slider_style_arrow_control',
			[
				'label'     => esc_html__( 'Arrow Control', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'slider_nav' => 'true'
				]
			]
		);
		// positioning start
		$this->add_control(
			'arrow_position_maker',
			[
				'label'     => esc_html__( 'Arrow Position Style', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''       => esc_html__( 'Default', 'univet-addons' ),
					'custom' => esc_html__( 'Custom', 'univet-addons' ),
				],
				'condition' => [
					'slider_nav_style!' => '2'
				]
			]
		);
		$this->add_responsive_control(
			'arrow_prev_x_select',
			[
				'label'     => esc_html__( 'Prev Position X', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''      => esc_html__( 'Default', 'univet-addons' ),
					'left'  => esc_html__( 'Left', 'univet-addons' ),
					'right' => esc_html__( 'Right', 'univet-addons' ),
				],
				'condition' => [
					'arrow_position_maker' => 'custom'
				]
			]
		);
		$this->add_responsive_control(
			'arrow_prev_left_position',
			[
				'label'      => esc_html__( 'Prev Left Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev' => 'left: {{SIZE}}{{UNIT}}; right: unset;',
				],
				'condition'  => [
					'arrow_prev_x_select'  => 'left',
					'arrow_position_maker' => 'custom'
				]
			]
		);
		$this->add_responsive_control(
			'arrow_prev_right_position',
			[
				'label'      => esc_html__( 'Prev Right Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev' => 'right: {{SIZE}}{{UNIT}}; left: unset;',
				],
				'condition'  => [
					'arrow_prev_x_select'  => 'right',
					'arrow_position_maker' => 'custom'
				]
			]
		);

		$this->add_responsive_control(
			'arrow_prev_y_select',
			[
				'label'     => esc_html__( 'Prev Position Y', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''       => esc_html__( 'Default', 'univet-addons' ),
					'top'    => esc_html__( 'Top', 'univet-addons' ),
					'bottom' => esc_html__( 'Bottom', 'univet-addons' ),
				],
				'condition' => [
					'arrow_position_maker' => 'custom'
				]
			]
		);
		$this->add_responsive_control(
			'arrow_prev_top_position',
			[
				'label'      => esc_html__( 'Prev Top Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev' => 'top: {{SIZE}}{{UNIT}}; bottom: unset;',
				],
				'condition'  => [
					'arrow_prev_y_select'  => 'top',
					'arrow_position_maker' => 'custom'
				]
			]
		);
		$this->add_responsive_control(
			'arrow_prev_bottom_position',
			[
				'label'      => esc_html__( 'Prev Bottom Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev' => 'bottom: {{SIZE}}{{UNIT}}; top: unset;',
				],
				'condition'  => [
					'arrow_prev_y_select'  => 'bottom',
					'arrow_position_maker' => 'custom'
				]
			]
		);

		$this->add_responsive_control(
			'arrow_next_x_select',
			[
				'label'     => esc_html__( 'Next Position X', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''      => esc_html__( 'Default', 'univet-addons' ),
					'left'  => esc_html__( 'Left', 'univet-addons' ),
					'right' => esc_html__( 'Right', 'univet-addons' ),
				],
				'condition' => [
					'arrow_position_maker' => 'custom'
				]
			]
		);
		$this->add_responsive_control(
			'arrow_next_left_position',
			[
				'label'      => esc_html__( 'Next Left Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-next' => 'left: {{SIZE}}{{UNIT}}; right: unset;',
				],
				'condition'  => [
					'arrow_next_x_select'  => 'left',
					'arrow_position_maker' => 'custom'
				]
			]
		);
		$this->add_responsive_control(
			'arrow_next_right_position',
			[
				'label'      => esc_html__( 'Next Right Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-next' => 'right: {{SIZE}}{{UNIT}}; left: unset;',
				],
				'condition'  => [
					'arrow_next_x_select'  => 'right',
					'arrow_position_maker' => 'custom'
				]
			]
		);

		$this->add_responsive_control(
			'arrow_next_y_select',
			[
				'label'     => esc_html__( 'Next Position Y', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''       => esc_html__( 'Default', 'univet-addons' ),
					'top'    => esc_html__( 'Top', 'univet-addons' ),
					'bottom' => esc_html__( 'Bottom', 'univet-addons' ),
				],
				'condition' => [
					'arrow_position_maker' => 'custom'
				]
			]
		);
		$this->add_responsive_control(
			'arrow_next_top_position',
			[
				'label'      => esc_html__( 'Next Top Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-next' => 'top: {{SIZE}}{{UNIT}}; bottom: unset;',
				],
				'condition'  => [
					'arrow_next_y_select'  => 'top',
					'arrow_position_maker' => 'custom'
				]
			]
		);
		$this->add_responsive_control(
			'arrow_next_bottom_position',
			[
				'label'      => esc_html__( 'Next Bottom Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-next' => 'bottom: {{SIZE}}{{UNIT}}; top: unset;',
				],
				'condition'  => [
					'arrow_next_y_select'  => 'bottom',
					'arrow_position_maker' => 'custom'
				]
			]
		);

		// Style 3 Wrapper Position
		$this->add_control(
			'arrow_wrapper_control_heading',
			[
				'label'     => esc_html__( 'Arrow Wrapper Options', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'condition' => [
					'slider_nav_style' => '2'
				]
			]
		);
		$this->add_responsive_control(
			'arrow_wrapper_text_align',
			[
				'label'     => esc_html__( 'Alignment', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [
						'title' => esc_html__( 'Left', 'univet-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'univet-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'  => [
						'title' => esc_html__( 'Right', 'univet-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'condition' => [
					'slider_nav_style' => '2'
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider.nav-style-2' => 'text-align: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'arrow_wrapper_column_align',
			[
				'label'     => esc_html__( 'Button Direction', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'row'            => [
						'title' => esc_html__( 'Row', 'univet-addons' ),
						'icon'  => 'eicon-justify-start-h',
					],
					'row-reverse'    => [
						'title' => esc_html__( 'Row Reverse', 'univet-addons' ),
						'icon'  => 'eicon-wrap',
					],
					'column'         => [
						'title' => esc_html__( 'Column', 'univet-addons' ),
						'icon'  => 'eicon-justify-start-v',
					],
					'column-reverse' => [
						'title' => esc_html__( 'Column Reverse', 'univet-addons' ),
						'icon'  => 'eicon-wrap',
					],
				],
				'toggle'    => true,
				'condition' => [
					'slider_nav_style' => '2'
				],
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-btn-wrapper' => 'flex-direction: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'arrow_wrapper_gap_between',
			[
				'label'      => esc_html__( 'Space Between', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-btn-wrapper' => 'gap: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'slider_nav_style' => '2'
				],
			]
		);
		$this->add_control(
			'arrow_wrapper_position_maker',
			[
				'label'     => esc_html__( 'Position', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''         => esc_html__( 'Default', 'univet-addons' ),
					'absolute' => esc_html__( 'Absolute', 'univet-addons' ),
					'relative' => esc_html__( 'Relative', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-btn-wrapper' => 'position: {{VALUE}};',
				],
				'condition' => [
					'slider_nav_style' => '2'
				]
			]
		);
		$this->add_responsive_control(
			'arrow_wrapper_top_position',
			[
				'label'      => esc_html__( 'Top Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 10,
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-btn-wrapper' => 'top: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'arrow_wrapper_position_maker' => [ 'absolute', 'relative' ]
				]
			]
		);
		$this->add_responsive_control(
			'arrow_wrapper_right_position',
			[
				'label'      => esc_html__( 'Right Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 10,
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-btn-wrapper' => 'right: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'arrow_wrapper_position_maker' => [ 'absolute', 'relative' ]
				]
			]
		);
		$this->add_responsive_control(
			'arrow_wrapper_bottom_position',
			[
				'label'      => esc_html__( 'Bottom Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-btn-wrapper' => 'bottom: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'arrow_wrapper_position_maker' => [ 'absolute', 'relative' ]
				]
			]
		);
		$this->add_responsive_control(
			'arrow_wrapper_left_position',
			[
				'label'      => esc_html__( 'Left Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-btn-wrapper' => 'left: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'arrow_wrapper_position_maker' => [ 'absolute', 'relative' ]
				]
			]
		);
		// positioning end
		$this->add_responsive_control(
			'arrow_wrapper_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'condition'  => [
					'slider_nav_style' => '2'
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-btn-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'arrow_wrapper_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'condition'  => [
					'slider_nav_style' => '2'
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-btn-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'arrow_wrapper_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'condition'  => [
					'slider_nav_style' => '2'
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-btn-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'arrow_wrapper_background',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .rsaddon-unique-slider .swiper-btn-wrapper',
				'condition' => [
					'slider_nav_style' => '2'
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'arrow_wrapper_border',
				'selector'  => '{{WRAPPER}} .rsaddon-unique-slider .swiper-btn-wrapper',
				'condition' => [
					'slider_nav_style' => '2'
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'      => 'arrow_wrapper_box_shadow',
				'selector'  => '{{WRAPPER}} .rsaddon-unique-slider .swiper-btn-wrapper',
				'condition' => [
					'slider_nav_style' => '2'
				],
			]
		);

		$this->add_control(
			'arrow_after_hr',
			[
				'type' => \Elementor\Controls_Manager::DIVIDER,
			]
		);

		$this->add_responsive_control(
			'navigation_arrow_width',
			[
				'label'      => esc_html__( 'Arrow Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev,
                        {{WRAPPER}} .rsaddon-unique-slider .swiper-button-next' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'navigation_arrow_height',
			[
				'label'      => esc_html__( 'Arrow Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev,
                        {{WRAPPER}} .rsaddon-unique-slider .swiper-button-next' => 'height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'navigation_arrow_line_height',
			[
				'label'      => esc_html__( 'Arrow Line Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev,
                        {{WRAPPER}} .rsaddon-unique-slider .swiper-button-next' => 'line-height: {{SIZE}}{{UNIT}} !important;',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'nav_icon_typography',
				'label'    => esc_html__( 'Icon Typography', 'univet-addons' ),
				'selector' => '
                        {{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev::after,
                        {{WRAPPER}} .rsaddon-unique-slider .swiper-button-next::after
                    ',
			]
		);

		$this->add_control(
			'arrow_border_radius_',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev,
                        {{WRAPPER}} .rsaddon-unique-slider .swiper-button-next' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'next_arrow_border_radius_',
			[
				'label'      => esc_html__( 'Next Arrow Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-next' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				],
			]
		);
		$this->add_control(
			'arrow_border_padding_',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev,
                        {{WRAPPER}} .rsaddon-unique-slider .swiper-button-next' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		// Arrow Hover Normal Tab Start
		$this->start_controls_tabs( '_tabs_slider_arrow' );
		// Normal Bullet Start
		$this->start_controls_tab(
			'slider_arrow_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_control(
			'navigation_arrow_color',
			[
				'label'     => esc_html__( 'Icon Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev::after,
                                {{WRAPPER}} .rsaddon-unique-slider .swiper-button-next::after' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'navigation_arrow_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '
                                {{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev,
                                {{WRAPPER}} .rsaddon-unique-slider .swiper-button-next
                            ',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'nav_arrow_border',
				'selector' => '
                                {{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev,
                                {{WRAPPER}} .rsaddon-unique-slider .swiper-button-next
                            ',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'arrow_shadow_custom',
				'selector' => '
                                {{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev,
                                {{WRAPPER}} .rsaddon-unique-slider .swiper-button-next
                            ',
			]
		);
		$this->add_responsive_control(
			'arrow_opacity',
			[
				'label'     => esc_html__( 'Opacity', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 1,
						'step' => 0.1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev,
                                {{WRAPPER}} .rsaddon-unique-slider .swiper-button-next' => 'opacity: {{SIZE}}',
				]
			]
		);
		$this->end_controls_tab();

		// Hover Bullet Start
		$this->start_controls_tab(
			'slider_arrow_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_control(
			'navigation_arrow_color_hover',
			[
				'label'     => esc_html__( 'Icon Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev:hover::after,
                                {{WRAPPER}} .rsaddon-unique-slider .swiper-button-next:hover::after' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'navigation_arrow_background_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '
                                {{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev:hover,
                                {{WRAPPER}} .rsaddon-unique-slider .swiper-button-next:hover
                            ',
			]
		);
		$this->add_control(
			'nav_arrow_border_hover',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-button-prev:hover,
                                {{WRAPPER}} .rsaddon-unique-slider .swiper-button-next:hover' => 'border-color: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'arrow_opacity_hover',
			[
				'label'     => esc_html__( 'Opacity', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 1,
						'step' => 0.1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider:hover .swiper-button-prev,
                                {{WRAPPER}} .rsaddon-unique-slider:hover .swiper-button-next' => 'opacity: {{SIZE}}',
				]
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		// Arrow Hover Normal Tab End
		$this->end_controls_section();

		// Bullet Style
		$this->start_controls_section(
			'section_slider_style_dots_control',
			[
				'label'     => esc_html__( 'Bullets Control', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'slider_dots'         => 'true',
					'slider_bullet_type!' => [ 'progressbar', 'fraction' ]
				]
			]
		);
		$this->add_responsive_control(
			'dots_alignments',
			[
				'label'     => esc_html__( 'Alignment', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'    => [
						'title' => esc_html__( 'Left', 'univet-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center'  => [
						'title' => esc_html__( 'Center', 'univet-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'   => [
						'title' => esc_html__( 'Right', 'univet-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Justify', 'univet-addons' ),
						'icon'  => 'eicon-text-align-justify',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'text-align: {{VALUE}}'
				],
			]
		);
		$this->add_control(
			'bullet_wrapper_box_style',
			[
				'label'   => esc_html__( 'Dots Wrapper Box', 'univet-addons' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'bullet_wrapper_box_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination',
			]
		);
		$this->add_responsive_control(
			'bullet_wrapper_box_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'bullet_wrapper_box_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'bullet_wrapper_box_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'bullet_wrapper_width',
			[
				'label'      => esc_html__( 'Wrapper Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'_hr',
			[
				'type'  => Controls_Manager::DIVIDER,
				'style' => 'thick',
			]
		);
		$this->add_control(
			'bullet_item_options',
			[
				'label'   => esc_html__( 'Bullet Item Style', 'univet-addons' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);
		$this->start_controls_tabs( '_tabs_slider_dots' );
		// Normal Bullet Start
		$this->start_controls_tab(
			'slider_dots_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_control(
			'navigation_dot_inner_color',
			[
				'label'     => esc_html__( 'Inner Dot Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => [
					'slider_dots_style' => '2',
				],
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet:after' => 'background: {{VALUE}}',
				],
			]
		);
		$this->add_responsive_control(
			'bullet_inner_dot_height_custom',
			[
				'label'      => esc_html__( 'Inner Dot Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet:after' => 'height: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'slider_dots_style' => '2',
				],
			]
		);
		$this->add_responsive_control(
			'bullet_inner_dot_normal_width_custom',
			[
				'label'      => esc_html__( 'Inner Dot Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet:after' => 'width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'slider_dots_style' => '2',
				],
			]
		);
		$this->add_responsive_control(
			'bullet_inner_dot_border_radius',
			[
				'label'      => esc_html__( 'Inner Dot Radius', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet:after' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'slider_dots_style' => '2',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'navigation_dot_icon_background',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet',
			]
		);
		$this->add_responsive_control(
			'bullet_height_custom',
			[
				'label'      => esc_html__( 'Bullet Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'bullet_normal_width_custom',
			[
				'label'      => esc_html__( 'Bullet Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'bullet_border_radius_custom',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'bullet_border_custom',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'bullet_shadow_custom',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet'
			]
		);
		$this->end_controls_tab();
		// Normal Bullet End

		// Active Bullet Start
		$this->start_controls_tab(
			'slider_dots_active_tab',
			[
				'label' => esc_html__( 'Active', 'univet-addons' ),
			]
		);
		$this->add_control(
			'navigation_dot_inner_color_active',
			[
				'label'     => esc_html__( 'Inner Dot Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => [
					'slider_dots_style' => '2',
				],
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet:hover:after,
                                {{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active:after' => 'background: {{VALUE}}',
				],
			]
		);
		$this->add_responsive_control(
			'bullet_inner_dot_height_custom_active',
			[
				'label'      => esc_html__( 'Inner Dot Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet:hover:after,
                                {{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet:after' => 'height: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'slider_dots_style' => '2',
				],
			]
		);
		$this->add_responsive_control(
			'bullet_inner_dot_active_width_custom',
			[
				'label'      => esc_html__( 'Inner Dot Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet:hover:after,
                                {{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet:after' => 'width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'slider_dots_style' => '2',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'navigation_dot_icon_background_active',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet:hover, {{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active',
			]
		);
		$this->add_responsive_control(
			'bullet_active_width_custom',
			[
				'label'      => esc_html__( 'Bullet Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'bullet_active_height_custom',
			[
				'label'      => esc_html__( 'Bullet Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'bullet_active_scale_custom',
			[
				'label'     => esc_html__( 'Bullet Scale', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 1000,
						'step' => 0.1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'transform: scale({{SIZE}})',
				],
			]
		);
		$this->add_control(
			'navigation_dot_active_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet:hover'                           => 'border-color: {{VALUE}};',
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'border-color: {{VALUE}};',

				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		// Active Bullet End
		$this->add_responsive_control(
			'bullet_spacing_custom_position',
			[
				'label'      => esc_html__( 'Top Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 1000,
						'max' => 1000,
					],
				],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'top: {{SIZE}}{{UNIT}} !important; bottom: unset !important;',
				],
			]
		);
		$this->add_responsive_control(
			'bullet_spacing_custom_position_bottom',
			[
				'label'      => esc_html__( 'Bottom Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 1000,
						'max' => 1000,
					],
				],
				'default'    => [
					'size' => 0,
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'bottom: {{SIZE}}{{UNIT}} !important; top: unset !important;',
				],
			]
		);
		$this->end_controls_section();

		// Progress Pagination
		$this->start_controls_section(
			'section_slider_style_dots_progress',
			[
				'label'     => esc_html__( 'Bullet Progress Control', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'slider_dots'        => 'true',
					'slider_bullet_type' => 'progressbar'
				]
			]
		);
		$this->add_control(
			'dots_progress_control_heading',
			[
				'label'   => esc_html__( 'Progress Options', 'univet-addons' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);
		$this->add_responsive_control(
			'dots_progress_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'width: {{SIZE}}{{UNIT}} !important;',
				],
			]
		);
		$this->add_responsive_control(
			'dots_progress_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'height: {{SIZE}}{{UNIT}} !important;',
				],
			]
		);
		$this->add_control(
			'dots_progress_track_color',
			[
				'label'     => esc_html__( 'Track Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'background-color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'dots_progress_color',
			[
				'label'     => esc_html__( 'Progress Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-progressbar-fill' => 'background-color: {{VALUE}}',
				],
			]
		);
		$this->add_responsive_control(
			'dots_progress_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'dots_progress_border',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'dots_progress_box_shadow',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination',
			]
		);

		// Position Control
		$this->add_control(
			'dots_progress_control_position_heading',
			[
				'label'     => esc_html__( 'Position Options', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'dots_progress_position_top',
			[
				'label'      => esc_html__( 'Position Top', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'top: {{SIZE}}{{UNIT}} !important; bottom: unset !important;',
				],
			]
		);
		$this->add_responsive_control(
			'dots_progress_position_right',
			[
				'label'      => esc_html__( 'Position Right', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'right: {{SIZE}}{{UNIT}} !important; left: unset !important;',
				],
			]
		);
		$this->add_responsive_control(
			'dots_progress_position_bottom',
			[
				'label'      => esc_html__( 'Position Bottom', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'bottom: {{SIZE}}{{UNIT}} !important; top: unset !important;',
				],
			]
		);
		$this->add_responsive_control(
			'dots_progress_position_left',
			[
				'label'      => esc_html__( 'Position Left', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'left: {{SIZE}}{{UNIT}} !important; right: unset !important;',
				],
			]
		);
		$this->end_controls_section();

		// Fraction Pagination
		$this->start_controls_section(
			'section_slider_style_dots_fraction',
			[
				'label'     => esc_html__( 'Bullet Fraction Control', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'slider_dots'        => 'true',
					'slider_bullet_type' => 'fraction'
				]
			]
		);
		$this->add_responsive_control(
			'dots_fraction_wrapper_alignments',
			[
				'label'     => esc_html__( 'Alignment', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'    => [
						'title' => esc_html__( 'Left', 'univet-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center'  => [
						'title' => esc_html__( 'Center', 'univet-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'right'   => [
						'title' => esc_html__( 'Right', 'univet-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Justify', 'univet-addons' ),
						'icon'  => 'eicon-text-align-justify',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'text-align: {{VALUE}}'
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'dots_fraction_typography',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination',
			]
		);
		$this->add_control(
			'dots_fraction_text_color',
			[
				'label'     => esc_html__( 'Text Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'dots_fraction_text_color_current',
			[
				'label'     => esc_html__( 'Text Color (Current)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination .swiper-pagination-current' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'dots_fraction_wrapper_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'dots_fraction_wrapper_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'dots_fraction_wrapper_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'dots_fraction_wrapper_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'dots_fraction_wrapper_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'dots_fraction_wrapper_border',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'dots_fraction_wrapper_box_shadow',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination',
			]
		);

		// Position Control
		$this->add_control(
			'dots_fraction_control_position_heading',
			[
				'label'     => esc_html__( 'Position Options', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'dots_fraction_position_top',
			[
				'label'      => esc_html__( 'Top Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 1000,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'top: {{SIZE}}{{UNIT}} !important; bottom: unset !important;',
				],
			]
		);
		$this->add_responsive_control(
			'dots_fraction_position_right',
			[
				'label'      => esc_html__( 'Right Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 1000,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'right: {{SIZE}}{{UNIT}} !important; left: unset !important;',
				],
			]
		);
		$this->add_responsive_control(
			'dots_fraction_position_bottom',
			[
				'label'      => esc_html__( 'Bottom Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 1000,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'bottom: {{SIZE}}{{UNIT}} !important; top: unset !important;',
				],
			]
		);
		$this->add_responsive_control(
			'dots_fraction_position_left',
			[
				'label'      => esc_html__( 'Left Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 1000,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-pagination' => 'left: {{SIZE}}{{UNIT}} !important; right: unset !important;',
				],
			]
		);
		$this->end_controls_section();

		// Autoplay Progress
		$this->start_controls_section(
			'section_slider_autoplay_progress',
			[
				'label'     => esc_html__( 'Autoplay Progress Control', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'slider_autoplay'            => 'true',
					'slide_item_circle_progress' => 'true'
				]
			]
		);
		$this->add_control(
			'autoplay_progress_circle_heading',
			[
				'label'   => esc_html__( 'Circle Options', 'univet-addons' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);
		$this->add_responsive_control(
			'autoplay_progress_size',
			[
				'label'      => esc_html__( 'Size', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .autoplay-progress' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'autoplay_progress_stroke_width',
			[
				'label'      => esc_html__( 'Stroke Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .autoplay-progress svg' => 'stroke-width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'autoplay_progress_stroke_color',
			[
				'label'     => esc_html__( 'Stroke Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .autoplay-progress svg' => 'stroke: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'autoplay_progress_stroke_color_solid',
			[
				'label'     => esc_html__( 'Stroke Color (Solid)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .autoplay-progress svg circle.normal' => 'stroke: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'autoplay_progress_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .autoplay-progress svg' => 'fill: {{VALUE}}',
				],
			]
		);

		// Number Control
		$this->add_control(
			'autoplay_progress_number_heading',
			[
				'label'     => esc_html__( 'Number Options', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'autoplay_progress_number_typography',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .autoplay-progress',
			]
		);
		$this->add_control(
			'autoplay_progress_number_color',
			[
				'label'     => esc_html__( 'Text Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .autoplay-progress' => 'color: {{VALUE}}',
				],
			]
		);

		// Position Control
		$this->add_control(
			'autoplay_progress_position_heading',
			[
				'label'     => esc_html__( 'Position Options', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'autoplay_progress_position_top',
			[
				'label'      => esc_html__( 'Top Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 1000,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .autoplay-progress' => 'top: {{SIZE}}{{UNIT}} !important; bottom: unset !important;',
				],
			]
		);
		$this->add_responsive_control(
			'autoplay_progress_position_right',
			[
				'label'      => esc_html__( 'Right Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 1000,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .autoplay-progress' => 'right: {{SIZE}}{{UNIT}} !important; left: unset !important;',
				],
			]
		);
		$this->add_responsive_control(
			'autoplay_progress_position_bottom',
			[
				'label'      => esc_html__( 'Bottom Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 1000,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .autoplay-progress' => 'bottom: {{SIZE}}{{UNIT}} !important; top: unset !important;',
				],
			]
		);
		$this->add_responsive_control(
			'autoplay_progress_position_left',
			[
				'label'      => esc_html__( 'Left Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 1000,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .autoplay-progress' => 'left: {{SIZE}}{{UNIT}} !important; right: unset !important;',
				],
			]
		);
		$this->end_controls_section();

		// Scrollbar
		$this->start_controls_section(
			'section_slider_scrollbar',
			[
				'label'     => esc_html__( 'Scrollbar Control', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'slider_scrollbar' => 'true'
				]
			]
		);
		$this->add_responsive_control(
			'scrollbar_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-scrollbar' => 'width: {{SIZE}}{{UNIT}} !important;',
				],
			]
		);
		$this->add_responsive_control(
			'scrollbar_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-scrollbar' => 'height: {{SIZE}}{{UNIT}} !important;',
				],
			]
		);
		$this->add_control(
			'scrollbar_track_color',
			[
				'label'     => esc_html__( 'Track Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-scrollbar' => 'background-color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'scrollbar_color',
			[
				'label'     => esc_html__( 'Scrollbar Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-scrollbar .swiper-scrollbar-drag' => 'background-color: {{VALUE}}',
				],
			]
		);
		$this->add_responsive_control(
			'scrollbar_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-scrollbar' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'scrollbar_border',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .swiper-scrollbar',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'scrollbar_box_shadow',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .swiper-scrollbar',
			]
		);
		// Position Control
		$this->add_control(
			'scrollbar_position_heading',
			[
				'label'     => esc_html__( 'Position Options', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'scrollbar_position_top',
			[
				'label'      => esc_html__( 'Top Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 1000,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-scrollbar' => 'top: {{SIZE}}{{UNIT}} !important; bottom: unset !important;',
				],
			]
		);
		$this->add_responsive_control(
			'scrollbar_position_right',
			[
				'label'      => esc_html__( 'Right Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 1000,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-scrollbar' => 'right: {{SIZE}}{{UNIT}} !important; left: unset !important;',
				],
			]
		);
		$this->add_responsive_control(
			'scrollbar_position_bottom',
			[
				'label'      => esc_html__( 'Bottom Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 1000,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-scrollbar' => 'bottom: {{SIZE}}{{UNIT}} !important; top: unset !important;',
				],
			]
		);
		$this->add_responsive_control(
			'scrollbar_position_left',
			[
				'label'      => esc_html__( 'Left Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 1000,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .swiper-scrollbar' => 'left: {{SIZE}}{{UNIT}} !important; right: unset !important;',
				],
			]
		);
		$this->end_controls_section();
	}

	// Control Markup
	protected function rs_render_sl_nav_content() {
		$settings = $this->get_settings_for_display();
		if ( 'true' === $settings[ 'slider_nav' ] ) {
			if ( '2' === $settings[ 'slider_nav_style' ] ) { ?>
                <div class="swiper-btn-wrapper">
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>
			<?php } else { ?>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
			<?php }
		}
		if ( 'true' === $settings[ 'slider_dots' ] ) { ?>
            <div class="swiper-pagination"></div>
		<?php }
		if ( 'true' === $settings[ 'slider_scrollbar' ] ) { ?>
            <div class="swiper-scrollbar"></div>
		<?php }
		if ( 'true' === $settings[ 'slide_item_circle_progress' ] ) { ?>
            <div class="autoplay-progress">
                <svg viewBox="0 0 48 48">
                    <circle class="normal" cx="24" cy="24" r="20"></circle>
                    <circle cx="24" cy="24" r="20"></circle>
                </svg>
                <span></span>
            </div>
		<?php }
	}

	// Thumbnail configuration
	protected function rs_thumb_sl_config_control( $condition = false, $args = [] ) {
		$sec_condition = [];
		$args = wp_parse_args( $args, [
			'sl_thumb_vertical' => 'horizontal'
		] );

		if ( $condition ) {
			$sec_condition[ 'layout' ]       = 'slider';
			$sec_condition[ 'slider_thumb' ] = 'yes';
		}

		$this->start_controls_section(
			'thumb_slider_setting',
			[
				'label'     => esc_html__( 'Thumb Slider Settings', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => $sec_condition
			]
		);
		$this->add_responsive_control(
			'sl_thumb_column',
			[
				'label'              => esc_html__( 'Column', 'univet-addons' ),
				'type'               => Controls_Manager::NUMBER,
				'min'                => 1,
				'max'                => 10,
				'step'               => 1,
				'frontend_available' => true
			]
		);
		$this->add_responsive_control(
			'sl_thumb_column_gap',
			[
				'label'              => esc_html__( 'Item Gap', 'univet-addons' ),
				'type'               => Controls_Manager::NUMBER,
				'min'                => - 0.1,
				'max'                => 200,
				'step'               => 0.1,
				'frontend_available' => true
			]
		);
		$this->add_responsive_control(
			'sl_thumb_vertical',
			[
				'label'              => esc_html__( 'Vertical Mode', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => $args['sl_thumb_vertical'],
				'options'            => [
					'horizontal' => esc_html__( 'False', 'univet-addons' ),
					'vertical'   => esc_html__( 'True', 'univet-addons' ),
				],
				'frontend_available' => true
			]
		);
		$this->add_responsive_control(
			'sl_thumb_vertical_height',
			[
				'label'      => esc_html__( 'Wrapper Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000
					],
					'%'  => [
						'min' => 0,
						'max' => 100
					],
				],
				'default'    => [
					'size' => 400,
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl' => 'height: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'sl_thumb_vertical' => 'vertical'
				]
			]
		);
		$this->add_responsive_control(
			'sl_thumb_free_mode',
			[
				'label'              => esc_html__( 'Free Mode', 'univet-addons' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'false',
				'options'            => [
					'false' => esc_html__( 'False', 'univet-addons' ),
					'true'  => esc_html__( 'True', 'univet-addons' ),
				],
				'frontend_available' => true
			]
		);
		$this->end_controls_section();
	}
}