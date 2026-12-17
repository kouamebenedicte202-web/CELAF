<?php

namespace RSAddons\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;
use RSAddons\Abstracts\Widget_Base;
use RSAddons\Classes\Metaboxes;
use RSAddons\Traits\Swiper_Config;
use WP_Query;

defined( 'ABSPATH' ) || die();

class Faculty_Members extends Widget_Base {

	use Swiper_Config;

	public function get_title(): string {
		return esc_html__( 'RS Faculty Members', 'univet-addons' );
	}

	public function widget_keywords(): array {
		return [ 'faculty members', 'team', 'teachers' ];
	}

	public function widget_styles(): array {
		return [ 'rs-swiper', 'rs-faculty-members' ];
	}

	public function widget_scripts(): array {
		return [ 'rs-swiper', 'rs-swiper-init', ];
	}

	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'widget_content',
			[
				'label' => esc_html__( 'General', 'univet-addons' ),
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Layout', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'grid',
				'options' => [
					'grid'   => esc_html__( 'Grid', 'univet-addons' ),
					'slider' => esc_html__( 'Slider', 'univet-addons' ),
				],
			]
		);

		$this->add_control(
			'content_source',
			[
				'label'   => esc_html__( 'Content Source', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'repeater',
				'options' => [
					'repeater' => esc_html__( 'Repeater', 'univet-addons' ),
					'dynamic'  => esc_html__( 'Dynamic', 'univet-addons' )
				],
			]
		);

		$this->add_control(
			'name_tag',
			[
				'label'       => esc_html__( 'Name Tag', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => false,
				'options'     => [
					'h1'   => 'h1',
					'h2'   => 'h2',
					'h3'   => 'h3',
					'h4'   => 'h4',
					'h5'   => 'h5',
					'h6'   => 'h6',
					'p'    => 'p',
					'span' => 'span',
					'div'  => 'div',
				],
				'default'     => 'h4',
				'toggle'      => false,
				'separator'   => 'before',
			]
		);

		$this->add_control(
			'enable_details_link',
			[
				'label'        => esc_html__( 'Enable Details Link', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
				'condition'    => [
					'content_source' => 'dynamic'
				]
			]
		);

		$this->add_control(
			'show_social_links',
			[
				'label'        => esc_html__( 'Show Social Links', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before'
			]
		);

		$this->add_control(
			'social_icon_style',
			[
				'label'       => esc_html__( 'Social Icon Style', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => false,
				'options'     => [
					'default' => esc_html__( 'Default', 'univet-addons' ),
					'central' => esc_html__( 'Central', 'univet-addons' ),
				],
				'default'     => 'default',
				'condition'   => [
					'show_social_links' => 'yes'
				]
			]
		);

		$this->add_control(
			'social_icon_p',
			[
				'label'       => esc_html__( 'Position', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => false,
				'options'     => [
					'left'  => esc_html__( 'Left', 'univet-addons' ),
					'right' => esc_html__( 'Right', 'univet-addons' ),
				],
				'default'     => 'left',
				'condition'   => [
					'social_icon_style' => 'default'
				]
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_repeater_section',
			[
				'label'     => esc_html__( 'Member Content', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => [
					'content_source' => 'repeater'
				]
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'name',
			[
				'label'       => esc_html__( 'Name', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'placeholder' => esc_html__( 'Enter member name', 'univet-addons' ),
				'ai'          => false
			]
		);

		$repeater->add_control(
			'designation',
			[
				'label'       => esc_html__( 'Designation', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'placeholder' => esc_html__( 'Enter member designation', 'univet-addons' ),
				'ai'          => false
			]
		);

		$repeater->add_control(
			'details_url',
			[
				'label'       => esc_html__( 'Details URL', 'univet-addons' ),
				'type'        => Controls_Manager::URL,
				'label_block' => true,
				'placeholder' => esc_html__( 'Enter url', 'univet-addons' ),
			]
		);

		$repeater->add_control(
			'photo',
			[
				'label'   => esc_html__( 'Photo', 'univet-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);

		$repeater->add_control(
			'social_links_heading',
			[
				'label'     => esc_html__( 'Social Links', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$repeater->add_control(
			'facebook_url',
			[
				'label'       => esc_html__( 'Facebook', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( '#', 'univet-addons' ),
				'placeholder' => esc_html__( 'Facebook URL', 'univet-addons' ),
			]
		);

		$repeater->add_control(
			'twitter_url',
			[
				'label'       => esc_html__( 'X (Twitter)', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( '#', 'univet-addons' ),
				'placeholder' => esc_html__( 'Twitter URL', 'univet-addons' ),
			]
		);

		$repeater->add_control(
			'instagram_url',
			[
				'label'       => esc_html__( 'Instagram', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( '#', 'univet-addons' ),
				'placeholder' => esc_html__( 'Instagram URL', 'univet-addons' ),
			]
		);

		$repeater->add_control(
			'linkedin_url',
			[
				'label'       => esc_html__( 'Linkedin', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( '#', 'univet-addons' ),
				'placeholder' => esc_html__( 'Linkedin URL', 'univet-addons' ),
			]
		);

		$this->add_control(
			'repeater_members',
			[
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[
						'name'        => 'Cameron Williamson',
						'designation' => 'Research Assistant',
					],
					[
						'name'        => 'Savannah Nguyen',
						'designation' => 'Academic Advisor',
					],
					[
						'name'        => 'Kathryn Murphy',
						'designation' => 'Support Teacher',
					],
				],
				'title_field' => '{{{ name }}}',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'query_content',
			[
				'label'     => esc_html__( 'Query', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => [
					'content_source' => 'dynamic',
				]
			]
		);
		$this->add_control(
			'members_from', [
				'label'   => esc_html__( 'Members From', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'all'         => esc_html__( 'All Members', 'univet-addons' ),
					'faculties'   => esc_html__( 'By Faculties', 'univet-addons' ),
					'departments' => esc_html__( 'By Departments', 'univet-addons' ),
					'programs'    => esc_html__( 'By Programs', 'univet-addons' ),
					'roles'       => esc_html__( 'By Roles', 'univet-addons' ),
					'specific'    => esc_html__( 'Specific Members', 'univet-addons' ),
				],
				'default' => 'all',
			]
		);

		$this->add_control(
			'member_ids',
			[
				'label'       => esc_html__( 'Select Members', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => $this->select_posts( 'faculty_member' ),
				'multiple'    => true,
				'label_block' => true,
				'condition'   => [
					'members_from' => 'specific',
				],
			]
		);

		$this->add_control(
			'faculty_ids',
			[
				'label'       => esc_html__( 'Select Faculties', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => $this->select_posts( 'faculty' ),
				'multiple'    => true,
				'label_block' => true,
				'condition'   => [
					'members_from' => 'faculties',
				],
			]
		);

		$this->add_control(
			'department_ids',
			[
				'label'       => esc_html__( 'Select Departments', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => $this->select_posts( 'department' ),
				'multiple'    => true,
				'label_block' => true,
				'condition'   => [
					'members_from' => 'departments',
				],
			]
		);

		$this->add_control(
			'program_ids',
			[
				'label'       => esc_html__( 'Select Programs', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => $this->select_posts( 'program' ),
				'multiple'    => true,
				'label_block' => true,
				'condition'   => [
					'members_from' => 'programs',
				],
			]
		);

		$this->add_control(
			'role_ids',
			[
				'label'       => esc_html__( 'Select Roles', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => $this->select_taxonomies( 'faculty_role' ),
				'multiple'    => true,
				'label_block' => true,
				'condition'   => [
					'members_from' => 'roles',
				],
			]
		);

		$this->add_control(
			'per_page', [
				'label'   => esc_html__( 'Per Page', 'univet-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 4,
				'min'     => 1,
			]
		);

		$this->add_control(
			'offset', [
				'label'   => esc_html__( 'Offset', 'univet-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => '',
				'min'     => 1,
			]
		);

		$this->add_control(
			'orderby', [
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
			'sort_order', [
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
			'show_pagination',
			[
				'label'        => esc_html__( 'Show Pagination', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'condition'    => [
					'layout' => 'grid',
				],
			]
		);

		$this->end_controls_section();

		// Slider Control Start
		$this->rs_sl_config_control( true );
		// Slider Control Start

		$this->start_controls_section(
			'grid_setting',
			[
				'label'     => esc_html__( 'Grid Settings', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => [
					'layout' => 'grid'
				]
			]
		);
		$this->add_responsive_control(
			'gird_column',
			[
				'label'     => esc_html__( 'Column', 'univet-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 10,
				'step'      => 1,
				'selectors' => [
					'{{WRAPPER}} .rs-faculty-members .grid-wrapper' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));'
				]
			]
		);

		$this->add_responsive_control(
			'item_gap',
			[
				'label'      => esc_html__( 'Item Gaps', 'univet-addons' ),
				'type'       => Controls_Manager::GAPS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-faculty-members .grid-wrapper' => 'row-gap: {{ROW}}{{UNIT}}; column-gap: {{COLUMN}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_item_style',
			[
				'label' => esc_html__( 'Item', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'item_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .faculty-member' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'item_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .faculty-member',
			]
		);

		$this->add_responsive_control(
			'item_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .faculty-member' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'item_style_tabs' );

		$this->start_controls_tab(
			'item_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'item_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .faculty-member',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'item_box_shadow',
				'selector' => '{{WRAPPER}} .faculty-member',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'item_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'hover_item_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .faculty-member:hover',
			]
		);

		$this->add_control(
			'hover_item_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member:hover' => 'border-color: {{VALUE}}',
				],
				'condition' => [
					'item_border_border!' => ''
				]
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'hover_item_box_shadow',
				'selector' => '{{WRAPPER}} .faculty-member:hover',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();

		// Thumbnail Style Start
		$this->start_controls_section(
			'section_thumbnail_style',
			[
				'label' => esc_html__( 'Thumbnail', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'thumb_wrapper_width',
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
					'{{WRAPPER}} .faculty-member .member-photo' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'photo_size',
			[
				'label'        => esc_html__( 'Photo Size', 'univet-addons' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'None', 'univet-addons' ),
				'label_on'     => esc_html__( 'Custom', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->start_popover();

		$this->add_responsive_control(
			'image_width',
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
					'{{WRAPPER}} .faculty-member .member-photo img' => 'width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'photo_size' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'image_height',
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
					'{{WRAPPER}} .faculty-member .member-photo img' => 'height: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'photo_size' => 'yes'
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
					'{{WRAPPER}} .faculty-member .member-photo img' => 'object-fit: {{VALUE}};',
				],
				'condition' => [
					'photo_size' => 'yes'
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
					'{{WRAPPER}} .faculty-member .member-photo img' => 'object-position: {{VALUE}};',
				],
				'condition' => [
					'photo_size' => 'yes'
				]
			]
		);

		$this->end_popover();
		$this->add_responsive_control(
			'thumb_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .faculty-member .member-photo' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'thumb_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .faculty-member .member-photo' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'thumb_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .faculty-member .member-photo' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->start_controls_tabs( 'thumb_style_tabs' );
		$this->start_controls_tab(
			'thumb_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'thumb_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .faculty-member .member-photo',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'thumb_border',
				'selector' => '{{WRAPPER}} .faculty-member .member-photo',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'thumb_box_shadow',
				'selector' => '{{WRAPPER}} .faculty-member .member-photo',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'thumb_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'thumb_background_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .faculty-member .member-photo:hover',
			]
		);
		$this->add_control(
			'thumb_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member .member-photo:hover' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'thumb_box_shadow_hover',
				'selector' => '{{WRAPPER}} .faculty-member .member-photo:hover',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		// Thumbnail Style End

		$this->start_controls_section(
			'section_content_style',
			[
				'label' => esc_html__( 'Content Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'content_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .member-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'content_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .member-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'content_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .member-content',
			]
		);

		$this->add_responsive_control(
			'content_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .member-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'content_style_tabs' );

		$this->start_controls_tab(
			'content_normal_tabs',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);

		$this->add_control(
			'content_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .member-content' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'content_box_shadow',
				'selector' => '{{WRAPPER}} .member-content',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'content_hover_tabs',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);

		$this->add_control(
			'hover_content_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member:hover .member-content' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'hover_content_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member:hover .member-content' => 'border-color: {{VALUE}}',
				],
				'condition' => [
					'content_border_border!' => ''
				]
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'hover_content_box_shadow',
				'selector' => '{{WRAPPER}} .faculty-member:hover .member-content',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'name_style_heading',
			[
				'label'     => esc_html__( 'Name', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
			]
		);

		$this->add_control(
			'name_color',
			[
				'label'     => esc_html__( 'Name Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .name' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'name_hover_color',
			[
				'label'     => esc_html__( 'Color(Item Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member:hover .name' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'name_bottom_spacing',
			[
				'label'      => esc_html__( 'Bottom Spacing', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .name' => 'margin-bottom: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'name_typography',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .name',
			]
		);

		$this->add_control(
			'designation_style_heading',
			[
				'label'     => esc_html__( 'Designation', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
			]
		);

		$this->add_control(
			'designation_color',
			[
				'label'     => esc_html__( 'Designation Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .designation' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'designation_hover_color',
			[
				'label'     => esc_html__( 'Color(Item Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member:hover .designation' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'designation_typography',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .designation',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_social_links_style',
			[
				'label'     => esc_html__( 'Social Links', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_social_links' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'social_icon_size',
			[
				'label'      => esc_html__( 'Icon Area Size', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .faculty-member .social-links' => '--icon-size: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'social_icon_font_size',
			[
				'label'      => esc_html__( 'Icon Font Size', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .faculty-member .social-links  .social-icon' => 'font-size: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'social_icon_gap',
			[
				'label'      => esc_html__( 'Icon Space', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .faculty-member .social-links' => '--icon-gap: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'social_icon_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .faculty-member .social-links  .social-icon',
			]
		);

		$this->add_responsive_control(
			'social_icon_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .faculty-member .social-links  .social-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'social_icon_style_tabs' );

		$this->start_controls_tab(
			'social_icon_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);

		$this->add_control(
			'social_icon_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member .social-links  .social-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'social_icon_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member .social-links  .social-icon' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'social_in_ic_heading',
			[
				'label'     => esc_html__( 'Initial Icon', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'social_icon_style' => 'central'
				]
			]
		);

		$this->add_control(
			'social_in_ic_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member .social-links  .social-icon.initial-icon' => 'color: {{VALUE}}',
				],
				'condition' => [
					'social_icon_style' => 'central'
				]
			]
		);

		$this->add_control(
			'social_in_ic_bg',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member .social-links  .social-icon.initial-icon' => 'background-color: {{VALUE}}',
				],
				'condition' => [
					'social_icon_style' => 'central'
				]
			]
		);

		$this->add_control(
			'social_in_ic_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member .social-links  .social-icon.initial-icon' => 'border-color: {{VALUE}}',
				],
				'condition' => [
					'social_icon_style'          => 'central',
					'social_icon_border_border!' => ''
				]
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'social_icon_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);

		$this->add_control(
			'social_icon_color_h',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member .social-links  .social-icon:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'social_icon_bg_color_h',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member .social-links  .social-icon:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'social_icon_border_color_h',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member .social-links  .social-icon:hover' => 'border-color: {{VALUE}}',
				],
				'condition' => [
					'social_icon_border_border!' => ''
				]
			]
		);

		$this->add_control(
			'social_in_ic_heading_h',
			[
				'label'     => esc_html__( 'Initial Icon', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'social_icon_style' => 'central'
				]
			]
		);

		$this->add_control(
			'social_in_ic_color_h',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member .social-links  .social-icon.initial-icon:hover' => 'color: {{VALUE}}',
				],
				'condition' => [
					'social_icon_style' => 'central'
				]
			]
		);

		$this->add_control(
			'social_in_ic_bg_h',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member .social-links  .social-icon.initial-icon:hover' => 'background-color: {{VALUE}}',
				],
				'condition' => [
					'social_icon_style' => 'central'
				]
			]
		);

		$this->add_control(
			'social_in_ic_border_color_h',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .faculty-member .social-links  .social-icon.initial-icon:hover' => 'border-color: {{VALUE}}',
				],
				'condition' => [
					'social_icon_style'          => 'central',
					'social_icon_border_border!' => ''
				]
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();


		$this->end_controls_section();

		// Slider Control Style Start
		$this->rs_sl_nav_style_control();
		// Slider Control Style End

		// Grid Pagination Style Start
		$this->start_controls_section(
			'section_grid_pagination_control',
			[
				'label'     => esc_html__( 'Pagination Control', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_pagination' => 'yes'
				]
			]
		);
		$this->add_control(
			'grid_pagination_wrapper_options',
			[
				'label'   => esc_html__( 'Wrapper Options', 'univet-addons' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);
		$this->add_responsive_control(
			'grid_pagination_text_align',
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
				'selectors' => [
					'{{WRAPPER}} .widget-pagination .nav-links' => 'justify-content: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'grid_pagination_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .widget-pagination' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		// Item
		$this->add_control(
			'grid_pagination_item_options',
			[
				'label'     => esc_html__( 'Item Options', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'grid_pagination_item_typo',
				'selector' => '{{WRAPPER}} .widget-pagination .nav-links > *, {{WRAPPER}} .widget-pagination .nav-links > *:before',
			]
		);
		$this->add_responsive_control(
			'grid_pagination_item_gap_between',
			[
				'label'      => esc_html__( 'Gap Between', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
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
				'selectors'  => [
					'{{WRAPPER}} .widget-pagination .nav-links' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'grid_pagination_item_width',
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
						'max' => 100
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .widget-pagination .nav-links > *' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'grid_pagination_item_height',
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
						'max' => 100
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .widget-pagination .nav-links > *' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'grid_pagination_item_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .widget-pagination .nav-links > *' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->start_controls_tabs(
			'grid_pagination_item_style_tabs'
		);
		$this->start_controls_tab(
			'grid_pagination_item_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_control(
			'grid_pagination_item_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .widget-pagination .nav-links > *' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'grid_pagination_item_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .widget-pagination .nav-links > *',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'grid_pagination_item_border',
				'selector' => '{{WRAPPER}} .widget-pagination .nav-links > *',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'grid_pagination_item_active_tab',
			[
				'label' => esc_html__( 'Active', 'univet-addons' ),
			]
		);
		$this->add_control(
			'grid_pagination_item_color_active',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .widget-pagination .nav-links .current' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'grid_pagination_item_background_active',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .widget-pagination .nav-links .current',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'grid_pagination_item_border_active',
				'selector' => '{{WRAPPER}} .widget-pagination .nav-links .current',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		// Grid Pagination Style End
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

	private function select_taxonomies( $taxonomy ): array {
		$terms = get_terms( [
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
		] );

		$options = [];

		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$options[ $term->term_id ] = $term->name;
			}
		}

		return $options;
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$unique   = $this->get_id();
		$layout   = $settings[ 'layout' ];

		if ( 'slider' === $layout ) {
			$sliderDots = $settings[ 'slider_dots' ] == 'true' ? 'true' : 'false';
			$sliderNav  = $settings[ 'slider_nav' ] == 'true' ? 'true' : 'false';

			if ( $sliderNav == 'true' ) {
				$sliderNavStyleCls = ! empty( $settings[ 'slider_nav_style' ] ) ? 'nav-style-' . $settings[ 'slider_nav_style' ] : '';
				$sliderNavIconCls  = ! empty( $settings[ 'slider_nav_icon_style' ] ) ? 'nav-icon-' . $settings[ 'slider_nav_icon_style' ] : '';
				$sliderNavCls      = $sliderNavStyleCls . ' ' . $sliderNavIconCls;
			} else {
				$sliderNavCls = '';
			}
			$sliderDotsCls = ( $sliderDots == 'true' ) ? 'swiper-dots-' . $settings[ 'slider_dots_style' ] : '';
			$rtl           = ( 'right' === $settings[ 'slider_direction' ] ) ? 'true' : 'false';

			$this->add_render_attribute( 'wrapper', [
				'dir'   => ( 'true' === $rtl ) ? 'rtl' : 'ltr',
				'class' => 'swiper'
			] );

			$this->add_render_attribute( 'main', [
				'id'    => 'rs-unique-slider-' . $unique,
				'class' => [
					'rsaddon-unique-slider',
					$sliderNavCls,
					$sliderDotsCls
				],
			] );
		}

		$this->add_render_attribute( 'wrapper', 'class', 'rs-faculty-members' );

		if ( 'slider' === $layout ) {
			echo '<div ' . $this->get_render_attribute_string( 'main' ) . '>'; // Slider Main Open
		}

		$query         = $this->build_query();

		?>
        <div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
            <div class="<?php echo esc_attr( ( 'slider' === $layout ) ? 'swiper-wrapper' : 'grid-wrapper' ); ?>">
				<?php
				if ( 'repeater' === $settings[ 'content_source' ] ) {
					$this->render_content_repeater();
				} elseif ( 'dynamic' === $settings[ 'content_source' ] ) {
					$this->render_content_cpt( $query );
				}
				?>
            </div>
        </div>
		<?php

		if ( 'slider' === $layout ) {
			$this->rs_render_sl_nav_content();

			echo '</div>'; // Slider Main Closed
		} elseif ( 'dynamic' === $settings[ 'content_source' ] ) {
			if ( 'yes' === $settings[ 'show_pagination' ] ) :
				$offset = (int) $settings[ 'offset' ];
				$paged = max( 1, get_query_var( 'paged' ) );
				$ppp   = (int) $settings[ 'per_page' ];

				if ( $offset > 0 ) {
					$query->found_posts   = max( 0, $query->found_posts - $offset );
					$query->max_num_pages = ceil( $query->found_posts / $ppp );
				}
				?>
                <div class="widget-pagination univet-pagination">
                    <div class="nav-links">
						<?php
						echo paginate_links( array(
							'total'     => $query->max_num_pages,
							'current'   => $paged,
							'prev_text' => '<i class="ri-arrow-left-line"></i>',
							'next_text' => '<i class="ri-arrow-right-line"></i>'
						) );
						?>
                    </div>
                </div>
			<?php endif;
		}
	}

	public function render_content_repeater(): void {
		$settings = $this->get_settings_for_display();

		if ( empty( $settings[ 'repeater_members' ] ) ) {
			return;
		}

		foreach ( $settings[ 'repeater_members' ] as $index => $member ) {
			$link_key = 'link_' . $index;
			if ( ! empty( $member[ 'details_url' ][ 'url' ] ) ) {
				$this->add_link_attributes( $link_key, $member[ 'details_url' ] );
			}
			$this->render_member_item( [
				'name'         => $member[ 'name' ] ?? '',
				'designation'  => $member[ 'designation' ] ?? '',
				'photo_html'   => Group_Control_Image_Size::get_attachment_image_html( $member, '', 'photo' ),
				'link_attrs'   => ! empty( $member[ 'details_url' ][ 'url' ] ) ? $this->get_render_attribute_string( $link_key ) : '',
				'social_links' => [
					[
						'icon' => 'ri-facebook-fill',
						'url'  => $member[ 'facebook_url' ] ?? '',
					],
					[
						'icon' => 'ri-twitter-x-fill',
						'url'  => $member[ 'twitter_url' ] ?? '',
					],
					[
						'icon' => 'ri-instagram-line',
						'url'  => $member[ 'instagram_url' ] ?? '',
					],
					[
						'icon' => 'ri-linkedin-fill',
						'url'  => $member[ 'linkedin_url' ] ?? '',
					],
				],
			], $settings );
		}
	}

	public function render_content_cpt( $query ): void {
		$settings = $this->get_settings_for_display();

		if ( ! $query->have_posts() ) {
			return;
		}

		while ( $query->have_posts() ) {
			$query->the_post();
			$id          = get_the_ID();
			$designation = get_post_meta( $id, 'rs_member_designation', true );

			$this->render_member_item( [
				'name'         => get_the_title(),
				'designation'  => $designation ?? '',
				'photo_html'   => get_the_post_thumbnail( $id, 'full' ),
				'details_url'  => ( 'yes' === $settings[ 'enable_details_link' ] ) ? get_the_permalink() : '',
				'social_links' => Metaboxes::get_social_links( $id ),
			], $settings );
		}
		wp_reset_postdata();
	}

	public function render_member_item( $args, $settings ): void {
		if ( 'slider' === $settings[ 'layout' ] ) {
			echo '<div class="item swiper-slide">';
		}
		?>
        <div class="faculty-member">
			<?php if ( ! empty( $args[ 'photo_html' ] ) ) : ?>
				<?php if ( 'yes' === $settings[ 'show_social_links' ] ) {
					echo '<div class="member-photo-wrap">';
				}
				$img_url = '';
				if ( ! empty( $args[ 'link_attrs' ] ) ) {
					$img_url = 'class="member-photo" ' . $args[ 'link_attrs' ];
				} elseif ( ! empty( $args[ 'details_url' ] ) ) {
					$img_url = 'class="member-photo" href="' . esc_url( $args[ 'details_url' ] ) . '"';
				}
				if ( ! empty( $img_url ) ) : ?>
                    <a <?php echo $img_url ?>>
						<?php echo $args[ 'photo_html' ]; ?>
                    </a>
				<?php else : ?>
                    <div class="member-photo">
						<?php echo $args[ 'photo_html' ]; ?>
                    </div>
				<?php endif;
				if ( ! empty( $args[ 'social_links' ] ) && 'yes' === $settings[ 'show_social_links' ] ) :
					$s_class = 'social-links style-' . $settings[ 'social_icon_style' ];
					if ( 'default' === $settings[ 'social_icon_style' ] ) {
						$s_class .= ' position-' . $settings[ 'social_icon_p' ];
					}
					?>
                    <div class="<?php echo esc_attr( $s_class ) ?>">
						<?php if ( 'central' === $settings[ 'social_icon_style' ] ) : ?>
                            <span class="initial-icon social-icon"><i class="ri-share-line"></i></span>
						<?php endif; ?>
						<?php foreach ( $args[ 'social_links' ] as $link ) :
							if ( ! empty( $link[ 'url' ] ) ) : ?>
                                <a href="<?php echo esc_url( $link[ 'url' ] ); ?>" target="_blank" class="social-icon">
                                    <i class="<?php echo esc_attr( ! empty( $link[ 'icon' ] ) ? $link[ 'icon' ] : 'ri-global-line' ); ?>"></i>
                                </a>
							<?php endif;
						endforeach; ?>
                    </div>
				<?php endif; ?>
				<?php if ( 'yes' === $settings[ 'show_social_links' ] ) {
					echo '</div>';
				} ?>
			<?php endif; ?>
            <div class="member-content">
				<?php
				if ( ! empty( $args[ 'name' ] ) ) {
					if ( ! empty( $args[ 'link_attrs' ] ) ) {
						printf( '<%1$s class="name"><a %2$s>%3$s</a></%1$s>',
							$settings[ 'name_tag' ],
							$args[ 'link_attrs' ],
							esc_html( $args[ 'name' ] )
						);
					} elseif ( ! empty( $args[ 'details_url' ] ) ) {
						printf( '<%1$s class="name"><a href="%2$s">%3$s</a></%1$s>',
							$settings[ 'name_tag' ],
							esc_url( $args[ 'details_url' ] ),
							esc_html( $args[ 'name' ] )
						);
					} else {
						printf( '<%1$s class="name">%2$s</%1$s>',
							$settings[ 'name_tag' ],
							esc_html( $args[ 'name' ] )
						);
					}
				}
				if ( ! empty( $args[ 'designation' ] ) ) {
					echo '<span class="designation">' . esc_html( $args[ 'designation' ] ) . '</span>';
				}
				?>
            </div>
        </div>
		<?php
		if ( 'slider' === $settings[ 'layout' ] ) {
			echo '</div>';
		}
	}

	public function build_query() {
		$settings = $this->get_settings_for_display();

		if ( 'dynamic' !== $settings[ 'content_source' ] ) {
			return false;
		}

		$paged  = max( 1, get_query_var( 'paged' ) );
		$ppp    = (int) $settings[ 'per_page' ];
		$offset = (int) $settings[ 'offset' ];

		$args = [
			'post_type'           => 'faculty_member',
			'post_status'         => 'publish',
			'posts_per_page'      => $ppp,
			'orderby'             => $settings[ 'orderby' ],
			'order'               => $settings[ 'sort_order' ],
			'ignore_sticky_posts' => 1,
			'paged'               => $paged,
		];

		if ( $offset > 0 ) {
			$args[ 'offset' ] = $offset + ( ( $paged - 1 ) * $ppp );
		}

		if ( 'specific' === $settings[ 'members_from' ] && $settings[ 'member_ids' ] ) {
			$args[ 'post__in' ] = $settings[ 'member_ids' ];
		}

		if ( 'faculties' === $settings[ 'members_from' ] && ! empty( $settings[ 'faculty_ids' ] ) ) {
			$args[ 'meta_query' ] = [
				'relation' => 'OR',
			];

			foreach ( $settings[ 'faculty_ids' ] as $id ) {
				$args[ 'meta_query' ][] = [
					'key'     => 'rs_related_faculty_ids',
					'value'   => '"' . $id . '"',
					'compare' => 'LIKE',
				];
			}
		}

		if ( 'departments' === $settings[ 'members_from' ] && ! empty( $settings[ 'department_ids' ] ) ) {
			$args[ 'meta_query' ] = [
				'relation' => 'OR',
			];

			foreach ( $settings[ 'department_ids' ] as $id ) {
				$args[ 'meta_query' ][] = [
					'key'     => 'rs_related_department_ids',
					'value'   => '"' . $id . '"',
					'compare' => 'LIKE',
				];
			}
		}

		if ( 'programs' === $settings[ 'members_from' ] && ! empty( $settings[ 'program_ids' ] ) ) {
			$args[ 'meta_query' ] = [
				'relation' => 'OR',
			];

			foreach ( $settings[ 'program_ids' ] as $id ) {
				$args[ 'meta_query' ][] = [
					'key'     => 'rs_related_program_ids',
					'value'   => '"' . $id . '"',
					'compare' => 'LIKE',
				];
			}
		}

		if ( 'roles' === $settings[ 'members_from' ] && ! empty( $settings[ 'role_ids' ] ) ) {
			$args[ 'tax_query' ] = [
				[
					'taxonomy' => 'faculty_role',
					'field'    => 'term_id',
					'terms'    => $settings[ 'role_ids' ],
					'operator' => 'IN',
				],
			];
		}

		return new WP_Query( $args );
	}
}