<?php

namespace RSAddons\Widgets;

use Elementor\Control_Media;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use RSAddons\Abstracts\Widget_Base;

defined( 'ABSPATH' ) || die();

class Video extends Widget_Base {

	public function get_title(): string {
		return __( 'RS Video', 'univet-addons' );
	}

	public function widget_keywords(): array {
		return [ 'video' ];
	}

	public function widget_styles(): array {
		return [ 'magnific-popup', 'rs-video' ];
	}

	public function widget_scripts(): array {
		return [ 'magnific-popup' ];
	}

	protected function register_controls(): void {

		$this->start_controls_section(
			'section_counter',
			[
				'label' => esc_html__( 'Content', 'univet-addons' ),
			]
		);

		$this->add_control(
			'rs_video_style',
			[
				'label'   => esc_html__( 'Select Video Style', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'style1',
				'options' => [
					'style1' => esc_html__( 'Style 1', 'univet-addons' ),
					'style2' => esc_html__( 'Style 2', 'univet-addons' ),
				],
			]
		);

		$this->add_control(
			'video_link',
			[
				'label'       => esc_html__( 'Enter Link Here', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '#',
				'placeholder' => esc_html__( 'Video link here', 'univet-addons' ),
				'separator'   => 'before',
			]
		);


		$this->add_control(
			'section_icons',
			[
				'label'     => esc_html__( 'Icon / Image', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_control(
			'icon_type',
			[
				'label'   => esc_html__( 'Select Icon Type', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'icon',
				'options' => [
					'icon'  => esc_html__( 'Icon', 'univet-addons' ),
					'image' => esc_html__( 'Image', 'univet-addons' ),
					'text'  => esc_html__( 'Text', 'univet-addons' ),

				],
			]
		);
		$this->add_control(
			'selected_icon',
			[
				'label'     => esc_html__( 'Icon', 'univet-addons' ),
				'type'      => \Elementor\Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-circle',
					'library' => 'fa-solid',
				],
				'condition' => [
					'icon_type' => 'icon',
				],
			]
		);
		$this->add_control(
			'selected_image',
			[
				'label'     => esc_html__( 'Choose Image', 'univet-addons' ),
				'type'      => Controls_Manager::MEDIA,
				'condition' => [
					'icon_type' => 'image',
				],
			]
		);
		$this->add_control(
			'selected_text',
			[
				'label'       => esc_html__( 'Enter Text', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Play',
				'placeholder' => esc_html__( 'Add Text', 'univet-addons' ),
				'condition'   => [
					'icon_type' => 'text',
				],
			]
		);
		$this->add_responsive_control(
			'selected_image_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-video .popup-videos img' => 'width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'icon_type' => 'image',
				],
			]
		);

		$this->add_control(
			'description_control_heading',
			[
				'label'     => esc_html__( 'Description', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_control(
			'show_description',
			[
				'label'        => esc_html__( 'Show Description', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);
		$this->add_control(
			'description',
			[
				'label'       => esc_html__( 'Video Description', 'univet-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'default'     => 'Description',
				'placeholder' => esc_html__( 'Description here..', 'univet-addons' ),
				'condition'   => [
					'show_description' => 'yes'
				],
			]

		);
		$this->add_responsive_control(
			'align',
			[
				'label'     => esc_html__( 'Description Alignment', 'univet-addons' ),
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
				'default'   => 'center',
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-video' => 'text-align: {{VALUE}}'
				],
				'condition' => [
					'show_description' => 'yes'
				],
			]
		);
		$this->add_control(
			'desc_link',
			[
				'label'        => esc_html__( 'Enable Video Link ?', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'condition'    => [
					'rs_video_style'   => 'style2',
					'show_description' => 'yes'
				]
			]
		);
		$this->add_control(
			'writing_mode',
			[
				'label'     => esc_html__( 'Writing Mode', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'normal',
				'options'   => [
					'normal'      => esc_html__( 'Normal', 'univet-addons' ),
					'vertical_rl' => esc_html__( 'Vertical-rl', 'univet-addons' ),
					'vertical_lr' => esc_html__( 'Vertical-lr', 'univet-addons' ),
				],
				'condition' => [
					'show_description' => 'yes'
				],
			]
		);

		$this->add_control(
			'border_rotate_anim',
			[
				'label'        => esc_html__( 'Animation Border Rotate', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
			]
		);
		$this->add_responsive_control(
			'border_rotate_anim_size',
			[
				'label'      => esc_html__( 'Border Size', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-video.border-rotate-anim .popup-videos:after' => 'inset: -{{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'border_rotate_anim' => 'yes',
				]
			]
		);
		$this->add_control(
			'border_rotate_anim_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-video.border-rotate-anim .popup-videos:after' => 'background: linear-gradient(90deg, {{VALUE}} 50%, transparent 50%);',
				],
				'condition' => [
					'border_rotate_anim' => 'yes',
				]
			]
		);
		$this->add_control(
			'constant_ripple',
			[
				'label'        => esc_html__( 'Constant Ripple', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
			]
		);
		$this->add_control(
			'constant_ripple_color',
			[
				'label'     => esc_html__( 'Ripple Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-video.constant-ripple' => '--constant-ripple-color: {{VALUE}};',
				],
				'condition' => [
					'constant_ripple' => 'yes',
				]
			]
		);
		$this->add_responsive_control(
			'constant_ripple_speed',
			[
				'label'       => esc_html__( 'Ripple Speed', 'univet-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'range'       => [
					'px' => [
						'min'  => 0,
						'max'  => 10000,
						'step' => 200,
					],
				],
				'selectors'   => [
					'{{WRAPPER}} .rs-video.constant-ripple' => '--constant-ripple-speed: {{SIZE}}ms;',
				],
				'render_type' => 'template',
				'condition'   => [
					'constant_ripple' => 'yes',
				]
			]
		);
		$this->end_controls_section();

		// Global Style Start
		$this->start_controls_section(
			'section_global_style',
			[
				'label' => esc_html__( 'Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE
			]
		);
		$this->add_responsive_control(
			'video_full_area_padding',
			[
				'label'      => esc_html__( 'Area Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-video' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'video_full_area_margin',
			[
				'label'      => esc_html__( 'Area Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-video' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
		// Global Style End

		// Icon Style Start
		$this->start_controls_section(
			'section_icon',
			[
				'label' => esc_html__( 'Icon Button', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'svg_icon_width',
			[
				'label'      => esc_html__( 'Icon Size', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-video .popup-videos img' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .rs-video .popup-videos'     => 'font-size: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'icon_type!' => 'text',
				],
			]
		);
		$this->add_responsive_control(
			'video_icon_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-video .popup-videos'        => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .rs-video .popup-videos:before' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .rs-video .popup-videos:after'  => 'width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'border_rotate_anim!' => 'yes',
				],
			]
		);
		$this->add_responsive_control(
			'video_icon_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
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

				'selectors' => [
					'{{WRAPPER}} .rs-video .popup-videos'        => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .rs-video .popup-videos:before' => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .rs-video .popup-videos:after'  => 'height: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'border_rotate_anim!' => 'yes',
				],
			]
		);
		$this->add_responsive_control(
			'video_icon_width_uni',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-video .popup-videos' => 'width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'border_rotate_anim' => 'yes',
				],
			]
		);
		$this->add_responsive_control(
			'video_icon_height_uni',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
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

				'selectors' => [
					'{{WRAPPER}} .rs-video .popup-videos' => 'height: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'border_rotate_anim' => 'yes',
				],
			]
		);
		$this->add_responsive_control(
			'svg_icon_blur',
			[
				'label'      => esc_html__( 'Filter Blur', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 100,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-video .popup-videos' => 'backdrop-filter: blur({{SIZE}}{{UNIT}});',
				]
			]
		);
		$this->add_control(
			'overlay_opacity',
			[
				'label'     => esc_html__( 'Overlay Opacity', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'max'  => 1,
						'min'  => 0.10,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rs-video .popup-videos::before' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->add_responsive_control(
			'icon_brder_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-video .popup-videos,
						{{WRAPPER}} .rs-video .popup-videos:before,
						{{WRAPPER}} .rs-video .popup-videos:after' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'video_inner_area_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-video a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_left',
			[
				'label'      => esc_html__( 'Icon Left Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 10,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-video .popup-videos > *' => 'left: {{SIZE}}{{UNIT}};'
				],
				'condition'  => [
					'icon_type!' => 'text',
				],
			]
		);
		$this->add_responsive_control(
			'icon_top',
			[
				'label'      => esc_html__( 'Icon Top Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 10,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-video .popup-videos > *' => 'top: {{SIZE}}{{UNIT}};'
				],
				'condition'  => [
					'icon_type!' => 'text',
				],
			]
		);

		// Text Type Button
		$this->add_control(
			'video_text_style',
			[
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'label'     => esc_html__( 'Text Style', 'univet-addons' ),
				'separator' => 'before',
				'condition' => [
					'icon_type' => 'text',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'video_typography_text',
				'selector'  => '{{WRAPPER}} .rs-video .popup-videos.text-type',
				'condition' => [
					'icon_type' => 'text',
				],
			]
		);
		$this->add_control(
			'video_text_color',
			[
				'label'     => esc_html__( 'Text Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-video .popup-videos.text-type' => 'color: {{VALUE}};',
				],
				'condition' => [
					'icon_type' => 'text',
				],
			]
		);
		$this->add_control(
			'video_text_color_hover',
			[
				'label'     => esc_html__( 'Text Color (Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-video .popup-videos.text-type:hover' => 'color: {{VALUE}};',
				],
				'condition' => [
					'icon_type' => 'text',
				],
			]
		);

		$this->start_controls_tabs( '_tabs_button' );
		$this->start_controls_tab(
			'style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_control(
			'icon_color',
			[
				'label'     => esc_html__( 'Icon Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-video .popup-videos i:before' => 'color: {{VALUE}};',
					'{{WRAPPER}} .rs-video .popup-videos svg'      => 'fill: {{VALUE}};',
					'{{WRAPPER}} .rs-video .popup-videos svg path' => 'fill: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'     => 'popup_background',
				'label'    => __( 'Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-video .popup-videos, {{WRAPPER}} .rs-video .popup-videos:before',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'icon_border',
				'selector'  => '{{WRAPPER}} .rs-video .popup-videos',
				'separator' => 'after',
			]
		);
		$this->end_controls_tab();

		$this->start_controls_tab(
			'style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_control(
			'icon_color_hover',
			[
				'label'     => esc_html__( 'Icon  Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-video a:hover i, 
								{{WRAPPER}} .rs-video .rs-icon-inners .popup-text-video:hover i,
								{{WRAPPER}} .rs-video .popup-videos:hover svg,
								{{WRAPPER}} .rs-video .popup-videos:hover svg path' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'     => 'popup_hover_background',
				'label'    => __( 'Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-video .popup-videos:hover, {{WRAPPER}} .rs-video .popup-videos:hover:before',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();

		// Wrapper
		$this->add_control(
			'video_icon_wrapper_heading',
			[
				'label'     => esc_html__( 'Button Wrapper', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'button_wrapper_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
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

				'selectors' => [
					'{{WRAPPER}} .rs-video .overly-border' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'button_wrapper_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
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

				'selectors' => [
					'{{WRAPPER}} .rs-video .overly-border' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'video_icon_postion_ver',
			[
				'label'      => esc_html__( 'Position Y', 'univet-addons' ),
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
				'selectors'  => [
					'{{WRAPPER}} .rs-video .overly-border' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'video_icon_postion_ht',
			[
				'label'      => esc_html__( 'Position X', 'univet-addons' ),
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
				'selectors'  => [
					'{{WRAPPER}} .rs-video .overly-border' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'overly_border',
				'selector' => '{{WRAPPER}} .rs-video .overly-border',
			]
		);
		$this->end_controls_section();
		// Icon Style End

		// Description Style Start
		$this->start_controls_section(
			'section_title',
			[
				'label'     => esc_html__( 'Description', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_description' => 'yes'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'typography_text',
				'selector' => '{{WRAPPER}} .video-desc',
			]
		);
		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Text Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .popup-text-video, {{WRAPPER}} .video-desc' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'title_color_hover',
			[
				'label'     => esc_html__( 'Text Color (Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .popup-text-video:hover' => 'color: {{VALUE}};',
				],
				'condition' => [
					'desc_link' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'video_title_postion',
			[
				'label'      => esc_html__( 'Position Y', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 500,
						'max' => 500,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-video .video-desc' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'video_title_horaizontal',
			[
				'label'      => esc_html__( 'Position X', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 500,
						'max' => 500,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-video .video-desc' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
		// Description Style End

		// Parent Wrapper Start
		$this->start_controls_section(
			'section_wrapper',
			[
				'label'     => esc_html__( 'Parent Wrapper (::before)', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'border_rotate_anim!' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'wrapper_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-video:before' => 'width: {{SIZE}}{{UNIT}};opacity:0.6;',
				],
			]
		);
		$this->add_responsive_control(
			'wrapper_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-video:before' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'wrapper_bgim',
				'label'    => esc_html__( 'Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-video:before',
			]
		);
		$this->add_responsive_control(
			'video_wrapper_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-video:before' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'wrapper_opacity',
			[
				'label'     => esc_html__( 'Wrapper Opacity', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'max'  => 1,
						'min'  => 0.10,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rs-video:before' => 'opacity: {{SIZE}};',
				],
			]
		);
		$this->end_controls_section();
		// Parent Wrapper End

		// mfp close button start
		$this->start_controls_section(
			'section_mfp_close_btn',
			[
				'label' => esc_html__( 'Popup Close Button (Global)', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'section_mfp_close_btn_notice',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => __( 'The following configuration will be used to style every close button of popups on this page.', 'univet-addons' ),
				'content_classes' => 'rs-panel-notice',
			]
		);
		$this->add_responsive_control(
			'mfp_close_icon_typography',
			[
				'label'      => esc_html__( 'Font Size', 'univet-addons' ),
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
					'body .mfp-close-btn-in .mfp-close'     => 'font-size: {{SIZE}}{{UNIT}};',
					'body .mfp-close-btn-in .mfp-close svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'mfp_close_icon_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'body .mfp-close-btn-in .mfp-close'          => 'color: {{VALUE}}',
					'body .mfp-close-btn-in .mfp-close svg path' => 'fill: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'mfp_close_icon_background',
				'label'    => __( 'Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => 'body .mfp-close-btn-in .mfp-close',
			]
		);
		$this->add_responsive_control(
			'mfp_close_icon_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'body .mfp-close-btn-in .mfp-close' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'mfp_close_icon_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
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
					'body .mfp-close-btn-in .mfp-close' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'mfp_close_icon_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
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
					'body .mfp-close-btn-in .mfp-close' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'mfp_close_icon_border',
				'selector' => 'body .mfp-close-btn-in .mfp-close',
			]
		);
		$this->add_control(
			'mfp_close_icon_position',
			[
				'type'      => Controls_Manager::HEADING,
				'label'     => esc_html__( 'Position Maker', 'univet-addons' ),
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'mfp_close_icon_p_top',
			[
				'label'      => esc_html__( 'Top', 'univet-addons' ),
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
					'body .mfp-close-btn-in .mfp-close' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'mfp_close_icon_p_right',
			[
				'label'      => esc_html__( 'Right', 'univet-addons' ),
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
					'body .mfp-close-btn-in .mfp-close' => 'right: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'mfp_close_icon_p_bottom',
			[
				'label'      => esc_html__( 'Bottom', 'univet-addons' ),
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
					'body .mfp-close-btn-in .mfp-close' => 'bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'mfp_close_icon_p_left',
			[
				'label'      => esc_html__( 'Left', 'univet-addons' ),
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
					'body .mfp-close-btn-in .mfp-close' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
		// mfp close button end
	}

	/**
	 * Render counter widget output in the editor.
	 *
	 * Written as a Backbone JavaScript template and used to generate the live preview.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	/**
	 * Render counter widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected function render() {

		$settings = $this->get_settings_for_display();
		$rand     = wp_rand( 12, 3330 );

		$this->add_inline_editing_attributes( 'description', 'basic' );
		$this->add_render_attribute( 'description', 'class', 'video-desc' );

		$align              = ! empty( $settings[ 'align' ] ) ? $settings[ 'align' ] : '';
		$border_rotate_anim = $settings[ 'border_rotate_anim' ] === 'yes' ? 'border-rotate-anim' : '';
		$constantRipple     = ( 'yes' === $settings[ 'constant_ripple' ] ) ? 'constant-ripple' : '';

		?>
        <div class="rs-video video-item-<?php echo esc_attr( $rand ); ?> <?php echo esc_attr( $constantRipple ); ?> writing-<?php echo esc_attr( $settings[ 'writing_mode' ] ) ?> <?php echo esc_attr( $align ); ?> <?php echo esc_attr( $settings[ 'rs_video_style' ] ); ?> <?php echo esc_attr( $border_rotate_anim ); ?>">

			<?php if ( $settings[ 'rs_video_style' ] == 'style1' ) { ?>
                <div class="overly-border">
					<?php if ( ! empty( $settings[ 'selected_icon' ][ 'value' ] ) ) : ?>
                        <a class="popup-videos icon-type" href="<?php echo esc_url( $settings[ 'video_link' ] ); ?>">
							<?php \Elementor\Icons_Manager::render_icon( $settings[ 'selected_icon' ], [ 'aria-hidden' => 'true' ] ); ?>
                        </a>
					<?php endif; ?>

					<?php if ( ! empty( $settings[ 'selected_image' ][ 'id' ] ) ) : ?>
                        <a class="popup-videos image-type" href="<?php echo esc_url( $settings[ 'video_link' ] ); ?>"><img src="<?php echo esc_url( $settings[ 'selected_image' ][ 'url' ] ); ?>" alt="<?php echo esc_attr( Control_Media::get_image_alt( $settings[ 'selected_image' ] ) ); ?>"/></a>
					<?php endif; ?>

					<?php if ( ! empty( $settings[ 'selected_text' ] ) ) : ?>
                        <a class="popup-videos text-type" href="<?php echo esc_url( $settings[ 'video_link' ] ); ?>">
							<?php echo esc_html( $settings[ 'selected_text' ] ); ?>
                        </a>
					<?php endif; ?>
                </div>
				<?php if ( ! empty( $settings[ 'description' ] ) ) : ?>
                    <div <?php $this->print_render_attribute_string( 'description' ); ?>>
						<?php echo wp_kses_post( $settings[ 'description' ] ); ?>
                    </div>
				<?php endif; ?>

			<?php }; ?>


			<?php if ( $settings[ 'rs_video_style' ] == 'style2' ) { ?>
                <div class="overly-border">
					<?php if ( ! empty( $settings[ 'selected_icon' ][ 'value' ] ) || ! empty( $settings[ 'selected_image' ][ 'id' ] ) ) { ?>
                        <div class="icon-area">
							<?php if ( ! empty( $settings[ 'selected_icon' ][ 'value' ] ) ) : ?>
                                <a class="popup-videos icon-type" href="<?php echo esc_url( $settings[ 'video_link' ] ); ?>">
									<?php \Elementor\Icons_Manager::render_icon( $settings[ 'selected_icon' ], [ 'aria-hidden' => 'true' ] ); ?>
                                </a>
							<?php endif; ?>

							<?php if ( ! empty( $settings[ 'selected_image' ][ 'id' ] ) ) : ?>
                                <a class="popup-videos image-type" href="<?php echo esc_url( $settings[ 'video_link' ] ); ?>">
                                    <img src="<?php echo esc_url( $settings[ 'selected_image' ][ 'url' ] ); ?>" alt="<?php echo esc_attr( Control_Media::get_image_alt( $settings[ 'selected_image' ] ) ); ?>"/>
                                </a>
							<?php endif; ?>
                        </div>
					<?php } ?>
                </div>
				<?php if ( ! empty( $settings[ 'description' ] ) ) : ?>
                    <div <?php $this->print_render_attribute_string( 'description' ); ?>>
						<?php if ( $settings[ 'desc_link' ] == 'yes' ) { ?>
                            <a class="popup-text-video" href="<?php echo esc_url( $settings[ 'video_link' ] ); ?>">
								<?php echo wp_kses_post( $settings[ 'description' ] ); ?>
                            </a>
						<?php } else {
							echo wp_kses_post( $settings[ 'description' ] );
						} ?>
                    </div>
				<?php endif; ?>

			<?php }; ?>
        </div>
        <script type="text/javascript">
            jQuery(document).ready(function () {
                jQuery('.popup-videos, .popup-text-video').magnificPopup({
                    disableOn: 10,
                    type: 'iframe',
                    mainClass: 'mfp-fade',
                    removalDelay: 160,
                    preloader: false,
                    fixedContentPos: false
                });
            });
        </script>
		<?php
	}
}
