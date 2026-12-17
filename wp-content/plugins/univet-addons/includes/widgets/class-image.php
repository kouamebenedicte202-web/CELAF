<?php

namespace RSAddons\Widgets;

use Elementor\Control_Media;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Repeater;
use Elementor\Utils;
use RSAddons\Abstracts\Widget_Base;

defined( 'ABSPATH' ) || die();

class Image extends Widget_Base {

	public function get_title(): string {
		return esc_html__( 'RS Image', 'univet-addons' );
	}

	public function widget_keywords(): array {
		return [ 'image', 'img' ];
	}

	public function widget_styles(): array {
		return [ 'rs-image' ];
	}

	public function widget_scripts(): array {
		return [ 'rs-parallax' ];
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_img_settings',
			[
				'label' => esc_html__( 'Image Settings', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'first_image',
			[
				'label'     => esc_html__( 'Choose Image', 'univet-addons' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'align',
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
				'default'   => 'left',
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-image' => 'text-align: {{VALUE}}'
				],
				'separator' => 'before',
			]
		);

		$this->add_control(
			'three_d_anim',
			[
				'label'        => esc_html__( '3D Animation', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
			]
		);
		$this->add_control(
			'three_d_offset',
			[
				'label'     => esc_html__( 'Offset', 'univet-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => - 200,
				'max'       => 200,
				'condition' => [
					'three_d_anim' => 'yes'
				]
			]
		);
		$this->add_control(
			'three_d_anim_layers',
			[
				'label'        => esc_html__( 'Add Layers', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'condition'    => [
					'three_d_anim' => 'yes'
				]
			]
		);

		$this->add_control(
			'popup_animation',
			[
				'label'        => esc_html__( 'Popup Effect', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
				'condition'    => [
					'three_d_anim!' => 'yes'
				]
			]
		);
		$this->add_control(
			'popup_animation_bg_heading',
			[
				'label'     => esc_html__( 'Popup Effect Background', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => [
					'popup_animation' => 'yes',
					'three_d_anim!'   => 'yes'
				],
				'selectors' => [
					'{{WRAPPER}} .rs-image .pop-wrap .pop' => 'background: {{VALUE}};',
				]
			]
		);

		$this->add_control(
			'image_animation',
			[
				'label'        => esc_html__( 'CSS Animation', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
				'condition'    => [
					'three_d_anim!' => 'yes'
				]
			]
		);

		$this->add_control(
			'images_translate',
			[
				'label'     => esc_html__( 'Animation Name', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'veritcal',
				'options'   => [
					'veritcal'       => esc_html__( 'Veritcal', 'univet-addons' ),
					'veritcal2'      => esc_html__( 'Veritcal 2', 'univet-addons' ),
					'horizontal'     => esc_html__( 'Horizontal', 'univet-addons' ),
					'horizontal2'    => esc_html__( 'Horizontal 2', 'univet-addons' ),
					'rotated_style'  => esc_html__( 'Rotated', 'univet-addons' ),
					'spin_style'     => esc_html__( 'Spin', 'univet-addons' ),
					'scale_style'    => esc_html__( 'Scale', 'univet-addons' ),
					'scale_style2'   => esc_html__( 'Scale2', 'univet-addons' ),
					'move_leftright' => esc_html__( 'Move Left & Right', 'univet-addons' ),
				],
				'condition' => [
					'image_animation' => 'yes',
					'three_d_anim!'   => 'yes'
				]
			]
		);

		$this->add_control(
			'animation_start_from',
			[
				'label'     => esc_html__( 'Start From Reverse', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'disable',
				'options'   => [
					'enable'  => esc_html__( 'Enable', 'univet-addons' ),
					'disable' => esc_html__( 'Disable', 'univet-addons' ),
				],
				'condition' => [
					'image_animation'  => 'yes',
					'images_translate' => [ 'spin_style', 'veritcal2' ],
					'three_d_anim!'    => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'rs_image_duration',
			[

				'label'     => esc_html__( 'Animation Duration', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'selectors' => [
					'{{WRAPPER}} .rs-image .rs-multi-image' => 'animation-duration: {{SIZE}}s;',
				],
				'condition' => [
					'image_animation' => 'yes',
					'three_d_anim!'   => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'rs_image_delay',
			[

				'label'     => esc_html__( 'Animation Delay', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'selectors' => [
					'{{WRAPPER}} .rs-image .rs-multi-image' => 'animation-delay: {{SIZE}}s;',
				],
				'condition' => [
					'image_animation' => 'yes',
					'three_d_anim!'   => 'yes'
				]
			]
		);

		$this->add_control(
			'image_parallax',
			[
				'label'        => esc_html__( 'Parallax', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
				'condition'    => [
					'three_d_anim!' => 'yes'
				]
			]
		);

		$this->add_control(
			'parallax_depth',
			[
				'label'       => esc_html__( 'Movement Depth', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( '0.7', 'univet-addons' ),
				'label_block' => false,
				'placeholder' => esc_html__( '0.7', 'univet-addons' ),
				'condition'   => [
					'image_parallax' => 'yes',
					'three_d_anim!'  => 'yes'
				]
			]
		);
		$this->add_control(
			'ruler_image',
			[
				'label'        => esc_html__( 'Ruler Image', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
				'condition'    => [
					'three_d_anim!' => 'yes'
				]
			]
		);
		$this->add_control(
			'ruler_position',
			[
				'label'     => esc_html__( 'Ruler Position', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'left',
				'options'   => [
					'left'  => esc_html__( 'Left', 'univet-addons' ),
					'right' => esc_html__( 'Right', 'univet-addons' ),
				],
				'condition' => [
					'ruler_image'   => 'yes',
					'three_d_anim!' => 'yes'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'select_ruler_image',
				'label'     => esc_html__( 'Background', 'univet-addons' ),
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .rs-image .ruler-image-anim',
				'condition' => [
					'ruler_image'   => 'yes',
					'three_d_anim!' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'ruler_anim_speed',
			[
				'label'     => esc_html__( 'Speed', 'univet-addons' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'step' => 0.1,
					],
				],
				'default'   => [
					'size' => 60,
				],
				'selectors' => [
					'{{WRAPPER}} .rs-image .ruler-image-anim' => 'animation-duration: {{SIZE}}s;',
				],
				'condition' => [
					'ruler_image'   => 'yes',
					'three_d_anim!' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'ruler_image_opacity',
			[
				'label'     => esc_html__( 'Ruler Opacity', 'univet-addons' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'max'  => 1,
						'min'  => 0,
						'step' => 0.1,
					],
				],
				'default'   => [
					'size' => 1,
				],
				'selectors' => [
					'{{WRAPPER}} .rs-image .ruler-image-anim' => 'opacity: {{SIZE}};',
				],
				'condition' => [
					'ruler_image'   => 'yes',
					'three_d_anim!' => 'yes'
				]
			]
		);
		$this->add_control(
			'gsap_image_animation',
			[
				'label'        => esc_html__( 'GSAP Animation', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
				'condition'    => [
					'three_d_anim!' => 'yes'
				]
			]
		);
		$this->add_control(
			'gsap_animation_name',
			[
				'label'     => esc_html__( 'Name Of Animation', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'scroll_reveal',
				'options'   => [
					'scroll_reveal' => esc_html__( 'Scroll Reveal', 'univet-addons' ),
				],
				'condition' => [
					'gsap_image_animation' => 'yes',
					'three_d_anim!'        => 'yes'
				]
			]
		);
		$this->add_control(
			'gsap_scroll_reveal_dir',
			[
				'label'     => esc_html__( 'Reveal Direction', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'reveal_left',
				'options'   => [
					'reveal_left'  => esc_html__( 'Left to Right', 'univet-addons' ),
					'reveal_right' => esc_html__( 'Right to Left', 'univet-addons' ),
				],
				'condition' => [
					'gsap_image_animation' => 'yes',
					'gsap_animation_name'  => 'scroll_reveal',
					'three_d_anim!'        => 'yes'
				]
			]
		);
		$this->end_controls_section();

		// 3D Layer Images Start
		$this->start_controls_section(
			'_section_three_d_layers',
			[
				'label'     => esc_html__( '3D Layer Images', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => [
					'three_d_anim'        => 'yes',
					'three_d_anim_layers' => 'yes'
				]
			]
		);
		$repeater = new Repeater();
		$repeater->add_control(
			'layer_img',
			[
				'label'   => esc_html__( 'Image', 'univet-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);
		$repeater->add_responsive_control(
			'layer_img_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 500,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-image.atropos .atropos-inner .layer-img{{CURRENT_ITEM}}' => 'width: {{SIZE}}{{UNIT}}; height: auto;',
				]
			]
		);
		$repeater->add_responsive_control(
			'layer_img_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 500,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-image.atropos .atropos-inner .layer-img{{CURRENT_ITEM}}' => 'height: {{SIZE}}{{UNIT}};',
				]
			]
		);
		$repeater->add_responsive_control(
			'layer_img_opacity',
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
					'{{WRAPPER}} .rs-image.atropos .atropos-inner .layer-img{{CURRENT_ITEM}}' => 'opacity: {{SIZE}}',
				]
			]
		);
		$repeater->add_control(
			'layer_img_three_d_offset',
			[
				'label' => esc_html__( 'Offset', 'univet-addons' ),
				'type'  => Controls_Manager::NUMBER,
				'min'   => - 200,
				'max'   => 200,
			]
		);
		// Position Maker
		$repeater->add_control(
			'layer_img_maker_options',
			[
				'label'     => esc_html__( 'Position Maker', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$repeater->add_control(
			'layer_img_position_popover_toggle',
			[
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label'        => esc_html__( 'Position', 'univet-addons' ),
				'label_off'    => esc_html__( 'Default', 'univet-addons' ),
				'return_value' => 'yes',
			]
		);

		$repeater->start_popover();
		$repeater->add_responsive_control(
			'layer_img_position',
			[
				'label'     => esc_html__( 'Position', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''         => esc_html__( 'Default', 'univet-addons' ),
					'unset'    => esc_html__( 'Unset', 'univet-addons' ),
					'relative' => esc_html__( 'Relative', 'univet-addons' ),
					'absolute' => esc_html__( 'Absolute', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .rs-image.atropos .atropos-inner .layer-img{{CURRENT_ITEM}}' => 'position: {{VALUE}};',
				],
			]
		);
		$repeater->add_responsive_control(
			'layer_img_p_top',
			[
				'label'      => esc_html__( 'Top', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 100,
						'max' => 100,
					],
				],
				'condition'  => [
					'layer_img_position' => [ 'relative', 'absolute' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-image.atropos .atropos-inner .layer-img{{CURRENT_ITEM}}' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$repeater->add_responsive_control(
			'layer_img_p_right',
			[
				'label'      => esc_html__( 'Right', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 100,
						'max' => 100,
					],
				],
				'condition'  => [
					'layer_img_position' => [ 'relative', 'absolute' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-image.atropos .atropos-inner .layer-img{{CURRENT_ITEM}}' => 'right: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$repeater->add_responsive_control(
			'layer_img_p_bottom',
			[
				'label'      => esc_html__( 'Bottom', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 100,
						'max' => 100,
					],
				],
				'condition'  => [
					'layer_img_position' => [ 'relative', 'absolute' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-image.atropos .atropos-inner .layer-img{{CURRENT_ITEM}}' => 'bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$repeater->add_responsive_control(
			'layer_img_p_left',
			[
				'label'      => esc_html__( 'Left', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1000,
						'max' => 1000,
					],
					'%'  => [
						'min' => - 100,
						'max' => 100,
					],
				],
				'condition'  => [
					'layer_img_position' => [ 'relative', 'absolute' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-image.atropos .atropos-inner .layer-img{{CURRENT_ITEM}}' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$repeater->end_popover();

		$this->add_control(
			'three_d_img_layers',
			[
				'type'       => Controls_Manager::REPEATER,
				'fields'     => $repeater->get_controls(),
				'show_label' => false,
				'default'    => [
					[
						'layer_img' => [
							'url' => Utils::get_placeholder_image_src(),
						],
					],
				],
			]
		);
		$this->end_controls_section();
		// 3d Layer Images End

		$this->start_controls_section(
			'_section_title_style',
			[
				'label' => esc_html__( 'Global Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'wrapper_options',
			[
				'label'   => esc_html__( 'Wrapper Control', 'univet-addons' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);
		$this->add_responsive_control(
			'wrapper_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-image' => 'Padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
		$this->add_control(
			'img_options',
			[
				'label'     => esc_html__( 'Image Control', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'image_width',
			[
				'label'      => esc_html__( 'Image Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 500,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-image img' => 'width: {{SIZE}}{{UNIT}}; height: auto;',
				]
			]
		);
		$this->add_responsive_control(
			'image_max_width',
			[
				'label'      => esc_html__( 'Image Max Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 500,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-image img' => 'max-width: {{SIZE}}{{UNIT}}; height: auto;',
				]
			]
		);
		$this->add_responsive_control(
			'image_min_width',
			[
				'label'      => esc_html__( 'Image Min Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 500,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-image img' => 'min-width: {{SIZE}}{{UNIT}}; height: auto;',
				]
			]
		);
		$this->add_responsive_control(
			'image_height',
			[
				'label'      => esc_html__( 'Image Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 500,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-image img' => 'height: {{SIZE}}{{UNIT}};',
				]
			]
		);
		$this->add_responsive_control(
			'img_object_fit',
			[
				'label'     => esc_html__( 'Image Fit', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''           => esc_html__( 'Default', 'univet-addons' ),
					'none'       => esc_html__( 'None', 'univet-addons' ),
					'contain'    => esc_html__( 'Contain', 'univet-addons' ),
					'cover'      => esc_html__( 'Cover', 'univet-addons' ),
					'scale-down' => esc_html__( 'Scale Down', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .rs-image img' => 'object-fit: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'img_object_position',
			[
				'label'     => esc_html__( 'Image Position', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'center center',
				'options'   => [
					''              => esc_html__( 'Default', 'univet-addons' ),
					'center center' => esc_html__( 'Center Center', 'univet-addons' ),
					'center left'   => esc_html__( 'Center Left', 'univet-addons' ),
					'center right'  => esc_html__( 'Center Right', 'univet-addons' ),
					'top center'    => esc_html__( 'Top Center', 'univet-addons' ),
					'top left'      => esc_html__( 'Top Left', 'univet-addons' ),
					'top right'     => esc_html__( 'Top Right', 'univet-addons' ),
					'bottom center' => esc_html__( 'Bottom Center', 'univet-addons' ),
					'bottom left'   => esc_html__( 'Bottom Left', 'univet-addons' ),
					'bottom right'  => esc_html__( 'Bottom Right', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .rs-image img' => 'object-position: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-image img,
                        {{WRAPPER}} .rs-image.scroll_reveal.reveal-active' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'box_shadow',
				'label'    => esc_html__( 'Box Shadow', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .rs-image img',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'image_border',
				'selector' => '{{WRAPPER}} .rs-image img',
			]
		);

		$this->add_control(
			'image_css_filters_normal',
			[
				'label'     => esc_html__( 'Filter', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'image_css_filters',
				'selector' => '{{WRAPPER}} .rs-image img',
			]
		);
		$this->add_control(
			'opacity',
			[
				'label'     => esc_html__( 'Opacity', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'selectors' => [
					'{{WRAPPER}} .rs-image img' => 'opacity: {{SIZE}};',
				]
			]
		);
		$this->add_control(
			'image_css_filters_hover',
			[
				'label'     => esc_html__( 'Filter Hover', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before'
			]
		);
		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'image_css_filters_hover',
				'selector' => '{{WRAPPER}} .rs-image img:hover',
			]
		);
		$this->add_control(
			'opacity_hover',
			[
				'label'     => esc_html__( 'Opacity Hover', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'selectors' => [
					'{{WRAPPER}} .rs-image img:hover' => 'opacity: {{SIZE}};',
				]
			]
		);

		$this->add_control(
			'mix_blend_mode',
			[
				'label'     => esc_html__( 'Blend Mode', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'unset',
				'separator' => 'before',
				'options'   => [
					'unset'       => esc_html__( 'Unset', 'univet-addons' ),
					'multiply'    => esc_html__( 'Multiply', 'univet-addons' ),
					'screen'      => esc_html__( 'Screen', 'univet-addons' ),
					'overlay'     => esc_html__( 'Overlay', 'univet-addons' ),
					'darken'      => esc_html__( 'Darken', 'univet-addons' ),
					'lighten'     => esc_html__( 'Lighten', 'univet-addons' ),
					'color_dodge' => esc_html__( 'Color Dodge', 'univet-addons' ),
					'color_burn'  => esc_html__( 'Color Burn', 'univet-addons' ),
					'difference'  => esc_html__( 'Difference', 'univet-addons' ),
					'exclusion'   => esc_html__( 'Exclusion', 'univet-addons' ),
					'hue'         => esc_html__( 'Hue', 'univet-addons' ),
					'saturation'  => esc_html__( 'Saturation', 'univet-addons' ),
					'color'       => esc_html__( 'Color', 'univet-addons' ),
					'luminosity'  => esc_html__( 'Luminosity', 'univet-addons' ),
					'normal'      => esc_html__( 'Normal', 'univet-addons' ),
				]
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings     = $this->get_settings_for_display();
		$cssAnim      = ( 'yes' === $settings[ 'image_animation' ] ) ? 'css-anim' : '';
		$rulerAnim    = ( 'yes' === $settings[ 'ruler_image' ] ) ? 'ruler_image_yes' : '';
		$rulerAnimPos = ( 'yes' === $settings[ 'ruler_image' ] ) && ! empty( $settings[ 'ruler_position' ] ) ? 'ruler_position_' . $settings[ 'ruler_position' ] : '';
		$gsapAnimName = ( 'yes' === $settings[ 'gsap_image_animation' ] ) && ! empty( $settings[ 'gsap_animation_name' ] ) ? $settings[ 'gsap_animation_name' ] : '';
		$gsapAnimDir  = ( 'yes' === $settings[ 'gsap_image_animation' ] ) && ! empty( $settings[ 'gsap_scroll_reveal_dir' ] ) ? $settings[ 'gsap_scroll_reveal_dir' ] : '';

		$threeDClass = ( 'yes' === $settings[ 'three_d_anim' ] ) ? 'atropos' : '';
		$threeDAttr  = ( 'yes' === $settings[ 'three_d_anim' ] ) ? 'data-atropos' : '';

		$wrapper_classes = array_filter( [
			'rs-image',
			$threeDClass,
			$cssAnim,
			$rulerAnim,
			$rulerAnimPos,
			$gsapAnimName,
			$gsapAnimDir,
		] );
		?>
        <div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>" <?php echo esc_attr( $threeDAttr ); ?>>
			<?php if ( 'yes' === $settings[ 'three_d_anim' ] ) { ?>
                <div class="atropos-scale">
                    <div class="atropos-rotate">
                        <div class="atropos-inner">
							<?php if ( ! empty( $settings[ 'first_image' ][ 'url' ] ) ) { ?>
                                <img
                                        class="rs-multi-image blend_<?php echo esc_attr( $settings[ 'mix_blend_mode' ] ); ?>"
                                        data-atropos-offset="<?php echo esc_attr( $settings[ 'three_d_offset' ] ); ?>"
                                        src="<?php echo esc_url( $settings[ 'first_image' ][ 'url' ] ); ?>"
                                        alt="<?php echo esc_attr( Control_Media::get_image_alt( $settings[ 'first_image' ] ) ); ?>"
                                />
							<?php }
							if ( 'yes' === $settings[ 'three_d_anim_layers' ] && ! empty( $settings[ 'three_d_img_layers' ] ) ) {
								foreach ( $settings[ 'three_d_img_layers' ] as $index => $item ) :
									$index ++;
									if ( ! empty( $item[ 'layer_img' ][ 'id' ] ) ) { ?>
                                        <img
                                                class="layer-img layer-<?php echo esc_attr( $index ); ?> elementor-repeater-item-<?php echo esc_attr( $item[ '_id' ] ); ?>"
                                                data-atropos-offset="<?php echo esc_attr( $item[ 'layer_img_three_d_offset' ] ); ?>"
                                                src="<?php echo esc_url( $item[ 'layer_img' ][ 'url' ] ); ?>"
                                                alt="<?php echo esc_attr( Control_Media::get_image_alt( $item[ 'layer_img' ] ) ); ?>"
                                        />
									<?php }
								endforeach;
							} ?>
                        </div>
                    </div>
                </div>
			<?php } else {
				if ( 'yes' == $settings[ 'ruler_image' ] ) { ?>
                    <div class="ruler-image-anim"></div>
				<?php }
				if ( ! empty( $settings[ 'first_image' ][ 'url' ] ) ) { ?>
					<?php if ( 'yes' !== $settings[ 'image_parallax' ] ) { ?>
                        <img class="rs-multi-image <?php echo esc_attr( $settings[ 'images_translate' ] ); ?> reverse-<?php echo esc_attr( $settings[ 'animation_start_from' ] ); ?> blend_<?php echo esc_attr( $settings[ 'mix_blend_mode' ] ); ?>" src="<?php echo esc_url( $settings[ 'first_image' ][ 'url' ] ); ?>"
                             alt="<?php echo esc_attr( Control_Media::get_image_alt( $settings[ 'first_image' ] ) ); ?>"/>
						<?php if ( 'yes' == $settings[ 'popup_animation' ] ) { ?>
                            <div class="pop-wrap">
                                <div class="pop"></div>
                                <div class="pop"></div>
                                <div class="pop"></div>
                            </div>
						<?php }
					}
					if ( 'yes' == $settings[ 'image_parallax' ] ) { ?>
                        <div class="prallax-parent">
                            <img data-depth="<?php echo esc_attr( $settings[ 'parallax_depth' ] ); ?>" class="rs-multi-image <?php echo esc_attr( $settings[ 'images_translate' ] ); ?> reverse-<?php echo esc_attr( $settings[ 'animation_start_from' ] ); ?> blend_<?php echo esc_attr( $settings[ 'mix_blend_mode' ] ); ?>"
                                 src="<?php echo esc_url( $settings[ 'first_image' ][ 'url' ] ); ?>" alt="<?php echo esc_attr( Control_Media::get_image_alt( $settings[ 'first_image' ] ) ); ?>"/>
                        </div>
					<?php }
				}
			} ?>
        </div>
		<?php if ( 'yes' == $settings[ 'image_parallax' ] ) { ?>
            <script>
                jQuery(document).ready(function ($) {
                    $(".prallax-parent").each(function () {
                        var prallaxParent = $(this).get(0);
                        var parallaxInstance = new Parallax(prallaxParent);
                    });
                });
            </script>
		<?php }
	}
}
