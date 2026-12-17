<?php

namespace RSAddons\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Utils;
use RSAddons\Abstracts\Widget_Base;
use WP_Query;

defined( 'ABSPATH' ) || die();

class Programs_Directory extends Widget_Base {

	public function get_title(): string {
		return esc_html__( 'RS Programs Directory', 'univet-addons' );
	}

	public function widget_keywords(): array {
		return [ 'programs', 'Faculties', 'Departments' ];
	}

	public function widget_styles(): array {
		return [ 'rs-programs-directory' ];
	}

	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_directory_query',
			[
				'label' => esc_html__( 'Query', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'directory_source',
			[
				'label'       => esc_html__( 'Directory Source', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => false,
				'options'     => [
					'faculty'    => esc_html__( 'Faculties', 'univet-addons' ),
					'department' => esc_html__( 'Departments', 'univet-addons' ),
				],
				'default'     => 'faculty',
			]
		);

		$this->add_control(
			'faculty_source', [
				'label'     => esc_html__( 'Faculties Source', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'all'      => esc_html__( 'All Faculties', 'univet-addons' ),
					'specific' => esc_html__( 'Specific Faculties', 'univet-addons' ),
				],
				'default'   => 'all',
				'condition' => [
					'directory_source' => 'faculty',
				]
			]
		);

		$this->add_control(
			'faculty_ids',
			[
				'label'       => esc_html__( 'Select Faculty', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => $this->select_posts( 'faculty' ),
				'multiple'    => true,
				'label_block' => true,
				'condition'   => [
					'directory_source' => 'faculty',
					'faculty_source'   => 'specific',
				],
			]
		);

		$this->add_control(
			'department_source', [
				'label'     => esc_html__( 'Departments Source', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'all'      => esc_html__( 'All Departments', 'univet-addons' ),
					'specific' => esc_html__( 'Specific Departments', 'univet-addons' ),
				],
				'default'   => 'all',
				'condition' => [
					'directory_source' => 'department',
				]
			]
		);

		$this->add_control(
			'department_ids',
			[
				'label'       => esc_html__( 'Select Department', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => $this->select_posts( 'department' ),
				'multiple'    => true,
				'label_block' => true,
				'condition'   => [
					'directory_source'  => 'department',
					'department_source' => 'specific',
				],
			]
		);

		$this->add_control(
			'source_per_page', [
				'label'   => esc_html__( 'Limit Item', 'univet-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 3,
				'min'     => 1,
			]
		);

		$this->add_control(
			'source_orderby', [
				'label'   => esc_html__( 'Order By', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'ID'     => esc_html__( 'ID', 'univet-addons' ),
					'author' => esc_html__( 'Author', 'univet-addons' ),
					'title'  => esc_html__( 'Title', 'univet-addons' ),
					'date'   => esc_html__( 'Date', 'univet-addons' ),
					'rand'   => esc_html__( 'Random', 'univet-addons' ),
				],
				'default' => 'date',
			]
		);

		$this->add_control(
			'source_sort_order', [
				'label'   => esc_html__( 'Sort Order', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'ASC'  => esc_html__( 'Ascending', 'univet-addons' ),
					'DESC' => esc_html__( 'Descending', 'univet-addons' ),
				],
				'default' => 'DESC',
			]
		);

		$this->add_control(
			'programs_query_heading',
			[
				'label'     => esc_html__( 'Programs Query', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'programs_per_page', [
				'label'   => esc_html__( 'Limit Item', 'univet-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 5,
				'min'     => 1,
			]
		);

		$this->add_control(
			'programs_orderby', [
				'label'   => esc_html__( 'Order By', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'ID'     => esc_html__( 'ID', 'univet-addons' ),
					'author' => esc_html__( 'Author', 'univet-addons' ),
					'title'  => esc_html__( 'Title', 'univet-addons' ),
					'date'   => esc_html__( 'Date', 'univet-addons' ),
					'rand'   => esc_html__( 'Random', 'univet-addons' ),
				],
				'default' => 'date',
			]
		);

		$this->add_control(
			'programs_sort_order', [
				'label'   => esc_html__( 'Sort Order', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'ASC'  => esc_html__( 'Ascending', 'univet-addons' ),
					'DESC' => esc_html__( 'Descending', 'univet-addons' ),
				],
				'default' => 'DESC',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_setting',
			[
				'label' => esc_html__( 'Settings', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_icon',
			[
				'label'        => esc_html__( 'Show Icon', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title Tag', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
					'p'    => 'p',
					'span' => 'span',
					'div'  => 'div',
				],
				'default' => 'h4',
			]
		);

		$this->add_control(
			'show_excerpt',
			[
				'label'        => esc_html__( 'Show Excerpt', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'excerpt_length',
			[
				'label'     => esc_html__( 'Excerpt Length', 'univet-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 8,
				'condition' => [
					'show_excerpt' => 'yes',
				],
			]
		);

		$this->add_control(
			'ellipsis_text',
			[
				'label'       => esc_html__( 'Ellipsis Text', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => false,
				'default'     => '...',
				'placeholder' => '...',
				'ai'          => false,
			]
		);

		$this->add_control(
			'list_arrow_icon',
			[
				'label'       => esc_html__( 'List Arrow Icon', 'univet-addons' ),
				'type'        => Controls_Manager::ICONS,
				'label_block' => false,
				'skin'        => 'inline',
				'default'     => [
					'value'   => 'fas fa-arrow-right',
					'library' => 'fa-solid',
				],
			]
		);

		$this->add_control(
			'collapse_open_icon',
			[
				'label'       => esc_html__( 'Open Icon', 'univet-addons' ),
				'type'        => Controls_Manager::ICONS,
				'label_block' => false,
				'skin'        => 'inline',
				'default'     => [
					'value'   => 'fas fa-chevron-down',
					'library' => 'fa-solid',
				],
				'separator'   => 'before',
			]
		);

		$this->add_control(
			'collapse_close_icon',
			[
				'label'       => esc_html__( 'Close Icon', 'univet-addons' ),
				'type'        => Controls_Manager::ICONS,
				'label_block' => false,
				'skin'        => 'inline',
				'default'     => [
					'value'   => 'fas fa-chevron-up',
					'library' => 'fa-solid',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_box_style',
			[
				'label' => esc_html__( 'Box', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'box_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-programs-directory .directory-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'box_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .rs-programs-directory .directory-box',
			]
		);

		$this->add_responsive_control(
			'box_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-programs-directory .directory-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'box_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-programs-directory .directory-box',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'box_shadow',
				'selector' => '{{WRAPPER}} .rs-programs-directory .directory-box',
			]
		);

		$this->add_control(
			'alignment_heading',
			[
				'label'     => esc_html__( 'Alignment', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'text_align',
			[
				'label'     => esc_html__( 'Text Align', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-programs-directory .directory-box' => 'text-align: {{VALUE}}'
				],
			]
		);

		$this->add_responsive_control(
			'box_col_direction',
			[
				'label'     => esc_html__( 'Column Direction', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'row'            => [
						'title' => esc_html__( 'Row', 'univet-addons' ),
						'icon'  => 'eicon-arrow-right',
					],
					'column'         => [
						'title' => esc_html__( 'Column', 'univet-addons' ),
						'icon'  => 'eicon-arrow-down',
					],
					'row-reverse'    => [
						'title' => esc_html__( 'Row Reverse', 'univet-addons' ),
						'icon'  => 'eicon-arrow-left',
					],
					'column-reverse' => [
						'title' => esc_html__( 'Column Reverse', 'univet-addons' ),
						'icon'  => 'eicon-arrow-up',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .directory-box' => 'flex-direction: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'box_justify_content',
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
					'{{WRAPPER}} .rs-programs-directory .directory-box' => 'justify-content: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'box_align_items',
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
					'{{WRAPPER}} .rs-programs-directory .directory-box' => 'align-items: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_icon_style',
			[
				'label'     => esc_html__( 'Icon', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_icon' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'icon_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-programs-directory .box-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'icon_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-programs-directory .box-icon' => 'width: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'icon_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-programs-directory .box-icon' => 'height: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'icon_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .rs-programs-directory .box-icon',
			]
		);

		$this->add_responsive_control(
			'icon_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-programs-directory .box-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'icon_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .box-icon' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'icon_box_shadow',
				'selector' => '{{WRAPPER}} .rs-programs-directory .box-icon',
			]
		);

		$this->add_control(
			'icon_img_size',
			[
				'label'        => esc_html__( 'Image Size', 'univet-addons' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'None', 'univet-addons' ),
				'label_on'     => esc_html__( 'Custom', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->start_popover();

		$this->add_responsive_control(
			'icon_img_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-programs-directory .box-icon img' => 'width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'icon_img_size' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'icon_img_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-programs-directory .box-icon img' => 'height: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'icon_img_size' => 'yes'
				]
			]
		);

		$this->add_control(
			'icon_img_fit',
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
					'{{WRAPPER}} .rs-programs-directory .box-icon img' => 'object-fit: {{VALUE}};',
				],
				'condition' => [
					'icon_img_size' => 'yes'
				]
			]
		);

		$this->add_control(
			'icon_img_position',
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
					'{{WRAPPER}} .rs-programs-directory .box-icon img' => 'object-position: {{VALUE}};',
				],
				'condition' => [
					'icon_img_size' => 'yes'
				]
			]
		);

		$this->end_popover();

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Content', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'title_style_heading',
			[
				'label'   => esc_html__( 'Title', 'univet-addons' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .box-title' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .rs-programs-directory .box-title',
			]
		);

		$this->add_responsive_control(
			'title_bottom_gap',
			[
				'label'      => esc_html__( 'Bottom Spacing', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-programs-directory .box-title' => 'margin-bottom: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'excerpt_style_heading',
			[
				'label'     => esc_html__( 'Excerpt', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'excerpt_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .box-desc' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'excerpt_typography',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .rs-programs-directory .box-desc',
			]
		);

		$this->add_control(
			'collapse_style_heading',
			[
				'label'     => esc_html__( 'Collapse Icons', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'collapse_area_size',
			[
				'label'      => esc_html__( 'Area Size', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-programs-directory .directory-box' => '--collapse-size: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'collapse_font_size',
			[
				'label'      => esc_html__( 'Icon Size', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-programs-directory .collapse-icon' => 'font-size: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'collapse_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .rs-programs-directory .collapse-icon',
				'exclude'  => [ 'color' ]
			]
		);

		$this->start_controls_tabs( 'collapse_style_tab' );

		$this->start_controls_tab(
			'collapse_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);

		$this->add_control(
			'collapse_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .collapse-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'collapse_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .collapse-icon' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'collapse_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .collapse-icon' => 'border-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'collapse_box_shadow',
				'selector' => '{{WRAPPER}} .rs-programs-directory .collapse-icon',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'collapse_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);

		$this->add_control(
			'collapse_color_hover',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .collapse-icon:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'collapse_bg_color_hover',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .collapse-icon:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'collapse_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .collapse-icon:hover' => 'border-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'collapse_box_shadow_hover',
				'selector' => '{{WRAPPER}} .rs-programs-directory .collapse-icon:hover',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();

		$this->start_controls_section(
			'section_programs_list',
			[
				'label' => esc_html__( 'Programs List', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'programs_top_spacing',
			[
				'label'      => esc_html__( 'Top Spacing', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-programs-directory .programs-list' => 'margin-top: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'programs_item_spacing',
			[
				'label'      => esc_html__( 'Item Spacing', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-programs-directory .programs-list li' => 'margin-bottom: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'programs_item_heading',
			[
				'label'     => esc_html__( 'Items', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'programs_item_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-programs-directory .programs-list li a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'programs_item_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .rs-programs-directory .programs-list li a',
				'exclude'  => [ 'color' ]
			]
		);

		$this->add_responsive_control(
			'programs_item_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-programs-directory .programs-list li a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'programs_item_style_tabs' );

		$this->start_controls_tab(
			'programs_item_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);

		$this->add_control(
			'programs_item_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .programs-list li a' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'programs_item_icon_color',
			[
				'label'     => esc_html__( 'Icon Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .directory-box .programs-list a .arrow-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'programs_item_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .programs-list li a' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'programs_item_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .programs-list li a' => 'border-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'programs_item_shadow',
				'selector' => '{{WRAPPER}} .rs-programs-directory .programs-list li a',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'programs_item_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);

		$this->add_control(
			'programs_item_color_hover',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .programs-list li a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'programs_item_icon_hover_color',
			[
				'label'     => esc_html__( 'Icon Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .directory-box .programs-list a:hover .arrow-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'programs_item_bg_color_hover',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .programs-list li a:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'programs_item_hover_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-programs-directory .programs-list li a:hover' => 'border-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'programs_item_shadow_hover',
				'selector' => '{{WRAPPER}} .rs-programs-directory .programs-list li a:hover',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	private function select_posts( $post_type ): array {
		$args = [
			'post_type'      => $post_type,
			'posts_per_page' => - 1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		];

		$query_query = get_posts( $args );
		$posts       = [];

		if ( $query_query ) {
			foreach ( $query_query as $query ) {
				$posts[ $query->ID ] = $query->post_title;
			}
		}

		return $posts;
	}

	protected function render(): void {
		$settings    = $this->get_settings_for_display();
		$source_type = $settings[ 'directory_source' ];

		$source_args = [
			'post_type'           => $source_type,
			'post_status'         => 'publish',
			'posts_per_page'      => $settings[ 'source_per_page' ],
			'orderby'             => $settings[ 'source_orderby' ],
			'order'               => $settings[ 'source_sort_order' ],
			'ignore_sticky_posts' => 1,
		];

		if ( 'specific' === $settings[ $source_type . '_source' ] && $settings[ $source_type . '_ids' ] ) {
			$source_args[ 'post__in' ] = $settings[ $source_type . '_ids' ];
		}

		$source_query = new WP_Query( $source_args );

		if ( ! $source_query->have_posts() ) {
			return;
		}

		$programs_pp    = $settings[ 'programs_per_page' ];
		$programs_order = $settings[ 'programs_orderby' ];
		$programs_sort  = $settings[ 'programs_sort_order' ];
		$show_icon      = $settings[ 'show_icon' ];
		$show_excerpt   = $settings[ 'show_excerpt' ];
		$excerpt_length = $settings[ 'excerpt_length' ] ?? 10;
		$ellipsis_text  = $settings[ 'ellipsis_text' ];
		$arrow_icon     = $settings[ 'list_arrow_icon' ];
		?>
        <div class="rs-programs-directory">
			<?php while ( $source_query->have_posts() ):
				$source_query->the_post();
				$source_id   = get_the_ID();
				$source_icon = get_post_meta( $source_id, 'rs_' . $source_type . '_icon_id', true );
				?>
                <div class="directory-box">
					<?php if ( 'yes' === $show_icon && ! empty( $source_icon ) ) {
						$image = wp_get_attachment_image( $source_icon, 'full' );
						echo '<div class="box-icon">' . $image . '</div>';
					} ?>
                    <div class="box-content">
						<?php
						printf( '<%1$s class="box-title">%2$s</%1$s>',
							Utils::validate_html_tag( $settings[ 'title_tag' ] ),
							esc_html( get_the_title() )
						);
						if ( 'yes' === $show_excerpt && has_excerpt( $source_id ) ) {
							$the_excerpt = wp_trim_words( get_the_excerpt(), $excerpt_length, $ellipsis_text );

							echo '<p class="box-desc">' . esc_html( $the_excerpt ) . '</p>';
						}
						$this->render_programs_by_source( $source_type, $source_id, $programs_pp, $programs_order, $programs_sort, $arrow_icon );
						?>
                        <button class="collapse-icon">
                            <span class="open-icon">
                                <?php Icons_Manager::render_icon( $settings[ 'collapse_open_icon' ] ); ?>
                            </span>
                            <span class="close-icon">
                                <?php Icons_Manager::render_icon( $settings[ 'collapse_close_icon' ] ); ?>
                            </span>
                        </button>
                    </div>
                </div>
			<?php endwhile;
			wp_reset_postdata(); ?>
        </div>
		<?php
	}

	protected function render_programs_by_source( $source_type, $source_id, $per_page, $order, $sort, $arrow_icon ): void {
		$faculty_meta_key = 'rs_related_' . $source_type . '_id';

		$programs_args = [
			'post_type'           => 'program',
			'post_status'         => 'publish',
			'posts_per_page'      => $per_page,
			'orderby'             => $order,
			'order'               => $sort,
			'ignore_sticky_posts' => 1,
			'meta_query'          => [
				[
					'key'     => $faculty_meta_key,
					'value'   => $source_id,
					'compare' => '=',
				],
			],
		];

		$programs_query = new WP_Query( $programs_args );

		if ( ! $programs_query->have_posts() ) {
			return;
		}
		?>
        <ul class="programs-list">
			<?php while ( $programs_query->have_posts() ): $programs_query->the_post(); ?>
                <li>
                    <a href="<?php echo esc_url( get_permalink() ); ?>">
						<?php
						echo esc_html( get_the_title() );

						if ( ! empty( $arrow_icon[ 'value' ] ) ) : ?>
                            <span class="arrow-icon">
                                <?php Icons_Manager::render_icon( $arrow_icon ); ?>
                            </span>
						<?php endif; ?>
                    </a>
                </li>
			<?php endwhile;
			wp_reset_postdata();
			?>
        </ul>
		<?php
	}
}