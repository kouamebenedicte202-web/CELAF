<?php

namespace RSAddons\Extensions;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

defined( 'ABSPATH' ) || die();

class Widgets_Extender {

	public function __construct() {
		add_action( 'elementor/element/nested-accordion/section_content_style/after_section_end', [ $this, 'register_acc_controls' ] );
		add_action( 'elementor/element/image-carousel/section_caption/before_section_end', [ $this, 'register_caption_controls' ] );
	}

	public static function register_acc_controls( $element ) {
		$element->start_controls_section(
			'rs_acc_ext_item_style_section',
			[
				'label' => esc_html__( 'Accordion Item', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$element->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'rs_acc_ext_item_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} > .e-n-accordion > .e-n-accordion-item',
			]
		);

		$element->add_responsive_control(
			'rs_acc_ext_item_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} > .e-n-accordion > .e-n-accordion-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$element->start_controls_tabs( 'rs_acc_ext_item_style_tabs' );

		$element->start_controls_tab(
			'rs_acc_ext_item_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);

		$element->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'rs_acc_ext_item_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} > .e-n-accordion > .e-n-accordion-item',
				'exclude'  => [ 'image' ]
			]
		);

		$element->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'rs_acc_ext_item_shadow',
				'selector' => '{{WRAPPER}} > .e-n-accordion > .e-n-accordion-item',
			]
		);

		$element->end_controls_tab();

		$element->start_controls_tab(
			'rs_acc_ext_item_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);

		$element->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'rs_acc_ext_item_hover_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} > .e-n-accordion > .e-n-accordion-item:not([open]):hover',
				'exclude'  => [ 'image' ]
			]
		);

		$element->add_control(
			'rs_acc_ext_item_hover_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} > .e-n-accordion > .e-n-accordion-item:not([open]):hover' => 'border-color: {{VALUE}}',
				],
				'condition' => [
					'rs_acc_ext_item_border_border!' => ''
				]
			]
		);

		$element->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'rs_acc_ext_item_hover_shadow',
				'selector' => '{{WRAPPER}} > .e-n-accordion > .e-n-accordion-item:not([open]):hover',
			]
		);

		$element->end_controls_tab();

		$element->start_controls_tab(
			'rs_acc_ext_item_active_tab',
			[
				'label' => esc_html__( 'Active', 'univet-addons' ),
			]
		);

		$element->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'rs_acc_ext_item_active_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} > .e-n-accordion > .e-n-accordion-item[open]',
				'exclude'  => [ 'image' ]
			]
		);

		$element->add_control(
			'rs_acc_ext_item_active_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} > .e-n-accordion > .e-n-accordion-item[open]' => 'border-color: {{VALUE}}',
				],
				'condition' => [
					'rs_acc_ext_item_border_border!' => ''
				]
			]
		);

		$element->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'rs_acc_ext_item_active_shadow',
				'selector' => '{{WRAPPER}} > .e-n-accordion > .e-n-accordion-item[open]',
			]
		);

		$element->end_controls_tab();

		$element->end_controls_tabs();

		$element->end_controls_section();
	}

	public function register_caption_controls( $element ) {
		$element->add_responsive_control(
			'rs_caption_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .elementor-image-carousel-caption' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator'  => 'before',
			]
		);

		$element->add_control(
			'rs_caption_position_maker',
			[
				'label'        => esc_html__( 'Position', 'univet-addons' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'Default', 'univet-addons' ),
				'label_on'     => esc_html__( 'Custom', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$element->start_popover();

		$element->add_responsive_control(
			'rs_caption_position',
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
					'{{WRAPPER}} .elementor-image-carousel-caption' => 'position: {{VALUE}};',
				],
				'condition' => [
					'rs_caption_position_maker' => 'yes'
				]
			]
		);

		$element->add_responsive_control(
			'rs_caption_p_top',
			[
				'label'      => esc_html__( 'Top', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [ 'min' => - 1000, 'max' => 1000 ],
					'%'  => [ 'min' => - 100, 'max' => 100 ],
				],
				'condition'  => [ 'rs_caption_position' => [ 'absolute', 'relative' ], 'rs_caption_position_maker' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .elementor-image-carousel-caption' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$element->add_responsive_control(
			'rs_caption_p_right',
			[
				'label'      => esc_html__( 'Right', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [ 'min' => - 1000, 'max' => 1000 ],
					'%'  => [ 'min' => - 100, 'max' => 100 ],
				],
				'condition'  => [ 'rs_caption_position' => [ 'absolute', 'relative' ], 'rs_caption_position_maker' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .elementor-image-carousel-caption' => 'right: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$element->add_responsive_control(
			'rs_caption_p_bottom',
			[
				'label'      => esc_html__( 'Bottom', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [ 'min' => - 1000, 'max' => 1000 ],
					'%'  => [ 'min' => - 100, 'max' => 100 ],
				],
				'condition'  => [ 'rs_caption_position' => [ 'absolute', 'relative' ], 'rs_caption_position_maker' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .elementor-image-carousel-caption' => 'bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$element->add_responsive_control(
			'rs_caption_p_left',
			[
				'label'      => esc_html__( 'Left', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [ 'min' => - 1000, 'max' => 1000 ],
					'%'  => [ 'min' => - 100, 'max' => 100 ],
				],
				'condition'  => [ 'rs_caption_position' => [ 'absolute', 'relative' ], 'rs_caption_position_maker' => 'yes' ],
				'selectors'  => [
					'{{WRAPPER}} .elementor-image-carousel-caption' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$element->add_control(
			'rs_caption_number',
			[
				'label'     => esc_html__( 'Z-Index', 'univet-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'step'      => 1,
				'selectors' => [
					'{{WRAPPER}} .elementor-image-carousel-caption' => 'z-index: {{VALUE}};',
				],
				'condition' => [ 'rs_caption_position' => [ 'absolute', 'relative' ], 'rs_caption_position_maker' => 'yes' ],
			]
		);

		$element->end_popover();

		$element->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'rs_caption_bg',
				'types'    => [ 'classic', 'gradient' ],
				'exclude'  => [ 'image' ],
				'selector' => '{{WRAPPER}} .elementor-image-carousel-caption',
			]
		);

		$element->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'rs_caption_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .elementor-image-carousel-caption',
			]
		);

		$element->add_responsive_control(
			'rs_caption_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .elementor-image-carousel-caption' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$element->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'rs_caption_box_shadow',
				'selector' => '{{WRAPPER}} .elementor-image-carousel-caption',
			]
		);

		$element->add_responsive_control(
			'rs_caption_writing_mode',
			[
				'label'       => esc_html__( 'Writing Mode', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => false,
				'options'     => [
					''              => esc_html__( 'Default', 'univet-addons' ),
					'sideways-lr'   => esc_html__( 'Sideways-lr', 'univet-addons' ),
					'sideways-rl'   => esc_html__( 'Sideways-rl', 'univet-addons' ),
					'horizontal-tb' => esc_html__( 'Horizontal-tb', 'univet-addons' ),
					'vertical-rl'   => esc_html__( 'Vertical-rl', 'univet-addons' ),
					'vertical-lr'   => esc_html__( 'Vertical-lr', 'univet-addons' ),
				],
				'selectors'   => [
					'{{WRAPPER}} .elementor-image-carousel-caption' => 'writing-mode: {{VALUE}};',
				],
			]
		);

		$element->add_responsive_control(
			'rs_caption_display',
			[
				'label'     => esc_html__( 'Display', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''      => esc_html__( 'Default', 'univet-addons' ),
					'block' => esc_html__( 'Block', 'univet-addons' ),
					'flex'  => esc_html__( 'Flex', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .elementor-image-carousel-caption' => 'display: {{VALUE}};',
				],
			]
		);

		$element->add_responsive_control(
			'rs_caption_justify_content',
			[
				'label'     => esc_html__( 'Justify Content', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Start', 'univet-addons' ),
						'icon'  => 'eicon-justify-start-h',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'univet-addons' ),
						'icon'  => 'eicon-justify-center-h',
					],
					'flex-end'   => [
						'title' => esc_html__( 'End', 'univet-addons' ),
						'icon'  => 'eicon-justify-end-h',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .elementor-image-carousel-caption' => 'justify-content: {{VALUE}};',
				],
				'condition' => [
					'rs_caption_display' => 'flex'
				]
			]
		);

		$element->add_responsive_control(
			'rs_caption_align_items',
			[
				'label'     => esc_html__( 'Align Items', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Start', 'univet-addons' ),
						'icon'  => 'eicon-align-start-v',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'univet-addons' ),
						'icon'  => 'eicon-align-center-v',
					],
					'flex-end'   => [
						'title' => esc_html__( 'End', 'univet-addons' ),
						'icon'  => 'eicon-align-end-v',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .elementor-image-carousel-caption' => 'align-items: {{VALUE}};',
				],
				'condition' => [
					'rs_caption_display' => 'flex'
				]
			]
		);

		$element->add_control(
			'rs_caption_display_on_hover',
			[
				'label'        => esc_html__( 'Display On Hover', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'caption-on-hover',
				'default'      => 'no',
				'prefix_class' => 'rs-'
			]
		);
	}
}
