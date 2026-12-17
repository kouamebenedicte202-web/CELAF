<?php

namespace RSAddons\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use RSAddons\Abstracts\Widget_Base;

defined( 'ABSPATH' ) || die();

class Social_Icons extends Widget_Base {

	public function get_title(): string {
		return esc_html__( 'RS Social Icons', 'univet-addons' );
	}

	public function widget_keywords(): array {
		return [ 'social', 'network' ];
	}

	public function widget_styles(): array {
		return [ 'rs-social-icons' ];
	}

	protected function register_controls(): void {
		// Content Start
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Social Icons', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'social_style',
			[
				'label'   => esc_html__( 'Social Style', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'style1',
				'options' => [
					'style1' => esc_html__( 'Style 1', 'univet-addons' ),
				],
			]
		);
		$this->add_control(
			'show_social_icons',
			[
				'label'        => esc_html__( 'Show Icons', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);
		$this->add_control(
			'show_social_texts',
			[
				'label'        => esc_html__( 'Show Social Texts', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'social_icon',
			[
				'label'   => __( 'Icon', 'univet-addons' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [
					'value'   => 'fab fa-facebook-f',
					'library' => 'brand',
				],
			]
		);
		$repeater->add_control(
			'social_text',
			[
				'label'       => esc_html__( 'Social Text', 'rs-addon' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [
					'active' => true,
				],
				'default'     => esc_html__( 'Facebook', 'rs-addon' ),
				'label_block' => true,
			]
		);
		$repeater->add_control(
			'social_link',
			[
				'label'       => esc_html__( 'Link', 'univet-addons' ),
				'type'        => Controls_Manager::URL,
				'label_block' => true,
				'default'     => [
					'url' => '#'
				],
				'placeholder' => esc_html__( '#', 'univet-addons' ),
			]
		);
		$this->add_control(
			'social_list',
			[
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'show_label'  => false,
				'separator'   => 'before',
				'default'     => [
					[
						'social_icon' => [
							'value'   => 'fab fa-facebook-f',
							'library' => 'brand',
						],
						'social_link' => [
							'url' => '#',
						],
						'social_text' => 'Facebook',
					],
					[
						'social_icon' => [
							'value'   => 'fab fa-instagram',
							'library' => 'brand',
						],
						'social_link' => [
							'url' => '#',
						],
						'social_text' => 'Instagram',
					],
					[
						'social_icon' => [
							'value'   => 'fab fa-linkedin-in',
							'library' => 'brand',
						],
						'social_link' => [
							'url' => '#',
						],
						'social_text' => 'Linkedin',
					],
					[
						'social_icon' => [
							'value'   => 'fab fa-pinterest-p',
							'library' => 'brand',
						],
						'social_link' => [
							'url' => '#',
						],
						'social_text' => 'Pinterest',
					],
				],
				'title_field' => '{{{ social_text }}}',
			]
		);
		$this->end_controls_section();
		// Content End

		// Wrapper Style Start
		$this->start_controls_section(
			'section_wrapper_style',
			[
				'label' => esc_html__( 'Wrapper Control', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'wrapper_flex_v_align',
			[
				'label'     => esc_html__( 'Vertical Align', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Top', 'univet-addons' ),
						'icon'  => 'eicon-align-start-v',
					],
					'center'     => [
						'title' => esc_html__( 'Middle', 'univet-addons' ),
						'icon'  => 'eicon-align-center-v',
					],
					'flex-end'   => [
						'title' => esc_html__( 'Bottom', 'univet-addons' ),
						'icon'  => 'eicon-align-end-v',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper' => 'align-items: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'wrapper_flex_h_align',
			[
				'label'     => esc_html__( 'Horizontal Align', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start'    => [
						'title' => esc_html__( 'Start', 'univet-addons' ),
						'icon'  => 'eicon-align-start-h',
					],
					'center'        => [
						'title' => esc_html__( 'Center', 'univet-addons' ),
						'icon'  => 'eicon-align-center-h',
					],
					'flex-end'      => [
						'title' => esc_html__( 'End', 'univet-addons' ),
						'icon'  => 'eicon-align-end-h',
					],
					'space-between' => [
						'title' => esc_html__( 'Space Between', 'univet-addons' ),
						'icon'  => 'eicon-justify-space-between-h',
					],
					'space-evenly'  => [
						'title' => esc_html__( 'Space Evenly', 'univet-addons' ),
						'icon'  => 'eicon-justify-space-evenly-h',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper' => 'justify-content: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'wrapper_flex_dir',
			[
				'label'     => esc_html__( 'Direction', 'univet-addons' ),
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
				'selectors' => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper' => 'flex-direction: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'services_flex_wrap',
			[
				'label'     => esc_html__( 'Flex Wrap', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'wrap'   => [
						'title' => esc_html__( 'Wrap', 'univet-addons' ),
						'icon'  => 'eicon-wrap',
					],
					'nowrap' => [
						'title' => esc_html__( 'No Wrap', 'univet-addons' ),
						'icon'  => 'eicon-nowrap',
					]
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper' => 'flex-wrap: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'wrapper_flex_gap',
			[
				'label'      => esc_html__( 'Gap', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '%', 'px' ],
				'show_label' => true,
				'selectors'  => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper' => 'gap: {{SIZE}}{{UNIT}};',
				]
			]
		);

		$this->add_control(
			'text_and_icon_wrapper_heading',
			[
				'label'     => esc_html__( 'Text & Icon Wrapper', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
				'condition' => [
					'show_social_icons' => 'yes',
					'show_social_texts' => 'yes',
				]
			]
		);
		$this->add_responsive_control(
			'text_and_icon_wrapper_flex_v_align',
			[
				'label'     => esc_html__( 'Vertical Align', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Top', 'univet-addons' ),
						'icon'  => 'eicon-align-start-v',
					],
					'center'     => [
						'title' => esc_html__( 'Middle', 'univet-addons' ),
						'icon'  => 'eicon-align-center-v',
					],
					'flex-end'   => [
						'title' => esc_html__( 'Bottom', 'univet-addons' ),
						'icon'  => 'eicon-align-end-v',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a' => 'align-items: {{VALUE}};',
				],
				'condition' => [
					'show_social_icons' => 'yes',
					'show_social_texts' => 'yes',
				]
			]
		);
		$this->add_responsive_control(
			'text_and_icon_wrapper_flex_h_align',
			[
				'label'     => esc_html__( 'Horizontal Align', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start'    => [
						'title' => esc_html__( 'Start', 'univet-addons' ),
						'icon'  => 'eicon-align-start-h',
					],
					'center'        => [
						'title' => esc_html__( 'Center', 'univet-addons' ),
						'icon'  => 'eicon-align-center-h',
					],
					'flex-end'      => [
						'title' => esc_html__( 'End', 'univet-addons' ),
						'icon'  => 'eicon-align-end-h',
					],
					'space-between' => [
						'title' => esc_html__( 'Space Between', 'univet-addons' ),
						'icon'  => 'eicon-justify-space-between-h',
					],
					'space-evenly'  => [
						'title' => esc_html__( 'Space Evenly', 'univet-addons' ),
						'icon'  => 'eicon-justify-space-evenly-h',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a' => 'justify-content: {{VALUE}};',
				],
				'condition' => [
					'show_social_icons' => 'yes',
					'show_social_texts' => 'yes',
				]
			]
		);
		$this->add_responsive_control(
			'text_and_icon_wrapper_flex_dir',
			[
				'label'     => esc_html__( 'Direction', 'univet-addons' ),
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
				'selectors' => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a' => 'flex-direction: {{VALUE}};',
				],
				'condition' => [
					'show_social_icons' => 'yes',
					'show_social_texts' => 'yes',
				]
			]
		);
		$this->add_responsive_control(
			'text_and_icon_wrapper_flex_wrap',
			[
				'label'     => esc_html__( 'Flex Wrap', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'wrap'   => [
						'title' => esc_html__( 'Wrap', 'univet-addons' ),
						'icon'  => 'eicon-wrap',
					],
					'nowrap' => [
						'title' => esc_html__( 'No Wrap', 'univet-addons' ),
						'icon'  => 'eicon-nowrap',
					]
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a' => 'flex-wrap: {{VALUE}};',
				],
				'condition' => [
					'show_social_icons' => 'yes',
					'show_social_texts' => 'yes',
				]
			]
		);
		$this->add_responsive_control(
			'text_and_icon_wrapper_flex_gap',
			[
				'label'      => esc_html__( 'Gap', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '%', 'px' ],
				'show_label' => true,
				'selectors'  => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a' => 'gap: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'show_social_icons' => 'yes',
					'show_social_texts' => 'yes',
				]
			]
		);
		$this->add_responsive_control(
			'text_and_icon_wrapper_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'  => [
					'show_social_icons' => 'yes',
					'show_social_texts' => 'yes',
				]
			]
		);
		$this->add_responsive_control(
			'text_and_icon_wrapper_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'  => [
					'show_social_icons' => 'yes',
					'show_social_texts' => 'yes',
				]
			]
		);
		$this->add_responsive_control(
			'text_and_icon_wrapper_min_width',
			[
				'label'      => esc_html__( 'Min Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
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
					'{{WRAPPER}} .rs-social-menu .social-wrapper a' => 'min-width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'show_social_icons' => 'yes',
					'show_social_texts' => 'yes',
				]
			]
		);
		$this->start_controls_tabs(
			'text_and_icon_wrapper_style_tabs',
			[
				'condition' => [
					'show_social_icons' => 'yes',
					'show_social_texts' => 'yes',
				]
			]
		);
		$this->start_controls_tab(
			'text_and_icon_wrapper_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'text_and_icon_wrapper_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-social-menu .social-wrapper a',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'text_and_icon_wrapper_border',
				'selector' => '{{WRAPPER}} .rs-social-menu .social-wrapper a',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'text_and_icon_wrapper_box_shadow',
				'selector' => '{{WRAPPER}} .rs-social-menu .social-wrapper a',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'text_and_icon_wrapper_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'text_and_icon_wrapper_background_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-social-menu .social-wrapper a:hover',
			]
		);
		$this->add_control(
			'text_and_icon_wrapper_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a:hover' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'text_and_icon_wrapper_box_shadow_hover',
				'selector' => '{{WRAPPER}} .rs-social-menu .social-wrapper a:hover',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		// Wrapper Style End

		// Icon Style Start
		$this->start_controls_section(
			'section_icon_style',
			[
				'label'     => esc_html__( 'Icon Control', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_social_icons' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'icon_font_size',
			[
				'label'      => esc_html__( 'Icon Size', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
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
					'{{WRAPPER}} .rs-social-menu .social-wrapper a .icon-wrapper svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .rs-social-menu .social-wrapper a .icon-wrapper i'   => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_wrapper_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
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
					'{{WRAPPER}} .rs-social-menu .social-wrapper a .icon-wrapper' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_wrapper_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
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
					'{{WRAPPER}} .rs-social-menu .social-wrapper a .icon-wrapper' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_wrapper_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a .icon-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_wrapper_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a .icon-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->start_controls_tabs(
			'icon_wrapper_style_tabs',
		);
		$this->start_controls_tab(
			'icon_wrapper_style_normal_tab',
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
					'{{WRAPPER}} .rs-social-menu .social-wrapper a .icon-wrapper i'        => 'color: {{VALUE}}',
					'{{WRAPPER}} .rs-social-menu .social-wrapper a .icon-wrapper svg path' => 'fill: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'icon_wrapper_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-social-menu .social-wrapper a .icon-wrapper',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'icon_wrapper_border',
				'selector' => '{{WRAPPER}} .rs-social-menu .social-wrapper a .icon-wrapper',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'icon_wrapper_box_shadow',
				'selector' => '{{WRAPPER}} .rs-social-menu .social-wrapper a .icon-wrapper',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'icon_wrapper_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_control(
			'icon_color_hover',
			[
				'label'     => esc_html__( 'Icon Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a:hover .icon-wrapper i'        => 'color: {{VALUE}}',
					'{{WRAPPER}} .rs-social-menu .social-wrapper a:hover .icon-wrapper svg path' => 'fill: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'icon_wrapper_background_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-social-menu .social-wrapper a:hover .icon-wrapper',
			]
		);
		$this->add_control(
			'icon_wrapper_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a:hover .icon-wrapper' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'icon_wrapper_box_shadow_hover',
				'selector' => '{{WRAPPER}} .rs-social-menu .social-wrapper a:hover .icon-wrapper',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		// Icon Style End

		// Social Text Style Start
		$this->start_controls_section(
			'section_social_text_style',
			[
				'label'     => esc_html__( 'Text Control', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_social_texts' => 'yes'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'social_text_typography',
				'selector' => '{{WRAPPER}} .rs-social-menu .social-wrapper a .text-wrapper',
			]
		);
		$this->add_responsive_control(
			'social_text_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a .text-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'social_text_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a .text-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->start_controls_tabs(
			'social_text_style_tabs',
		);
		$this->start_controls_tab(
			'social_text_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_control(
			'social_text_color',
			[
				'label'     => esc_html__( 'Text Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a .text-wrapper' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'social_text_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-social-menu .social-wrapper a .text-wrapper',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'social_text_border',
				'selector' => '{{WRAPPER}} .rs-social-menu .social-wrapper a .text-wrapper',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'social_text_box_shadow',
				'selector' => '{{WRAPPER}} .rs-social-menu .social-wrapper a .text-wrapper',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'social_text_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_control(
			'social_text_color_hover',
			[
				'label'     => esc_html__( 'Icon Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a:hover .text-wrapper' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'social_text_background_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-social-menu .social-wrapper a:hover .text-wrapper',
			]
		);
		$this->add_control(
			'social_text_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-social-menu .social-wrapper a:hover .text-wrapper' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'social_text_box_shadow_hover',
				'selector' => '{{WRAPPER}} .rs-social-menu .social-wrapper a:hover .text-wrapper',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		// Social Text Style End
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		if ( empty( $settings[ 'social_list' ] ) ) {
			return;
		}
		?>
        <div class="rs-social-menu <?php echo esc_attr( $settings[ 'social_style' ] ); ?>">
            <div class="social-wrapper">
				<?php foreach ( $settings[ 'social_list' ] as $index => $item ) :
					$target = ! empty( $item[ 'social_link' ][ 'is_external' ] ) ? 'target=_blank' : '';
					$link = ! empty( $item[ 'social_link' ][ 'url' ] ) ? $item[ 'social_link' ][ 'url' ] : '';
					$social_text = $item[ 'social_text' ];
					?>
                    <a href="<?php echo esc_url( $link ); ?>" <?php echo esc_attr( $target ); ?>>
						<?php if ( ( $settings[ 'show_social_icons' ] === 'yes' ) && ! empty( $item[ 'social_icon' ][ 'value' ] ) ) { ?>
                            <div class="icon-wrapper">
								<?php Icons_Manager::render_icon( $item[ 'social_icon' ], [ 'aria-hidden' => 'true' ] ); ?>
                            </div>
						<?php }
						if ( ( $settings[ 'show_social_texts' ] === 'yes' ) && ! empty( $social_text ) ) { ?>
                            <span class="text-wrapper"><?php echo esc_html( $social_text ); ?></span>
						<?php } ?>
                    </a>
				<?php endforeach; ?>
            </div>
        </div>
	<?php }
}