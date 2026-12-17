<?php

namespace RSAddons\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use RSAddons\Abstracts\Widget_Base;

defined( 'ABSPATH' ) || die();

class Iconbox extends Widget_Base {

	public function get_title(): string {
		return esc_html__( 'RS Icon Box', 'univet-addons' );
	}

	public function widget_keywords(): array {
		return [ 'icon', 'box', 'icon box' ];
	}

	public function widget_styles(): array {
		return [ 'rs-iconbox' ];
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_services',
			[
				'label' => esc_html__( 'Icon Box Global', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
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
					'{{WRAPPER}} .rs-iconbox-area .box-inner' => 'text-align: {{VALUE}}'
				],
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'markup_box_vertical_align',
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
					'{{WRAPPER}} .rs-iconbox-area .box-inner' => 'align-items: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'markup_flex_box_h_align',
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

				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner' => 'justify-content: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'markup_box_column_align',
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
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner' => 'flex-direction: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'markup_box_flex_wrap',
			[
				'label'     => esc_html__( 'Flex Wrap', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'nowrap' => [
						'title' => esc_html__( 'No Wrap', 'univet-addons' ),
						'icon'  => 'eicon-nowrap',
					],
					'wrap'   => [
						'title' => esc_html__( 'Wrap', 'univet-addons' ),
						'icon'  => 'eicon-wrap',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner' => 'flex-wrap: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'markup_box_gap_between',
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
					'{{WRAPPER}} .rs-iconbox-area .box-inner' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'link_enable',
			[
				'label'        => esc_html__( 'Link Enable?', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before'
			]
		);
		$this->add_control(
			'card_link',
			[
				'label'     => esc_html__( 'Link', 'univet-addons' ),
				'type'      => Controls_Manager::URL,
				'dynamic'   => [
					'active' => true,
				],
				'condition' => [
					'link_enable' => 'yes'
				]
			]
		);
		$this->add_control(
			'menu_mode',
			[
				'label'        => esc_html__( 'Menu Mode?', 'univet-addons' ),
				'description'  => esc_html__( 'Enable this option to automatically add an active class when the link matches with current page URL.', 'univet-addons' ),
				'classes'      => 'rs-control-desc',
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'condition'    => [
					'link_enable' => 'yes'
				]
			]
		);

		$this->end_controls_section();

		// Icon Content Start
		$this->start_controls_section(
			'section_icon',
			[
				'label' => esc_html__( 'Icon / Image', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'icon_type',
			[
				'label'     => esc_html__( 'Select Icon Type', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'icon',
				'options'   => [
					'icon'  => esc_html__( 'Icon', 'univet-addons' ),
					'image' => esc_html__( 'Image', 'univet-addons' ),

				],
				'separator' => 'before',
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
				'label' => esc_html__( 'Choose Image', 'univet-addons' ),
				'type'  => Controls_Manager::MEDIA,

				'condition' => [
					'icon_type' => 'image',
				],
				'separator' => 'before',
			]
		);
		$this->end_controls_section();
		// Icon Content End

		// Title Desc Content Start
		$this->start_controls_section(
			'section_title',
			[
				'label' => esc_html__( 'Title & Description', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'title',
			[
				'label'       => esc_html__( 'Box Title', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => 'Box Title',
				'placeholder' => esc_html__( 'Box Title', 'univet-addons' ),
				'separator'   => 'before',
			]
		);
		$this->add_control(
			'title_tag',
			[
				'label'       => esc_html__( 'Title HTML Tag', 'univet-addons' ),
				'type'        => Controls_Manager::CHOOSE,
				'options'     => [
					'h1'  => [
						'title' => esc_html__( 'H1', 'univet-addons' ),
						'icon'  => 'eicon-editor-h1'
					],
					'h2'  => [
						'title' => esc_html__( 'H2', 'univet-addons' ),
						'icon'  => 'eicon-editor-h2'
					],
					'h3'  => [
						'title' => esc_html__( 'H3', 'univet-addons' ),
						'icon'  => 'eicon-editor-h3'
					],
					'h4'  => [
						'title' => esc_html__( 'H4', 'univet-addons' ),
						'icon'  => 'eicon-editor-h4'
					],
					'h5'  => [
						'title' => esc_html__( 'H5', 'univet-addons' ),
						'icon'  => 'eicon-editor-h5'
					],
					'h6'  => [
						'title' => esc_html__( 'H6', 'univet-addons' ),
						'icon'  => 'eicon-editor-h6'
					],
					'p'   => [
						'title' => esc_html__( 'P', 'univet-addons' ),
						'icon'  => 'eicon-editor-paragraph'
					],
					'div' => [
						'title' => esc_html__( 'DIV', 'univet-addons' ),
						'icon'  => 'eicon-editor-code'
					],
				],
				'default'     => 'h2',
				'label_block' => true,
				'toggle'      => false,
			]
		);
		$this->add_control(
			'text',
			[
				'label'     => esc_html__( 'Box Text', 'univet-addons' ),
				'type'      => Controls_Manager::TEXTAREA,
				'default'   => 'Box Text',
				'separator' => 'before',
			]
		);
		$this->end_controls_section();
		// Title Desc Content End

		// Global Style Start
		$this->start_controls_section(
			'_section_g_style',
			[
				'label' => esc_html__( 'Global Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'g_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_max_width',
			[
				'label'      => esc_html__( 'Max-Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_min_height',
			[
				'label'      => esc_html__( 'Min Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs(
			'g_style_tabs'
		);
		$this->start_controls_tab(
			'g_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'g_bg_color',
				'label'    => esc_html__( 'Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-iconbox-area .box-inner',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'g_border',
				'selector' => '{{WRAPPER}} .rs-iconbox-area .box-inner',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'g_box_shadow',
				'selector' => '{{WRAPPER}} .rs-iconbox-area .box-inner',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'g_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'g_bg_color_hover',
				'label'    => esc_html__( 'Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-iconbox-area .box-inner:hover',
			]
		);
		$this->add_control(
			'g_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner:hover' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'g_box_shadow_hover',
				'selector' => '{{WRAPPER}} .rs-iconbox-area .box-inner:hover',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'g_style_active_tab',
			[
				'label'     => esc_html__( 'Active', 'univet-addons' ),
				'condition' => [
					'menu_mode'   => 'yes',
					'link_enable' => 'yes'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'g_bg_color_active',
				'label'    => esc_html__( 'Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-iconbox-area .box-inner.menu-mode.active',
			]
		);
		$this->add_control(
			'g_border_color_active',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner.menu-mode.active' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'g_box_shadow_active',
				'selector' => '{{WRAPPER}} .rs-iconbox-area .box-inner.menu-mode.active',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		// Global Style End

		//Icon/Image Style Start
		$this->start_controls_section(
			'_section_media_style',
			[
				'label' => esc_html__( 'Icon / Image', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'icon_wrapper_width',
			[
				'label'      => esc_html__( 'Wrapper width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_wrapper_height',
			[
				'label'      => esc_html__( 'Wrapper Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_wrapper_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_wrapper_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_wrapper_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 10,
						'max' => 300,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area i'   => 'font-size: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'icon_type' => 'icon'
				]
			]
		);
		$this->add_control(
			'image_size_popover',
			[
				'label'        => esc_html__( 'Image Size', 'univet-addons' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'None', 'univet-addons' ),
				'label_on'     => esc_html__( 'Custom', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'  => [
					'icon_type' => 'image',
				]
			]
		);
        $this->start_popover();
		$this->add_responsive_control(
			'icon_image_width',
			[
				'label'      => esc_html__( 'Image Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area img' => 'width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
                    'image_size_popover' => 'yes',
					'icon_type' => 'image',
				]
			]
		);
		$this->add_responsive_control(
			'icon_image_height',
			[
				'label'      => esc_html__( 'Image Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'show_label' => true,
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area img' => 'height: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'image_size_popover' => 'yes',
					'icon_type' => 'image',
				]
			]
		);
		$this->add_responsive_control(
			'image_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'  => [
					'image_size_popover' => 'yes',
					'icon_type' => 'image',
				]
			]
		);
		$this->add_control(
			'img_fit',
			[
				'label'     => esc_html__( 'Object Fit', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					''           => esc_html__( 'Default', 'univet-addons' ),
					'cover'      => esc_html__( 'Cover', 'univet-addons' ),
					'fill'       => esc_html__( 'Fill', 'univet-addons' ),
					'contain'    => esc_html__( 'Contain', 'univet-addons' ),
					'none'       => esc_html__( 'None', 'univet-addons' ),
					'scale-down' => esc_html__( 'Scale Down', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area img' => 'object-fit: {{VALUE}};',
				],
				'condition'  => [
					'image_size_popover' => 'yes',
					'icon_type' => 'image',
				]
			]
		);

		$this->add_control(
			'img_position',
			[
				'label'     => esc_html__( 'Object Position', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					''       => esc_html__( 'Default', 'univet-addons' ),
					'top'    => esc_html__( 'Top', 'univet-addons' ),
					'bottom' => esc_html__( 'Bottom', 'univet-addons' ),
					'left'   => esc_html__( 'left', 'univet-addons' ),
					'right'  => esc_html__( 'Right', 'univet-addons' ),
					'center' => esc_html__( 'Center', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area img' => 'object-position: {{VALUE}};',
				],
				'condition'  => [
					'image_size_popover' => 'yes',
					'icon_type' => 'image',
				]
			]
		);
		$this->end_popover();

		$this->start_controls_tabs(
			'icon_style_tabs'
		);
		$this->start_controls_tab(
			'icon_style_normal_tab',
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
					'{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area svg path' => 'fill: {{VALUE}};',
					'{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area i'        => 'color: {{VALUE}};',
				],
				'condition' => [
					'icon_type' => 'icon'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'icon_wrapper_bg_color',
				'label'    => esc_html__( 'Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'icon_wrapper_border',
				'selector' => '{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'icon_wrapper_box_shadow',
				'selector' => '{{WRAPPER}} .rs-iconbox-area .box-inner .icon-area',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'icon_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_control(
			'icon_hover_color',
			[
				'label'     => esc_html__( 'Icon Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner:hover .icon-area svg path' => 'fill: {{VALUE}};',
					'{{WRAPPER}} .rs-iconbox-area .box-inner:hover .icon-area i'        => 'color: {{VALUE}};',
				],
				'condition' => [
					'icon_type' => 'icon'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'icon_wrapper_bg_color_hover',
				'label'    => esc_html__( 'Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-iconbox-area .box-inner:hover .icon-area',
			]
		);
		$this->add_control(
			'icon_wrapper_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner:hover .icon-area' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'icon_wrapper_box_shadow_hover',
				'selector' => '{{WRAPPER}} .rs-iconbox-area .box-inner:hover .icon-area',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'icon_style_active_tab',
			[
				'label'     => esc_html__( 'Active', 'univet-addons' ),
				'condition' => [
					'menu_mode'   => 'yes',
					'link_enable' => 'yes'
				]
			]
		);
		$this->add_control(
			'icon_active_color',
			[
				'label'     => esc_html__( 'Icon Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner.menu-mode.active .icon-area svg path' => 'fill: {{VALUE}};',
					'{{WRAPPER}} .rs-iconbox-area .box-inner.menu-mode.active .icon-area i'        => 'color: {{VALUE}};',
				],
				'condition' => [
					'icon_type' => 'icon'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'icon_wrapper_bg_color_active',
				'label'    => esc_html__( 'Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-iconbox-area .box-inner.menu-mode.active .icon-area',
			]
		);
		$this->add_control(
			'icon_wrapper_border_color_active',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner.menu-mode.active .icon-area' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'icon_wrapper_box_shadow_active',
				'selector' => '{{WRAPPER}} .rs-iconbox-area .box-inner.menu-mode.active .icon-area',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		//Icon/Image Style End


		$this->start_controls_section(
			'_section_title_style',
			[
				'label' => esc_html__( 'Title & Description', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'title_heading',
			[
				'type'  => Controls_Manager::HEADING,
				'label' => esc_html__( 'Title', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}}  .rs-iconbox-area .box-inner .text-area .title',
			]
		);
		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner .text-area .title' => 'color: {{VALUE}} !important;',
				],
			]
		);
		$this->add_control(
			'title_hover_color',
			[
				'label'     => esc_html__( 'Hover Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner:hover .text-area .title' => 'color: {{VALUE}} !important;',
				],
			]
		);
		$this->add_control(
			'title_active_color',
			[
				'label'     => esc_html__( 'Active Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner.menu-mode.active .text-area .title' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'menu_mode'   => 'yes',
					'link_enable' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'title_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner .text-area .title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		// Desc
		$this->add_control(
			'description_heading',
			[
				'type'      => Controls_Manager::HEADING,
				'label'     => esc_html__( 'Description', 'univet-addons' ),
				'separator' => 'before'
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'description_typography',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .rs-iconbox-area .box-inner .text-area .desc',
			]
		);
		$this->add_control(
			'description_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner .text-area .desc' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'description_color_hover',
			[
				'label'     => esc_html__( 'Hover Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner:hover .text-area .desc' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'description_link_color',
			[
				'label'     => esc_html__( 'Link Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner .text-area .desc a' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'description_link_color_h',
			[
				'label'     => esc_html__( 'Hover Link Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner:hover .text-area .desc a' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'description_color_active',
			[
				'label'     => esc_html__( 'Active Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner.menu-mode.active .text-area .desc' => 'color: {{VALUE}}',
				],
				'condition' => [
					'menu_mode'   => 'yes',
					'link_enable' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'description_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-iconbox-area .box-inner .text-area .desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		$link     = ! empty( $settings[ 'card_link' ][ 'url' ] ) ? $settings[ 'card_link' ][ 'url' ] : '#';
		$target   = ( ! empty( $settings[ 'card_link' ][ 'url' ] ) && $settings[ 'card_link' ][ 'is_external' ] ) ? 'target=_blank' : '';
		$menuMode = ( ! empty( $settings[ 'card_link' ][ 'url' ] ) && ( $settings[ 'menu_mode' ] === 'yes' ) ) ? 'menu-mode' : '';
		?>
        <div class="rs-iconbox-area">
			<?php if ( 'yes' === $settings[ 'link_enable' ] ) { ?>
                <a class="box-inner <?php echo esc_attr( $menuMode ); ?>" href="<?php echo esc_url( $link ); ?>" <?php echo esc_attr( $target ); ?>>
					<?php $this->inner_content(); ?>
                </a>
			<?php } else { ?>
                <div class="box-inner">
					<?php $this->inner_content(); ?>
                </div>
			<?php } ?>
        </div>
		<?php
	}

	private function inner_content(): void {
		$settings = $this->get_settings_for_display();

		if ( ! empty( $settings[ 'selected_icon' ][ 'value' ] ) || ! empty( $settings[ 'selected_image' ][ 'url' ] ) ) {
			?>
            <div class="icon-area">
				<?php if ( ! empty( $settings[ 'selected_icon' ][ 'value' ] ) ) {
					Icons_Manager::render_icon( $settings[ 'selected_icon' ], [ 'aria-hidden' => 'true' ] );
				}
				if ( ! empty( $settings[ 'selected_image' ][ 'url' ] ) ) { ?>
                    <img src="<?php echo esc_url( $settings[ 'selected_image' ][ 'url' ] ); ?>" alt="image"/>
				<?php } ?>
            </div>
		<?php } ?>
        <div class="text-area">
			<?php
			if ( ! empty( $settings[ 'title' ] ) ) {
				echo '<' . esc_attr( $settings[ 'title_tag' ] ) . ' class="title">';
				echo esc_html( $settings[ 'title' ] );
				echo '</' . esc_attr( $settings[ 'title_tag' ] ) . '>';
			}
			if ( ! empty( $settings[ 'text' ] ) ) { ?>
                <p class="desc">  <?php echo wp_kses_post( $settings[ 'text' ] ); ?></p>
			<?php } ?>
        </div>
		<?php
	}
}

