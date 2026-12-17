<?php

namespace RSAddons\Widgets;

use Elementor\Control_Media;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Text_Stroke;
use Elementor\Group_Control_Typography;
use RSAddons\Abstracts\Widget_Base;


defined( 'ABSPATH' ) || die();

class Counter extends Widget_Base {

	public function get_title(): string {
		return esc_html__( 'RS Counter', 'univet-addons' );
	}

	public function widget_keywords(): array {
		return [ 'counter' ];
	}

	public function widget_styles(): array {
		return [ 'odometer', 'rs-counter' ];
	}

	public function widget_scripts(): array {
		return [ 'appear', 'odometer' ];
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_counter',
			[
				'label' => esc_html__( 'Counter', 'univet-addons' ),
			]
		);

		$this->add_control(
			'style',
			[
				'label'   => esc_html__( 'Select Counter Style', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'style1',
				'options' => [
					'style1' => esc_html__( 'Style 1', 'univet-addons' ),
					'style2' => esc_html__( 'Style 2', 'univet-addons' ),
				],
			]
		);
		$this->add_control(
			'number',
			[
				'label'     => esc_html__( 'Counter Number', 'univet-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 100,
				'separator' => 'before',
			]
		);
		$this->add_control(
			'format',
			[
				'label'   => esc_html__( 'Format', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => [
					''  => esc_html__( 'Default', 'univet-addons' ),
					'1' => esc_html__( 'Comma Thousand', 'univet-addons' ),
					'2' => esc_html__( 'Comma Thousand + Decimal', 'univet-addons' ),
					'3' => esc_html__( 'Dot Thousand + Comma Decimal', 'univet-addons' ),
					'4' => esc_html__( 'Thin Space Thousand', 'univet-addons' ),
					'5' => esc_html__( 'Plain digits', 'univet-addons' ),
				],
			]
		);
		$this->add_control(
			'suffix',
			[
				'label'       => esc_html__( 'Number Suffix', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Suffix', 'univet-addons' ),
				'separator'   => 'before',
			]

		);
		$this->add_control(
			'prefix',
			[
				'label'       => esc_html__( 'Number Prefix', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => 'Prefix',
				'separator'   => 'before',
			]
		);
		$this->add_control(
			'delay',
			[
				'label'     => esc_html__( 'Animation Delay', 'univet-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'separator' => 'before',
			]
		);
		$this->add_control(
			'title',
			[
				'label'       => esc_html__( 'Counter Title', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Happy Clients', 'univet-addons' ),
				'placeholder' => esc_html__( 'Clients', 'univet-addons' ),
				'separator'   => 'before',
			]

		);
		$this->add_control(
			'title_number',
			[
				'label'       => esc_html__( 'Title Number', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'placeholder' => esc_html__( '01', 'univet-addons' ),
				'separator'   => 'before',
			]

		);
		$this->add_control(
			'icon_type',
			[
				'label'     => esc_html__( 'Select Icon Type', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''      => esc_html( 'Select', 'univet-addons' ),
					'icon'  => esc_html__( 'Icon', 'univet-addons' ),
					'image' => esc_html__( 'Image', 'univet-addons' ),

				],
				'separator' => 'before',
			]
		);
		$this->add_control(
			'selected_icon',
			[
				'label'     => __( 'Icon', 'univet-addons' ),
				'type'      => Controls_Manager::ICONS,
				'condition' => [
					'icon_type' => 'icon',
				],
			]
		);
		$this->add_control(
			'selected_image',
			[
				'label' => esc_html__( 'Choose Image', 'univet-addons' ),
				'type'  => \Elementor\Controls_Manager::MEDIA,

				'condition' => [
					'icon_type' => 'image',
				],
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
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .counter-top-area' => 'text-align: {{VALUE}}'
				],
				'separator' => 'before',
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'box_wrapper_border',
				'selector' => '{{WRAPPER}} .counter-top-area',
			]
		);
		$this->add_responsive_control(
			'box_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .counter-top-area' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'box_border_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .counter-top-area' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'content__align_for_style_two',
			[
				'label'     => esc_html__( 'Horizontal Align', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start'    => [
						'title' => esc_html__( 'Left', 'univet-addons' ),
						'icon'  => 'eicon-align-start-h',
					],
					'center'        => [
						'title' => esc_html__( 'Middle', 'univet-addons' ),
						'icon'  => 'eicon-align-center-h',
					],
					'flex-end'      => [
						'title' => esc_html__( 'Bottom', 'univet-addons' ),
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
				'default'   => 'space-evenly',
				'condition' => [
					'style' => 'style2',
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .counter-top-area.style2 .rs-counter-list' => 'justify-content: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'box_horizontal_align',
			[
				'label'     => esc_html__( 'Box Style', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''             => esc_html__( 'Default', 'univet-addons' ),
					'flex'         => esc_html__( 'Flex', 'univet-addons' ),
					'inline-flex'  => esc_html__( 'Inline Flex', 'univet-addons' ),
					'block'        => esc_html__( 'Block', 'univet-addons' ),
					'inline-block' => esc_html__( 'Inline Block', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .counter-top-area .rs-counter-list .count-text' => 'display: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'box_vertical_align',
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
				'condition' => [
					'box_horizontal_align' => [ 'flex', 'inline-flex' ],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .counter-top-area .rs-counter-list .count-text' => 'align-items: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'box_column_align',
			[
				'label'     => esc_html__( 'Column Direction', 'univet-addons' ),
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
				'condition' => [
					'box_horizontal_align' => [ 'flex', 'inline-flex' ],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .counter-top-area .rs-counter-list .count-text' => 'flex-direction: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();


		$this->start_controls_section(
			'section_box',
			[
				'label' => esc_html__( 'Box Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'counter_box_wrapper_display_style',
			[
				'label'     => esc_html__( 'Wrapper Style (Flex / Block)', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex'  => [
						'title' => esc_html__( 'Flex', 'univet-addons' ),
						'icon'  => 'eicon-post-list',
					],
					'block' => [
						'title' => esc_html__( 'Block', 'univet-addons' ),
						'icon'  => 'eicon-posts-grid',
					],
				],
				'toggle'    => true,
				'default'   => 'flex',
				'selectors' => [
					'{{WRAPPER}} .counter-top-area .rs-counter-list' => 'display: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'counter_box_img_wrapper_v_align',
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
				'condition' => [
					'counter_box_wrapper_display_style' => 'flex'
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .counter-top-area .rs-counter-list' => 'align-items: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'counter_box_img_wrapper_column_align',
			[
				'label'     => esc_html__( 'Column Direction', 'univet-addons' ),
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
				'condition' => [
					'counter_box_wrapper_display_style' => 'flex'
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .counter-top-area .rs-counter-list' => 'flex-direction: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'box_spacing',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .counter-top-area' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'box_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .counter-top-area' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs(
			'box_tabs'
		);

		$this->start_controls_tab(
			'box_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'textdomain' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'box_background',
				'label'    => esc_html__( 'Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .counter-top-area',
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'box_border',
				'selector' => '{{WRAPPER}} .counter-top-area',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'box_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'textdomain' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'box_hover_background',
				'label'    => esc_html__( 'Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .counter-top-area:hover',
			]
		);
		$this->add_control(
			'box_hover_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .counter-top-area:hover' => 'border-color: {{VALUE}};',

				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();


		$this->add_responsive_control(
			'box_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .counter-top-area' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);


		$this->end_controls_section();


		$this->start_controls_section(
			'section_number',
			[
				'label' => esc_html__( 'Number', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'number_align',
			[
				'label'     => esc_html__( 'Wrapper Alignment', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Left', 'univet-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'univet-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'flex-end'   => [
						'title' => esc_html__( 'Right', 'univet-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .count-number' => 'justify-content: {{VALUE}}'
				],
			]
		);
		$this->add_responsive_control(
			'number_area_min_width',
			[
				'label'      => esc_html__( 'Number Area Min Width', 'univet-addons' ),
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
					'{{WRAPPER}} .count-number' => 'min-width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'digit_align',
			[
				'label'     => esc_html__( 'Digit Align', 'univet-addons' ),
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
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .counter-top-area .odometer .odometer-inside *' => 'text-align: {{VALUE}} !important;'
				],
			]
		);
		$this->add_responsive_control(
			'number_digit_width',
			[
				'label'      => esc_html__( 'Digit Min Width', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-counter .odometer-digit' => 'min-width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'number_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .counter-top-area .rs-counter-list .count-text .count-number .rs-counter' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'number_hover_color',
			[
				'label'     => esc_html__( 'Hover Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .counter-top-area:hover .count-number span' => 'color: {{VALUE}};',

				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'name'     => 'typography_number',
				'selector' => '{{WRAPPER}} .counter-top-area .rs-counter-list .count-text .count-number .rs-counter'
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'     => 'number_stroke',
				'selector' => '{{WRAPPER}} .count-number .rs-counter',
			]
		);
		$this->add_responsive_control(
			'number_top_spacing',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .count-number .rs-counter' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'number_style_five_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .counter .count-number span.rs-counter' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'prefix_color',
			[
				'label'     => esc_html__( 'Prefix Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .count-number span.prefix' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'label'    => esc_html__( 'Prefix Typographyy', 'univet-addons' ),
				'name'     => 'typography_prefix',
				'selector' => '{{WRAPPER}} .count-number span.prefix',
			]
		);
		$this->add_control(
			'sufix_color',
			[
				'label'     => esc_html__( 'Suffix Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .count-number span.suffix, {{WRAPPER}} .counter .count-number span.plusss' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'label'    => esc_html__( 'Suffix Typography', 'univet-addons' ),
				'name'     => 'typography_suffix',
				'selector' => '{{WRAPPER}} .count-number span.suffix, {{WRAPPER}} .counter .count-number span.plusss',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name'     => 'pefix_color',
				'selector' => '{{WRAPPER}} .count-number span.prefix',
			]
		);
		$this->add_responsive_control(
			'prefix_number_position',
			[
				'label'      => esc_html__( 'Prefix & Suffix Top/Bottom Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
					'px' => [
						'min' => - 100,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-counter-list .count-number span.prefix, {{WRAPPER}} .counter .count-number span.plusss' => 'bottom: {{SIZE}}{{UNIT}}; position: relative;',
				],
			]
		);
		$this->add_responsive_control(
			'prefix_number_horizontal_position',
			[
				'label'      => esc_html__( 'Prefix & Suffix Left/Right Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
					'px' => [
						'min' => - 100,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-counter-list .count-number span.prefix, {{WRAPPER}} .counter .count-number span.plusss' => 'left: {{SIZE}}{{UNIT}}; position: relative;',
				],
			]
		);

		$this->add_control(
			'clip_yes_no',
			[
				'label'   => esc_html__( 'clip Background Enable/Disable', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'disable',
				'options' => [
					'enable'  => esc_html__( 'Enable', 'univet-addons' ),
					'disable' => esc_html__( 'Disable', 'univet-addons' ),
				],
			]
		);
		$this->add_control(
			'item_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .counter-top-area' => 'background: {{VALUE}};',
				],
				'condition' => [
					'clip_yes_no' => 'enable'
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'      => 'content_wrapper_border',
				'selector'  => '{{WRAPPER}} .counter-top-area.style2 .count-text',
				'condition' => [
					'style' => 'style2',
				]
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'border',
				'selector' => '{{WRAPPER}} .counter-top-area .rs-counter-list .count-text .count-number',
			]
		);
		$this->add_responsive_control(
			'Count_top_spacing',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .counter-top-area .rs-counter-list .count-text .count-number' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_title',
			[
				'label' => esc_html__( 'Title', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .count-text .title, {{WRAPPER}} .counter h3' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'title_hover_color',
			[
				'label'     => esc_html__( 'Hover Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .counter-top-area:hover .count-text .title,{{WRAPPER}} {{WRAPPER}} .counter h3:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'typography_title',
				'selector' => '{{WRAPPER}} .count-text .title, {{WRAPPER}} .counter h3',
			]
		);
		$this->add_responsive_control(
			'title_margin',
			[
				'label'      => esc_html__( 'Title Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .count-text .title, {{WRAPPER}} .counter h3' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'title_padding',
			[
				'label'      => esc_html__( 'Title Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .count-text .title, {{WRAPPER}} .counter h3' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'title_border',
				'selector' => '{{WRAPPER}} .count-text .title',
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_title_number',
			[
				'label' => esc_html__( 'Title Number', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'name'     => 'title_number_typography',
				'selector' => '{{WRAPPER}} .count-text .number-text',
			]
		);
		$this->add_control(
			'title_number_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .count-text .number-text' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'title_number_hover_color',
			[
				'label'     => esc_html__( 'Hover Color', 'univet-addons' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .counter-top-area:hover .count-text .number-text' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'title_number_background',
			[
				'label'     => esc_html__( 'Bg Color', 'univet-addons' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .count-text .number-text' => 'background: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'title_number_background_hover',
			[
				'label'     => esc_html__( 'Bg Hover Color', 'univet-addons' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .counter-top-area:hover .count-text .number-text' => 'background: {{VALUE}}',
				],
			]
		);
		$this->add_responsive_control(
			'title_number_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .count-text .number-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'title_number_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .count-text .number-text' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		// Title Number Position Maker Start
		$this->add_control(
			'title_number_position_maker',
			[
				'label'        => esc_html__( 'Position Maker', 'univet-addons' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'Default', 'univet-addons' ),
				'label_on'     => esc_html__( 'Custom', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
			]
		);

		$this->start_popover();
		$this->add_responsive_control(
			'title_number_position',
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
					'{{WRAPPER}} .count-text .number-text' => 'position: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'title_number_p_top',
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
					'title_number_position' => [ 'absolute', 'relative' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .count-text .number-text' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'title_number_p_right',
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
					'title_number_position' => [ 'absolute', 'relative' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .count-text .number-text' => 'right: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'title_number_p_bottom',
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
					'title_number_position' => [ 'absolute', 'relative' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .count-text .number-text' => 'bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'title_number_p_left',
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
					'title_number_position' => [ 'absolute', 'relative' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .count-text .number-text' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->end_popover();
		// Title Number Position Maker End

		$this->end_controls_section();

		$this->start_controls_section(
			'section_icon',
			[
				'label' => esc_html__( 'Icon/Image', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'icon_align',
			[
				'label'   => esc_html__( 'Alignment', 'univet-addons' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => [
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
			]
		);
		$this->add_responsive_control(
			'icon_alignment_position',
			[
				'label'   => esc_html__( 'Icon Align Position', 'univet-addons' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => [
					'flex-start' => [
						'title' => esc_html__( 'Top', 'univet-addons' ),
						'icon'  => 'eicon-align-start-h',
					],
					'center'     => [
						'title' => esc_html__( 'Middle', 'univet-addons' ),
						'icon'  => 'eicon-align-center-h',
					],
					'flex-end'   => [
						'title' => esc_html__( 'Bottom', 'univet-addons' ),
						'icon'  => 'eicon-align-end-h',
					],

				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'label'     => esc_html__( 'Typography', 'univet-addons' ),
				'name'      => 'typography_icon',
				'selector'  => '{{WRAPPER}} .counter-icon i, {{WRAPPER}} .counter .counter-icon',
				'condition' => [
					'icon_type' => 'icon',
				],
			]
		);
		$this->add_control(
			'icon_color',
			[
				'label'     => esc_html__( 'Icon Color', 'textdomain' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-counter-list .counter-icon svg path' => 'fill: {{VALUE}}',
				],
			]
		);
		$this->add_responsive_control(
			'icon_width',
			[
				'label'      => esc_html__( 'Icon/Image Part Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [
						'min' => 1,
						'max' => 400,
					],
					'%'  => [
						'min' => 1,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .counter-icon'          => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .counter-icon svg'      => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .counter .counter-icon' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_height',
			[
				'label'      => esc_html__( 'Icon/Image Part Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 1,
						'max' => 400,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .counter-icon'          => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .counter-icon svg'      => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .counter .counter-icon' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_line_height',
			[
				'label'      => esc_html__( 'Icon/Image Part Line Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [
						'min' => 1,
						'max' => 400,
					],
					'%'  => [
						'min' => 1,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .counter-icon, {{WRAPPER}} .counter-icon i' => 'line-height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .counter .counter-icon'                     => 'line-height: {{SIZE}}{{UNIT}};',
				],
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
						'min' => 1,
						'max' => 400,
					],
					'%'  => [
						'min' => 1,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .counter-icon img, {{WRAPPER}} .counter .counter-icon img' => 'width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'icon_type' => 'image'
				],
			]
		);
		$this->add_responsive_control(
			'image_height',
			[
				'label'      => esc_html__( 'Image Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 1,
						'max' => 400,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .counter-icon img, {{WRAPPER}} .counter .counter-icon img' => 'height: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'icon_type' => 'image'
				],
			]
		);
		$this->add_responsive_control(
			'image_vertical_position',
			[
				'label'      => esc_html__( 'Image Vertical Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
					'px' => [
						'min' => - 100,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .counter-icon img' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'image_horizontal_position',
			[
				'label'      => esc_html__( 'Image Horizontal Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
					'px' => [
						'min' => - 100,
						'max' => 500,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .counter-icon img' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_padding',
			[
				'label'      => esc_html__( 'Icon Part Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .counter-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_margin',
			[
				'label'      => esc_html__( 'Icon Part Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .counter-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_wrapper_margin_style_five',
			[
				'label'      => esc_html__( 'Icon/Image Wrapper Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-counter-list .counter-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon__margin_style_five',
			[
				'label'      => esc_html__( 'Icon/Image Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-counter-list .counter-icon > * ' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'icon_part_bg_for_style_five',
				'label'    => esc_html__( 'Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .counter .counter-icon',
			]
		);
		$this->add_control(
			'icon_part_border_radius_for_style_five',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .counter .counter-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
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
		$id       = 'id-' . $this->get_id();
		$number   = ! empty( $settings[ 'number' ] ) ? $settings[ 'number' ] : 100;
		$delay    = ! empty( $settings[ 'delay' ] ) ? $settings[ 'delay' ] : 0;

		$this->add_inline_editing_attributes( 'suffix', 'basic' );
		$this->add_render_attribute( 'suffix', 'class', 'suffix' );

		$this->add_render_attribute( 'number', [
			'class' => [
				$id,
				'rs-counter',
				'odometer'
			]
		] );

		$this->add_inline_editing_attributes( 'prefix', 'basic' );
		$this->add_render_attribute( 'prefix', 'class', 'prefix' );

		$this->add_inline_editing_attributes( 'title', 'basic' );
		$this->add_render_attribute( 'title', 'class', 'title' );

		switch ( $settings[ 'format' ] ) {
			case '1':
				$format = '(,ddd)';
				break;

			case '2':
				$format = '(,ddd).dd';
				break;

			case '3':
				$format = '(.ddd),dd';
				break;

			case '4':
				$format = '( ddd),dd';
				break;

			case '5':
				$format = 'd';
				break;

			default:
				$format = '';
		}

		?>
		<?php if ( "style1" == $settings[ 'style' ] || "style2" ) { ?>
            <div class="counter-top-area">
                <div class="rs-counter-list">
					<?php if ( ! empty( $settings[ 'selected_icon' ] ) || ! empty( $settings[ 'selected_image' ][ 'url' ] ) ) { ?>
                        <div class="counter-icon">
							<?php if ( ! empty( $settings[ 'selected_icon' ] ) ) : ?>
								<?php \Elementor\Icons_Manager::render_icon( $settings[ 'selected_icon' ], [ 'aria-hidden' => 'true' ] ); ?>
							<?php endif; ?>
							<?php if ( ! empty( $settings[ 'selected_image' ] ) ) : ?>
                                <img src="<?php echo esc_url( $settings[ 'selected_image' ][ 'url' ] ); ?>" alt="<?php echo esc_attr( Control_Media::get_image_alt( $settings[ 'selected_image' ] ) ); ?>"/>
							<?php endif; ?>
                        </div>
					<?php } ?>
                    <div class="count-text">
                        <div class="count-number">
							<?php if ( $settings[ 'suffix' ] ) : ?><span <?php echo esc_attr( $this->print_render_attribute_string( 'suffix' ) ); ?>><?php echo esc_html( $settings[ 'suffix' ] ); ?></span><?php endif; ?>
                            <span <?php echo esc_attr( $this->print_render_attribute_string( 'number' ) ); ?>><?php echo esc_html( $number ); ?></span>
							<?php
							if ( $settings[ 'prefix' ] ) : ?>
                                <span <?php echo esc_attr( $this->print_render_attribute_string( 'prefix' ) ); ?>>
									<?php echo esc_html( $settings[ 'prefix' ] ); ?>
								</span>
							<?php endif; ?>
                        </div>
						<?php if ( ! empty( $settings[ 'title' ] ) ) : ?>
                            <span <?php echo esc_attr( $this->print_render_attribute_string( 'title' ) ); ?>><?php echo wp_kses_post( $settings[ 'title' ] ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $settings[ 'title_number' ] ) ) : ?>
                            <span class="number-text"><?php echo wp_kses_post( $settings[ 'title_number' ] ); ?></span>
						<?php endif; ?>
                    </div>
                </div>
            </div>
		<?php } ?>
        <script>
            window.odometerOptions = {
                selector: '.odometer.<?php echo esc_attr( $id ) ?>',
                format: '<?php echo esc_js( $format ); ?>'
            };
            jQuery(document).ready(function ($) {
                var delay = <?php echo esc_js( $delay ); ?>;
                var number = <?php echo esc_js( $number ); ?>;
                var format = "<?php echo esc_js( $format ); ?>";
                setTimeout(function () {
                    $(".odometer.<?php echo esc_attr( $id ) ?>").each(function () {
                        var countNumber = number;
                        countNumber = countNumber.toString();
                        var digits = countNumber.length;
                        var zeros = "0".repeat(digits);
                        $(this).html(zeros);

                        this.od = new Odometer({
                            el: this,
                            value: parseInt(zeros),
                            format: format,
                            theme: 'default'
                        });
                    });

                    $('.odometer.<?php echo esc_attr( $id ) ?>').appear(function () {
                        $(this).each(function () {
                            this.od.update(number);
                        });
                    });
                }, delay);
            });
        </script>
		<?php
	}
}