<?php

namespace RSAddons\Widgets;

use Elementor\Control_Media;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Text_Stroke;
use Elementor\Group_Control_Typography;
use RSAddons\Abstracts\Widget_Base;

defined( 'ABSPATH' ) || die();

class Heading extends Widget_Base {

	public function get_title(): string {
		return esc_html__( 'RS Heading', 'univet-addons' );
	}

	public function widget_keywords(): array {
		return [ 'heading' ];
	}

	public function widget_styles(): array {
		return [ 'rs-heading' ];
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Heading Info', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'style',
			[
				'label'   => esc_html__( 'Select Heading Style', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'default',
				'options' => [
					'default' => esc_html__( 'Default', 'univet-addons' ),
					'style1'  => esc_html__( 'Subtitle Icon', 'univet-addons' ),
					'style2'  => esc_html__( 'Title Animate Border', 'univet-addons' ),
				],
			]
		);
		$this->add_control(
			'animate_border_based_on',
			[
				'label'     => esc_html__( 'Animate Based On', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'height',
				'options'   => [
					'height' => esc_html__( 'Height', 'univet-addons' ),
					'width'  => esc_html__( 'Width', 'univet-addons' )
				],
				'condition' => [
					'style' => 'style2',
				]
			]
		);
		$this->add_responsive_control(
			'animate_shape_duration',
			[
				'label'       => esc_html__( 'Animation Duration', 'univet-addons' ),
				'placeholder' => esc_html__( '300', 'univet-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'range'       => [
					'px' => [
						'min'  => 0,
						'max'  => 5000,
						'step' => 100
					],
				],
				'selectors'   => [
					'{{WRAPPER}} .prelements-heading.draw-line.animate-width .title-inner:after,
					{{WRAPPER}} .prelements-heading.draw-line.animate-height .title-inner .title:after' => 'transition-duration: {{SIZE}}ms;'
				],
				'condition'   => [
					'style' => 'style2',
				]
			]
		);
		$this->add_responsive_control(
			'animate_shape_delay',
			[
				'label'       => esc_html__( 'Animation Delay', 'univet-addons' ),
				'placeholder' => esc_html__( '0', 'univet-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'range'       => [
					'px' => [
						'min'  => 0,
						'max'  => 5000,
						'step' => 100
					],
				],
				'selectors'   => [
					'{{WRAPPER}} .prelements-heading.draw-line.animate-width .title-inner:after,
					{{WRAPPER}} .prelements-heading.draw-line.animate-height .title-inner .title:after' => 'transition-delay: {{SIZE}}ms;'
				],
				'condition'   => [
					'style' => 'style2',
				]
			]
		);
		$this->add_control(
			'sub_overlay',
			[
				'label'        => esc_html__( 'Subtitle Overlay', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'separator'    => 'before',
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);
		$this->add_control(
			'sub_img_icon',
			[
				'label'     => esc_html__( 'SubTitle Left Image/Icon', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'sub_image',
				'options'   => [
					'sub_image' => esc_html__( 'Image', 'univet-addons' ),
					'sub_icon'  => esc_html__( 'Icon', 'univet-addons' ),
				],
				'separator' => 'before',
				'condition' => [
					'style' => 'style1',
				],
			]
		);

		$this->add_control(
			'sub_left_image',
			[
				'label'     => esc_html__( 'Choose Image', 'univet-addons' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'condition' => [
					'sub_img_icon' => 'sub_image',
					'style'        => 'style1',
				],

			]
		);
		$this->add_control(
			'sub_right_image',
			[
				'label'     => esc_html__( 'Choose Image', 'univet-addons' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'condition' => [
					'sub_img_icon' => 'sub_image',
					'style'        => 'style1',
				],

			]
		);

		$this->add_control(
			'sub_rs_icon',
			[
				'label'     => esc_html__( 'Icon', 'univet-addons' ),
				'type'      => \Elementor\Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-circle',
					'library' => 'fa-solid',
				],
				'condition' => [
					'sub_img_icon' => 'sub_icon',
					'style'        => 'style1',
				],
			]
		);

		$this->add_control(
			'sub_rs_icon_right',
			[
				'label'     => esc_html__( 'Icon', 'univet-addons' ),
				'type'      => \Elementor\Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-circle',
					'library' => 'fa-solid',
				],
				'condition' => [
					'sub_img_icon' => 'sub_icon',
					'style'        => 'style1',
				],
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label'     => esc_html__( 'Sub Heading Text', 'univet-addons' ),
				'type'      => Controls_Manager::TEXTAREA,
				'default'   => esc_html__( 'Sub Heading', 'univet-addons' ),
				'separator' => 'before',
			]
		);

		$this->add_control(
			'split_text_animation',
			[
				'label'     => esc_html__( 'Split Text Animation', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'disable',
				'options'   => [
					'disable' => esc_html__( 'Disable', 'univet-addons' ),
					'enable'  => esc_html__( 'Enable', 'univet-addons' ),
				],
				'separator' => 'before',
			]
		);
		$this->add_control(
			'split_text_animation_type',
			[
				'label'     => esc_html__( 'Animation Type', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'default',
				'options'   => [
					'default' => esc_html__( 'Default', 'univet-addons' ),
					'chars'   => esc_html__( 'Letters', 'univet-addons' ),
					'words'   => esc_html__( 'Words', 'univet-addons' ),
					'lines'   => esc_html__( 'Lines', 'univet-addons' ),
				],
				'condition' => [
					'split_text_animation' => 'enable'
				]
			]
		);
		$this->add_control(
			'split_text_animation_name',
			[
				'label'     => esc_html__( 'Animation Name', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'split-in-fade',
				'options'   => [
					'split-in-fade'   => esc_html__( 'Split in Fade', 'univet-addons' ),
					'split-in-right'  => esc_html__( 'Split in Right', 'univet-addons' ),
					'split-in-left'   => esc_html__( 'Split in Left', 'univet-addons' ),
					'split-in-up'     => esc_html__( 'Split in Up', 'univet-addons' ),
					'split-in-down'   => esc_html__( 'Split in Down', 'univet-addons' ),
					'split-in-rotate' => esc_html__( 'Split in Rotate', 'univet-addons' ),
					'split-in-scale'  => esc_html__( 'Split in Scale', 'univet-addons' ),
					'static-scale-y'  => esc_html__( 'Static Scale Y', 'univet-addons' ),
				],
				'condition' => [
					'split_text_animation' => 'enable'
				]
			]
		);
		$this->add_control(
			'split_text_animation_delay',
			[
				'label'     => esc_html__( 'Delay Each', 'univet-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0,
				'max'       => 10,
				'step'      => 0.01,
				'default'   => 0.02,
				'condition' => [
					'split_text_animation' => 'enable'
				]
			]
		);
		$this->add_control(
			'split_text_animation_duration',
			[
				'label'     => esc_html__( 'Duration', 'univet-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0,
				'max'       => 10,
				'step'      => 0.1,
				'default'   => 0.8,
				'condition' => [
					'split_text_animation' => 'enable'
				]
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Select Heading Tag', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => [
					'h1'   => esc_html__( 'H1', 'univet-addons' ),
					'h2'   => esc_html__( 'H2', 'univet-addons' ),
					'h3'   => esc_html__( 'H3', 'univet-addons' ),
					'h4'   => esc_html__( 'H4', 'univet-addons' ),
					'h5'   => esc_html__( 'H5', 'univet-addons' ),
					'h6'   => esc_html__( 'H6', 'univet-addons' ),
					'p'    => esc_html__( 'p', 'univet-addons' ),
					'div'  => esc_html__( 'div', 'univet-addons' ),
					'span' => esc_html__( 'span', 'univet-addons' ),
				],
			]
		);
		$this->add_control(
			'title',
			[
				'label'       => esc_html__( 'Heading Text', 'univet-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'description' => esc_html__( 'Highlight Title Settings will be worked, If you use this <span>Text</span> format', 'univet-addons' ),
				'default'     => esc_html__( 'Heading Style', 'univet-addons' ),
			]
		);
		$this->add_control(
			'video_clipping',
			[
				'label'        => esc_html__( 'Video Clipping', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);
		$this->add_control(
			'video_clipping_src',
			[
				'label'       => esc_html__( 'Video Source', 'univet-addons' ),
				'placeholder' => esc_html__( 'e.g. example.com/video.mp4', 'univet-addons' ),
				'type'        => Controls_Manager::URL,
				'options'     => [ 'url' ],
				'label_block' => true,
				'condition'   => [
					'video_clipping' => 'yes'
				]
			]
		);

		$this->add_control(
			'content',
			[
				'label'     => esc_html__( 'Description', 'univet-addons' ),
				'type'      => Controls_Manager::WYSIWYG,
				'rows'      => 10,
				'separator' => 'before'
			]
		);
		$this->add_responsive_control(
			'heading_align',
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
					'{{WRAPPER}} .prelements-heading' => 'text-align: {{VALUE}}'
				]
			]
		);
		$this->end_controls_section();


		$this->start_controls_section(
			'section_heading_style',
			[
				'label' => esc_html__( 'Heading Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'wrapper_padding',
			[
				'label'      => esc_html__( 'Wrapper Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading .title-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}!important;',
				],
				'condition'  => [
					'style'                   => 'style2',
					'animate_border_based_on' => 'width'
				]
			]
		);
		$this->add_control(
			'title_style',
			[
				'type'      => Controls_Manager::HEADING,
				'label'     => esc_html__( 'Title', 'univet-addons' ),
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Title Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .prelements-heading .title-inner .title',
			]
		);
		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Title Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .title-inner .title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'link_color',
			[
				'label'     => esc_html__( 'Link Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .title-inner .title a' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'Hover_link_color',
			[
				'label'     => esc_html__( 'Hover Link Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .title-inner .title a:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'     => 'title_fill_stroke',
				'selector' => '{{WRAPPER}} .prelements-heading .title-inner .title',
			]
		);
		$this->add_responsive_control(
			'title_margin',
			[
				'label'      => esc_html__( 'Title Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading .title-inner .title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}!important;',
				],
			]
		);
		$this->add_responsive_control(
			'title_padding',
			[
				'label'      => esc_html__( 'Title Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading .title-inner .title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}!important;',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'title_border',
				'selector' => '{{WRAPPER}} .prelements-heading .title-inner .title',
			]
		);
		$this->add_responsive_control(
			'title_writing_mode',
			[
				'label'     => esc_html__( 'Writing Mode', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''            => esc_html__( 'Default', 'univet-addons' ),
					'unset'       => esc_html__( 'Normal', 'univet-addons' ),
					'vertical-rl' => esc_html__( 'Vertical', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .title-inner .title' => 'writing-mode: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'title_white_space',
			[
				'label'     => esc_html__( 'White Space', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''       => esc_html__( 'Default', 'univet-addons' ),
					'unset'  => esc_html__( 'Normal', 'univet-addons' ),
					'nowrap' => esc_html__( 'Nowrap', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .title-inner .title' => 'white-space: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'line_break_tag_enable',
			[
				'label'     => esc_html__( 'Line Break Tag', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''      => esc_html__( 'Default', 'univet-addons' ),
					'none'  => esc_html__( 'Disable', 'univet-addons' ),
					'unset' => esc_html__( 'Enable', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .title-inner .title br' => 'display: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'title_background_clip',
			[
				'label'     => esc_html__( 'Bg Clip Text', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''      => esc_html__( 'Default', 'univet-addons' ),
					'unset' => esc_html__( 'Normal', 'univet-addons' ),
					'text'  => esc_html__( 'Text', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .title-inner .title' => 'background-clip: {{VALUE}}; -webkit-background-clip: {{VALUE}}; text-fill-color: transparent; -webkit-text-fill-color: transparent;',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'background_clip_text_bg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .prelements-heading .title-inner .title',
				'condition' => [
					'title_background_clip' => 'text'
				]
			]
		);
		$this->add_responsive_control(
			'heading_opacity',
			[
				'label'     => esc_html__( 'Opacity', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'max'  => 1,
						'min'  => 0,
						'step' => 0.1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .title-inner .title' => 'opacity: {{SIZE}};',
				]
			]
		);
		// Controls For Style 4

		$this->end_controls_section();

		$this->start_controls_section(
			'rs_subtitle_style',
			[
				'label' => esc_html__( 'Subtitle Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'subtitle_typography',
				'label'    => esc_html__( 'Subtitle Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .prelements-heading .title-inner .sub-text',
			]
		);

		$this->add_control(
			'subtitle_color',
			[
				'label'     => esc_html__( 'Subtitle Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .title-inner .sub-text' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'subtitle_fill_stroke_color',
			[
				'label'     => esc_html__( 'Subtitle Stroke Fill Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .title-inner .sub-text' => '-webkit-text-fill-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'     => 'subtitle_text_stroke',
				'selector' => '{{WRAPPER}} .prelements-heading .title-inner .sub-text',
			]
		);

		$this->add_responsive_control(
			'subtitle_margin',
			[
				'label'      => esc_html__( 'Subtitle Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading .title-inner .sub-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'subtitle_padding',
			[
				'label'      => esc_html__( 'Subtitle Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading .title-inner .sub-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'sub_border_radius',
			[
				'label'      => __( 'Border Radius', 'elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading .title-inner .sub-text' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'border',
				'selector' => '{{WRAPPER}} .prelements-heading .title-inner .sub-text',
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'sub_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .prelements-heading .title-inner .sub-text',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'image_icon_style',
			[
				'label'     => esc_html__( 'Subtitle Image/Icon', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'style' => 'style1',
				],
			]
		);
		$this->add_responsive_control(
			'sub_image_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 20,
						'max' => 200,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading .title-inner .sub-text img' => 'width: {{SIZE}}{{UNIT}}; height: auto;',
				],
				'condition'  => [
					'sub_img_icon' => 'sub_image'
				]
			]
		);
		$this->add_responsive_control(
			'sub_image_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 20,
						'max' => 200,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading .title-inner .sub-text img' => 'height: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'sub_img_icon' => 'sub_image'
				]
			]
		);
		$this->add_responsive_control(
			'sub_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 10,
						'max' => 200,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading .title-inner span.sub-text svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .prelements-heading .title-inner span.sub-text i'   => 'font-size: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'sub_img_icon' => 'sub_icon'
				]
			]
		);
		$this->add_control(
			'sub_icon_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .title-inner span.sub-text i'        => 'color: {{VALUE}}!important;',
					'{{WRAPPER}} .prelements-heading .title-inner span.sub-text svg path' => 'fill: {{VALUE}}!important;',
				],
				'condition' => [
					'sub_img_icon' => 'sub_icon'
				]
			]
		);
		$this->add_responsive_control(
			'sub_media_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading .title-inner .sub-text img'     => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .prelements-heading .title-inner span.sub-text svg' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_overlay_style',
			[
				'label'     => esc_html__( 'Subtitle Overlay', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'sub_overlay' => 'yes',
				]
			]
		);
		$this->add_responsive_control(
			'wrapper_before_height',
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
					'{{WRAPPER}} .title-inner span.sub-text::before' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'wrapper_before_width',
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
					'{{WRAPPER}} .title-inner span.sub-text::before' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'subtitle_overlay_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .title-inner span.sub-text::before' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'wrapper_before_background',
				'label'    => esc_html__( 'Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .title-inner span.sub-text::before',
			]
		);
		// Overlay Style End
		$this->add_control(
			'count_number_position_popover_toggle',
			[
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label'        => esc_html__( 'Position', 'univet-addons' ),
				'label_off'    => esc_html__( 'Default', 'univet-addons' ),
				'return_value' => 'yes',
			]
		);

		$this->start_popover();
		$this->add_responsive_control(
			'overlay_position',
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
					'{{WRAPPER}} .title-inner span.sub-text::before' => 'position: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'overlay_p_top',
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
					'overlay_position' => [ 'relative', 'absolute' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .title-inner span.sub-text::before' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'overlay_p_right',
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
					'overlay_position' => [ 'relative', 'absolute' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .title-inner span.sub-text::before' => 'right: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'overlay_p_bottom',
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
					'overlay_position' => [ 'relative', 'absolute' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .title-inner span.sub-text::before' => 'bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'overlay_p_left',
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
					'overlay_position' => [ 'relative', 'absolute' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .title-inner span.sub-text::before' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->end_popover();

		// Overlay Style End
		$this->end_controls_section();

		$this->start_controls_section(
			'rs_description_style',
			[
				'label' => esc_html__( 'Description Title', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'desc_typography',
				'label'    => esc_html__( 'Description Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .prelements-heading .descripti p,{{WRAPPER}} .prelements-heading .descripti',
			]
		);
		$this->add_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Description Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .descripti'   => 'color: {{VALUE}};',
					'{{WRAPPER}} .prelements-heading .descripti p' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'desc_color_link',
			[
				'label'     => esc_html__( 'Description Link Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .descripti > a'   => 'color: {{VALUE}};',
					'{{WRAPPER}} .prelements-heading .descripti p > a' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'desc__hover__color',
			[
				'label'     => esc_html__( 'Description Hover Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .descripti p > a:hover' => 'color: {{VALUE}}!important;',
					'{{WRAPPER}} .prelements-heading .descripti > a:hover'   => 'color: {{VALUE}}!important;',

				],
			]
		);

		$this->add_responsive_control(
			'desc_width',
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
					'{{WRAPPER}} .prelements-heading .descripti' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'desc_max_width',
			[
				'label'      => esc_html__( 'Max Width', 'univet-addons' ),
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
					'{{WRAPPER}} .prelements-heading .descripti' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'desc_margin',
			[
				'label'      => esc_html__( 'Description Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading .descripti,
					{{WRAPPER}} .prelements-heading .descripti p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'desc_padding',
			[
				'label'      => esc_html__( 'Description Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading .descripti' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'desc_border',
				'selector' => '{{WRAPPER}} .prelements-heading .descripti',
			]
		);

		$this->end_controls_section();

		// Animate Border Style Start
		$this->start_controls_section(
			'animate_border_style',
			[
				'label'     => esc_html__( 'Animate Border', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'style' => 'style2'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'animate_shape_bg',
				'label'    => esc_html__( 'Shape Bg', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '
						{{WRAPPER}} .prelements-heading.draw-line.animate-width .title-inner:after,
						{{WRAPPER}} .prelements-heading.draw-line.animate-height .title-inner .title:after
					',
			]
		);
		$this->add_responsive_control(
			'animate_shape_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading.draw-line.animate-width .title-inner:after,
						{{WRAPPER}} .prelements-heading.draw-line.animate-height .title-inner .title:after' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->start_controls_tabs(
			'animate_shape_style_tabs'
		);
		$this->start_controls_tab(
			'animate_shape_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_responsive_control(
			'animate_shape_width',
			[
				'label'      => esc_html__( 'Shape Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 200,
						'max' => 2000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading.draw-line.animate-width .title-inner:after,
								{{WRAPPER}} .prelements-heading.draw-line.animate-height .title-inner .title:after' => 'width: {{SIZE}}{{UNIT}};',
				]

			]
		);
		$this->add_responsive_control(
			'animate_shape_height',
			[
				'label'      => esc_html__( 'Shape Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 200,
						'max' => 2000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading.draw-line.animate-width .title-inner:after,
								{{WRAPPER}} .prelements-heading.draw-line.animate-height .title-inner .title:after' => 'height: {{SIZE}}{{UNIT}};'
				],

			]
		);
		$this->add_control(
			'animate_shape_position',
			[
				'label'     => esc_html__( 'Position', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before'
			]
		);
		$this->add_responsive_control(
			'animate_shape_p_top',
			[
				'label'      => esc_html__( 'Top', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 200,
						'max' => 2000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading.draw-line.animate-width .title-inner:after,
								{{WRAPPER}} .prelements-heading.draw-line.animate-height .title-inner .title:after' => 'top: {{SIZE}}{{UNIT}}; bottom: unset;'
				],

			]
		);
		$this->add_responsive_control(
			'animate_shape_p_right',
			[
				'label'      => esc_html__( 'Right', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 200,
						'max' => 2000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading.draw-line.animate-width .title-inner:after,
								{{WRAPPER}} .prelements-heading.draw-line.animate-height .title-inner .title:after' => 'right: {{SIZE}}{{UNIT}}; left: unset;'
				],

			]
		);
		$this->add_responsive_control(
			'animate_shape_p_bottom',
			[
				'label'      => esc_html__( 'Bottom', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 200,
						'max' => 2000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading.draw-line.animate-width .title-inner:after,
								{{WRAPPER}} .prelements-heading.draw-line.animate-height .title-inner .title:after' => 'bottom: {{SIZE}}{{UNIT}}; top: unset;'
				],

			]
		);
		$this->add_responsive_control(
			'animate_shape_p_left',
			[
				'label'      => esc_html__( 'Left', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 200,
						'max' => 2000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading.draw-line.animate-width .title-inner:after,
								{{WRAPPER}} .prelements-heading.draw-line.animate-height .title-inner .title:after' => 'left: {{SIZE}}{{UNIT}}; right: unset;'
				],

			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'animate_shape_style_active_tab',
			[
				'label' => esc_html__( 'Active', 'univet-addons' ),
			]
		);
		$this->add_responsive_control(
			'animate_shape_width_active',
			[
				'label'      => esc_html__( 'Shape Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 200,
						'max' => 2000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading.draw-line.animate-width.start-draw .title-inner:after,
								{{WRAPPER}} .prelements-heading.draw-line.animate-height.start-draw .title-inner .title:after' => 'width: {{SIZE}}{{UNIT}};',
				]

			]
		);
		$this->add_responsive_control(
			'animate_shape_height_active',
			[
				'label'      => esc_html__( 'Shape Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 200,
						'max' => 2000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading.draw-line.animate-width.start-draw .title-inner:after,
								{{WRAPPER}} .prelements-heading.draw-line.animate-height.start-draw .title-inner .title:after' => 'height: {{SIZE}}{{UNIT}};'
				],

			]
		);
		$this->add_control(
			'animate_shape_position_active',
			[
				'label'     => esc_html__( 'Position', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before'
			]
		);
		$this->add_responsive_control(
			'animate_shape_p_top_active',
			[
				'label'      => esc_html__( 'Top', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 200,
						'max' => 2000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading.draw-line.animate-width.start-draw .title-inner:after,
								{{WRAPPER}} .prelements-heading.draw-line.animate-height.start-draw .title-inner .title:after' => 'top: {{SIZE}}{{UNIT}}; bottom: unset;'
				],

			]
		);
		$this->add_responsive_control(
			'animate_shape_p_right_active',
			[
				'label'      => esc_html__( 'Right', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 200,
						'max' => 2000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading.draw-line.animate-width.start-draw .title-inner:after,
								{{WRAPPER}} .prelements-heading.draw-line.animate-height.start-draw .title-inner .title:after' => 'right: {{SIZE}}{{UNIT}}; left: unset;'
				],

			]
		);
		$this->add_responsive_control(
			'animate_shape_p_bottom_active',
			[
				'label'      => esc_html__( 'Bottom', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 200,
						'max' => 2000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading.draw-line.animate-width.start-draw .title-inner:after,
								{{WRAPPER}} .prelements-heading.draw-line.animate-height.start-draw .title-inner .title:after' => 'bottom: {{SIZE}}{{UNIT}}; top: unset;'
				],

			]
		);
		$this->add_responsive_control(
			'animate_shape_p_left_active',
			[
				'label'      => esc_html__( 'Left', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 200,
						'max' => 2000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading.draw-line.animate-width.start-draw .title-inner:after,
								{{WRAPPER}} .prelements-heading.draw-line.animate-height.start-draw .title-inner .title:after' => 'left: {{SIZE}}{{UNIT}}; right: unset;'
				],

			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		// Animate Border Style End

		$this->start_controls_section(
			'title_highlight_style',
			[
				'label' => esc_html__( 'Highlight Title', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE
			]
		);
		$this->add_control(
			'highlight_gradient',
			[
				'label'        => esc_html__( 'Enable Gradient', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'highlight_gradient_background',
				'label'     => esc_html__( 'Background', 'univet-addons' ),
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .prelements-heading.gradient-yes .title-inner .title:not(.rs-split-text-enable) span, {{WRAPPER}} .prelements-heading.gradient-yes .title-inner .title.rs-split-text-enable span > div',
				'condition' => [
					'highlight_gradient' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'highlight_text_align',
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
				'default'   => 'center',
				'toggle'    => true,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .title-inner .title span' => 'text-align: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'hightlight_typography',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .prelements-heading .title-inner .title span, {{WRAPPER}} .descripti span',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'     => 'highlight_title_stroke',
				'selector' => '{{WRAPPER}} .prelements-heading .title-inner .title span',
			]
		);
		$this->add_control(
			'highlight_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .title-inner .title span, {{WRAPPER}} .prelements-heading .title-inner .title span a, {{WRAPPER}} .descripti span' => 'color: {{VALUE}};',
				],
				'condition' => [
					'highlight_gradient!' => 'yes',
				],
			]
		);
		$this->add_control(
			'highlight_color_hover',
			[
				'label'     => esc_html__( 'Color (Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .prelements-heading .title-inner .title span:hover' => 'color: {{VALUE}};',
				],
				'condition' => [
					'highlight_gradient!' => 'yes',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'highlight_background',
				'label'    => esc_html__( 'Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .prelements-heading .title-inner .title span'
			]
		);
		$this->add_responsive_control(
			'highlight_width',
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
					'{{WRAPPER}} .prelements-heading .title-inner .title span' => 'min-width: {{SIZE}}{{UNIT}}; display: inline-block;',
				],
			]
		);
		$this->add_responsive_control(
			'highlight_height',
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
					'{{WRAPPER}} .prelements-heading .title-inner .title span' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'highlight_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading .title-inner .title span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'highlight_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading .title-inner .title span' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'highlight_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'px', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .prelements-heading .title-inner .title span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'highlight_border',
				'selector' => '{{WRAPPER}} .prelements-heading .title-inner .title span',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings          = $this->get_settings_for_display();
		$layout_style      = $settings[ 'style' ];
		$align             = ! empty( $settings[ 'heading_align' ] ) ? $settings[ 'heading_align' ] : '';
		$draw_line         = ( 'style2' == $layout_style ) ? 'draw-line' : '';
		$animate_based     = 'animate-' . $settings[ 'animate_border_based_on' ];
		$subtextOverlay    = ( $settings[ 'sub_overlay' ] === 'yes' ) ? 'overlay-yes' : '';
		$highlightGradient = ( $settings[ 'highlight_gradient' ] === 'yes' ) ? 'gradient-yes' : '';
		$videoClipping     = ( 'yes' === $settings[ 'video_clipping' ] ) ? 'video-clipping' : '';
		$vSrc              = ! empty( $settings[ 'video_clipping_src' ][ 'url' ] ) ? $settings[ 'video_clipping_src' ][ 'url' ] : '';

		$clsSplitAnim     = '';
		$setDataSplitType = '';
		$dataDuration     = '';
		$dataDelay        = '';
		$staticSplit      = '';

		if ( ! empty( $settings[ 'split_text_animation' ] ) ) {
			if ( $settings[ 'split_text_animation' ] === 'enable' ) {
				$animName = ! empty( $settings[ 'split_text_animation_name' ] ) ? esc_attr( $settings[ 'split_text_animation_name' ] ) : '';
				$animType = ! empty( $settings[ 'split_text_animation_type' ] ) ? esc_attr( $settings[ 'split_text_animation_type' ] ) : 'default';
				$duration = ! empty( $settings[ 'split_text_animation_duration' ] ) ? esc_attr( $settings[ 'split_text_animation_duration' ] ) : '0.5';
				$delay    = ! empty( $settings[ 'split_text_animation_delay' ] ) ? esc_attr( $settings[ 'split_text_animation_delay' ] ) : '0.1';

				$clsSplitAnim     = 'rs-split-text-enable ' . $animName;
				$setDataSplitType = 'data-split-type="' . $animType . '"';
				$dataDuration     = 'data-duration="' . $duration . '"';
				$dataDelay        = 'data-delay="' . $delay . '"';
			}
			// elseif ( $settings['split_text_animation'] === 'static' ) {
			// 	$staticSplit = 'rs-lettering-text style2';
			// }
		}


		$main_title = ( $settings[ 'title' ] )
			? '<' . esc_attr( $settings[ 'title_tag' ] ) . ' class="title ' . esc_attr( $clsSplitAnim ) . ' ' . esc_attr( $staticSplit ) . '" ' .
			  $setDataSplitType . ' ' . $dataDuration . ' ' . $dataDelay . '>' .
			  wp_kses_post( $settings[ 'title' ] ) .
			  '</' . esc_attr( $settings[ 'title_tag' ] ) . '>'
			: '';
		?>

        <div class="prelements-heading <?php echo esc_attr( $settings[ 'style' ] ); ?> <?php echo esc_attr( $align ); ?> <?php echo esc_attr( $draw_line ); ?> <?php echo esc_attr( $animate_based ); ?> <?php echo esc_attr( $highlightGradient ); ?> <?php echo esc_attr( $videoClipping ); ?>">
            <div class="title-inner">
				<?php
				if ( ! empty( $settings[ 'subtitle' ] ) ) { ?>
                    <span class="sub-text <?php echo esc_attr( $subtextOverlay ); ?>">
						<?php if ( $layout_style == 'style1' ) {
							if ( ( 'sub_image' === $settings[ 'sub_img_icon' ] ) && ! empty( $settings[ 'sub_left_image' ][ 'url' ] ) ) { ?>
                                <img src="<?php echo esc_url( $settings[ 'sub_left_image' ][ 'url' ] ); ?>" alt="<?php echo Control_Media::get_image_alt( $settings[ 'sub_left_image' ] ) ?>">
							<?php } else {
								if ( ( 'sub_icon' === $settings[ 'sub_img_icon' ] ) && ! empty( $settings[ 'sub_rs_icon' ][ 'value' ] ) ) {
									\Elementor\Icons_Manager::render_icon(
										$settings[ 'sub_rs_icon' ],
										[ 'aria-hidden' => 'true' ]
									);
								}
							}
						}

						echo $settings[ 'subtitle' ];

						if ( $layout_style == 'style1' ) {
							if ( ( 'sub_image' === $settings[ 'sub_img_icon' ] ) && ! empty( $settings[ 'sub_right_image' ][ 'url' ] ) ) { ?>
                                <img src="<?php echo esc_url( $settings[ 'sub_right_image' ][ 'url' ] ); ?>" alt="<?php echo Control_Media::get_image_alt( $settings[ 'sub_right_image' ] ) ?>">
							<?php } else {
								if ( ( 'sub_icon' === $settings[ 'sub_img_icon' ] ) && ! empty( $settings[ 'sub_rs_icon_right' ][ 'value' ] ) ) {
									\Elementor\Icons_Manager::render_icon(
										$settings[ 'sub_rs_icon_right' ],
										[ 'aria-hidden' => 'true' ]
									);
								}
							}
						}
						?>
					</span>
				<?php }

				// default style
				echo wp_kses_post( $main_title );

				// Call Video
				if ( 'video-clipping' === $videoClipping ) { ?>
                    <video autoplay muted loop preload>
                        <source src="<?php echo esc_url( $vSrc ); ?>"/>
                    </video>
				<?php } ?>
            </div>
			<?php if ( ! empty( $settings[ 'content' ] ) ) { ?>
                <div class="descripti">
					<?php echo wp_kses_post( $settings[ 'content' ] ); ?>
                </div>
			<?php } ?>
        </div>
		<?php
	}
}
