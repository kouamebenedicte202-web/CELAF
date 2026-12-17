<?php

namespace RSAddons\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use RSAddons\Abstracts\Widget_Base;
use RSAddons\Traits\Button_Helper;
use RSAddons\Traits\Swiper_Config;
use WP_Query;

defined( 'ABSPATH' ) || die();

class Academic_Card extends Widget_Base {

	use Button_Helper;

	use Swiper_Config;

	public function get_title(): string {
		return __( 'RS Academic Card', 'univet-addons' );
	}

	public function widget_keywords(): array {
		return [ 'academic', 'faculty', 'program', 'department', 'univet' ];
	}

	public function widget_styles(): array {
		return [ 'rs-swiper', 'rs-academic-card' ];
	}

	public function widget_scripts(): array {
		return [ 'rs-swiper', 'rs-swiper-init', ];
	}

	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls(): void {
		// General Start
		$this->start_controls_section(
			'section_general',
			[
				'label' => esc_html__( 'General', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'style',
			[
				'label'   => esc_html__( 'Style', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'one',
				'options' => [
					'one' => esc_html__( 'Style One', 'univet-addons' ),
					'two' => esc_html__( 'Style Two', 'univet-addons' ),
				],
			]
		);
		$this->add_control(
			'layout',
			[
				'label'     => esc_html__( 'Layout', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'grid',
				'separator' => 'before',
				'options'   => [
					'grid'   => esc_html__( 'Grid', 'univet-addons' ),
					'slider' => esc_html__( 'Slider', 'univet-addons' ),
				],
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
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .grid-wrapper' => 'grid-template-columns: repeat({{SIZE}}, 1fr);'
				],
				'condition' => [
					'layout!' => 'slider'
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
					'{{WRAPPER}} .rs-academic-cards .grid-wrapper' => 'row-gap: {{ROW}}{{UNIT}}; column-gap: {{COLUMN}}{{UNIT}};',
				],
				'condition'  => [
					'layout!' => 'slider'
				]
			]
		);
		$this->end_controls_section();
		// General End

		// Query Start
		$this->start_controls_section(
			'section_program_query',
			[
				'label' => esc_html__( 'Query', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'post_type',
			[
				'label'   => esc_html__( 'Select Post Type', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'faculty',
				'options' => [
					'faculty'    => 'Faculty',
					'department' => 'Department',
					'program'    => 'Program',
					'research'   => 'Research',
				],
			]
		);
		$this->add_control(
			'post_from',
			[
				'label'   => esc_html__( 'Post From', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'all',
				'options' => [
					'all'      => esc_html__( 'All', 'univet-addons' ),
					'specific' => esc_html__( 'Specific', 'univet-addons' ),
				],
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
					'post_type' => 'faculty',
					'post_from' => 'specific',
				],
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
					'post_type' => 'department',
					'post_from' => 'specific',
				],
			]
		);
		$this->add_control(
			'program_ids',
			[
				'label'       => esc_html__( 'Select Program', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => $this->select_posts( 'program' ),
				'multiple'    => true,
				'label_block' => true,
				'condition'   => [
					'post_type' => 'program',
					'post_from' => 'specific',
				],
			]
		);
		$this->add_control(
			'research_ids',
			[
				'label'       => esc_html__( 'Select Research', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => $this->select_posts( 'research' ),
				'multiple'    => true,
				'label_block' => true,
				'condition'   => [
					'post_type' => 'research',
					'post_from' => 'specific',
				],
			]
		);
		$this->add_control(
			'per_page', [
				'label'   => esc_html__( 'Limit', 'univet-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 3,
				'min'     => - 1,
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
		// Query End

		// Thumbnail Start
		$this->start_controls_section(
			'section_thumbnail_content',
			[
				'label' => esc_html__( 'Thumbnail', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'show_thumbnail',
			[
				'label'        => esc_html__( 'Show Thumbnail', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);
		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'      => 'thumbnail',
				'default'   => 'full',
				'condition' => [
					'style!'         => 'two',
					'show_thumbnail' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'thumbnail_bg_position',
			[
				'label'     => esc_html__( 'Position', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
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
					'initial'       => esc_html__( 'Custom', 'univet-addons' ),

				],
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item' => 'background-position: {{VALUE}} !important;',
				],
				'condition' => [
					'style'          => 'two',
					'show_thumbnail' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'thumbnail_bg_x_position',
			[
				'label'      => esc_html__( 'X Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1200,
						'max' => 1200,
					],
					'%'  => [
						'min' => - 100,
						'max' => 100,
					]
				],
				'default'    => [
					'size' => 0,
				],
				'condition'  => [
					'style'                 => 'two',
					'show_thumbnail'        => 'yes',
					'thumbnail_bg_position' => [ 'initial' ],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-cards .single-item' => 'background-position: {{SIZE}}{{UNIT}} {{thumbnail_bg_y_position.SIZE}}{{wrapper_bg_y_position.UNIT}} !important;',
				],
			]
		);
		$this->add_responsive_control(
			'thumbnail_bg_y_position',
			[
				'label'      => esc_html__( 'Y Position', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 1200,
						'max' => 1200,
					],
					'%'  => [
						'min' => - 100,
						'max' => 100,
					]
				],
				'default'    => [
					'size' => 0,
				],
				'condition'  => [
					'style'                 => 'two',
					'show_thumbnail'        => 'yes',
					'thumbnail_bg_position' => [ 'initial' ],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-cards .single-item' => 'background-position: {{thumbnail_bg_x_position.SIZE}}{{thumbnail_bg_x_position.UNIT}} {{SIZE}}{{UNIT}} !important;',
				],
			]
		);
		$this->add_responsive_control(
			'thumbnail_bg_repeat',
			[
				'label'     => esc_html__( 'Repeat', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''          => esc_html__( 'Default', 'univet-addons' ),
					'no-repeat' => esc_html__( 'No-repeat', 'univet-addons' ),
					'repeat'    => esc_html__( 'Repeat', 'univet-addons' ),
					'repeat-x'  => esc_html__( 'Repeat-x', 'univet-addons' ),
					'repeat-y'  => esc_html__( 'Repeat-y', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item' => 'background-repeat: {{VALUE}} !important;',
				],
				'condition' => [
					'style'          => 'two',
					'show_thumbnail' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'thumbnail_bg_size',
			[
				'label'     => esc_html__( 'Display Size', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''        => esc_html__( 'Default', 'univet-addons' ),
					'auto'    => esc_html__( 'Auto', 'univet-addons' ),
					'cover'   => esc_html__( 'Cover', 'univet-addons' ),
					'contain' => esc_html__( 'Contain', 'univet-addons' ),
					'initial' => esc_html__( 'Custom', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item' => 'background-size: {{VALUE}} !important;',
				],
				'condition' => [
					'style'          => 'two',
					'show_thumbnail' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'thumbnail_bg_size_custom',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 3000,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					]
				],
				'default'    => [
					'size' => 100,
					'unit' => '%',
				],
				'condition'  => [
					'style'             => 'two',
					'show_thumbnail'    => 'yes',
					'thumbnail_bg_size' => [ 'initial' ],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-cards .single-item' => 'background-size: {{SIZE}}{{UNIT}} auto !important;',
				]
			]
		);
		$this->add_control(
			'overlay_ctrl_heading',
			[
				'label'     => esc_html__( 'Overlay', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
				'condition' => [
					'style'          => 'two',
					'show_thumbnail' => 'yes',
				],
			]
		);
		$this->add_responsive_control(
			'show_overlay',
			[
				'label'     => esc_html__( 'Show Overlay', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'block' => [
						'title' => esc_html__( 'Show', 'univet-addons' ),
						'icon'  => 'eicon-check',
					],
					'none'  => [
						'title' => esc_html__( 'Hide', 'univet-addons' ),
						'icon'  => 'eicon-close',
					],
				],
				'default'   => '',
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards.style-two .single-item:after' => 'display: {{VALUE}} !important;',
				],
				'condition' => [
					'style'          => 'two',
					'show_thumbnail' => 'yes',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'overlay_background',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .rs-academic-cards.style-two .single-item:after',
				'condition' => [
					'style'          => 'two',
					'show_overlay'   => 'block',
					'show_thumbnail' => 'yes',
				],
			]
		);
		$this->add_responsive_control(
			'overlay_opacity_control',
			[
				'label'     => esc_html__( 'Opacity', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 10,
						'step' => 0.1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards.style-two .single-item:after' => 'opacity: {{SIZE}};',
				],
				'condition' => [
					'style'          => 'two',
					'show_overlay'   => 'block',
					'show_thumbnail' => 'yes',
				],
			]
		);

		$this->end_controls_section();
		// Thumbnail End

		// Title & Excerpt Start
		$this->start_controls_section(
			'section_title_excerpt_content',
			[
				'label' => esc_html__( 'Title & Excerpt', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		// Title
		$this->add_control(
			'title_ctrl_heading',
			[
				'label'   => esc_html__( 'Title', 'univet-addons' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);
		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'HTML Tag', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h4',
				'options' => [
					'h1'   => esc_html__( 'H1', 'univet-addons' ),
					'h2'   => esc_html__( 'H2', 'univet-addons' ),
					'h3'   => esc_html__( 'H3', 'univet-addons' ),
					'h4'   => esc_html__( 'H4', 'univet-addons' ),
					'h5'   => esc_html__( 'H5', 'univet-addons' ),
					'h6'   => esc_html__( 'H6', 'univet-addons' ),
					'p'    => esc_html__( 'P', 'univet-addons' ),
					'div'  => esc_html__( 'Div', 'univet-addons' ),
					'span' => esc_html__( 'Span', 'univet-addons' ),
				],
			]
		);
		$this->add_responsive_control(
			'title_line_length',
			[
				'label'     => esc_html__( 'Line Length', 'fancy-post-grid' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .content-wrapper .title a' => '-webkit-line-clamp: {{SIZE}}; display: -webkit-box; -webkit-box-orient: vertical; overflow: hidden;',
				],
			]
		);

		// Excerpt
		$this->add_control(
			'excerpt_ctrl_heading',
			[
				'label'     => esc_html__( 'Excerpt', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before'
			]
		);
		$this->add_control(
			'show_excerpt',
			[
				'label'        => esc_html__( 'Show Excerpt', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);
		$this->add_responsive_control(
			'excerpt_line_length',
			[
				'label'     => esc_html__( 'Line Length', 'fancy-post-grid' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .content-wrapper .p-desc' => '-webkit-line-clamp: {{SIZE}}; display: -webkit-box; -webkit-box-orient: vertical; overflow: hidden;',
				],
				'condition' => [
					'show_excerpt' => 'yes'
				]
			]
		);
		$this->end_controls_section();
		// Title & Excerpt End

		// Button Start
		$this->start_controls_section(
			'section_button_content',
			[
				'label' => esc_html__( 'Button', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'show_button',
			[
				'label'        => esc_html__( 'Show Button', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->register_button_content_controls( [
			'conditions'    => [ 'show_button' => 'yes' ],
			'default_text'  => __( 'Read More', 'univet-addons' ),
			'link_control'  => false,
			'align_control' => false
		] );

		$this->end_controls_section();
		// Button End

		$this->start_controls_section(
			'section_gsap_widget_setting',
			[
				'label'     => esc_html__( 'GSAP Settings', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => [
					'layout' => 'grid'
				]
			]
		);

		$this->add_control(
			'gsap_fixed',
			[
				'label'        => esc_html__( 'GSAP Fix Scrolling', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);
		$this->add_control(
			'gsap_fix_at',
			[
				'label'       => esc_html__( 'Fix Cards At', 'univet-addons' ),
				'type'        => Controls_Manager::NUMBER,
				'step'        => 1,
				'placeholder' => esc_html__( '40', 'univet-addons' ),
				'condition'   => [
					'gsap_fixed' => 'yes',
				]
			]
		);
		$this->add_control(
			'gsap_fix_stop_under',
			[
				'label'       => __( 'Stop Fix Under Device', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => true,
				'options'     => [
					''       => __( 'None', 'univet-addons' ),
					'laptop' => __( 'Laptop', 'univet-addons' ),
					'tablet' => __( 'Tablet', 'univet-addons' ),
					'mobile' => __( 'Mobile', 'univet-addons' ),
				],
				'default'     => '',
				'condition'   => [
					'gsap_fixed' => 'yes',
				]
			]
		);

		$this->end_controls_section();

		// Slider Control Start
		$this->rs_sl_config_control( true );
		// Slider Control Start

		// Global Style Start
		$this->start_controls_section(
			'section_g_style',
			[
				'label' => esc_html__( 'Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'g_flex_v_align',
			[
				'label'     => esc_html__( 'Vertical Align', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [ 'title' => esc_html__( 'Top', 'univet-addons' ), 'icon' => 'eicon-align-start-v' ],
					'center'     => [ 'title' => esc_html__( 'Middle', 'univet-addons' ), 'icon' => 'eicon-align-center-v' ],
					'flex-end'   => [ 'title' => esc_html__( 'Bottom', 'univet-addons' ), 'icon' => 'eicon-align-end-v' ],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item' => 'align-items: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_flex_h_align',
			[
				'label'     => esc_html__( 'Horizontal Align', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start'    => [ 'title' => esc_html__( 'Start', 'univet-addons' ), 'icon' => 'eicon-align-start-h' ],
					'center'        => [ 'title' => esc_html__( 'Center', 'univet-addons' ), 'icon' => 'eicon-align-center-h' ],
					'flex-end'      => [ 'title' => esc_html__( 'End', 'univet-addons' ), 'icon' => 'eicon-align-end-h' ],
					'space-between' => [ 'title' => esc_html__( 'Space Between', 'univet-addons' ), 'icon' => 'eicon-justify-space-between-h' ],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item' => 'justify-content: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_flex_dir',
			[
				'label'     => esc_html__( 'Column Direction', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'row'            => [ 'title' => esc_html__( 'Row', 'univet-addons' ), 'icon' => 'eicon-justify-start-h' ],
					'row-reverse'    => [ 'title' => esc_html__( 'Row Reverse', 'univet-addons' ), 'icon' => 'eicon-wrap' ],
					'column'         => [ 'title' => esc_html__( 'Column', 'univet-addons' ), 'icon' => 'eicon-justify-start-v' ],
					'column-reverse' => [ 'title' => esc_html__( 'Column Reverse', 'univet-addons' ), 'icon' => 'eicon-wrap' ],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item' => 'flex-direction: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_flex_wrap',
			[
				'label'     => esc_html__( 'Flex Wrap', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'nowrap' => [ 'title' => esc_html__( 'No Wrap', 'univet-addons' ), 'icon' => 'eicon-nowrap' ],
					'wrap'   => [ 'title' => esc_html__( 'Wrap', 'univet-addons' ), 'icon' => 'eicon-wrap' ],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item' => 'flex-wrap: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_flex_gap',
			[
				'label'      => esc_html__( 'Gap Between', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 1000 ],
					'%'  => [ 'min' => 0, 'max' => 100 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-cards .single-item' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-cards .single-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-cards .single-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-cards .single-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_min_height',
			[
				'label'      => esc_html__( 'Min Height', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-academic-cards .single-item' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->start_controls_tabs( 'g_style_tabs' );
		$this->start_controls_tab(
			'g_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'g_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-academic-cards .single-item',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'g_border',
				'selector' => '{{WRAPPER}} .rs-academic-cards .single-item',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'g_box_shadow',
				'selector' => '{{WRAPPER}} .rs-academic-cards .single-item',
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
				'name'     => 'g_background_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-academic-cards .single-item:hover',
			]
		);
		$this->add_control(
			'g_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item:hover' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'g_box_shadow_hover',
				'selector' => '{{WRAPPER}} .rs-academic-cards .single-item:hover',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		// Global Style End

		// Thumbnail Style Start
		$this->start_controls_section(
			'section_thumbnail_style',
			[
				'label'     => esc_html__( 'Thumbnail', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'style!'         => 'two',
					'show_thumbnail' => 'yes'
				]
			]
		);
		$this->add_control(
			'thumb_ctrl_heading',
			[
				'label'   => esc_html__( 'Image', 'univet-addons' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);
		$this->add_responsive_control(
			'thumb_width',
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
					'{{WRAPPER}} .rs-academic-cards .single-item .thumb-wrapper img' => 'width: {{SIZE}}{{UNIT}}; height: auto;',
				],
			]
		);
		$this->add_responsive_control(
			'thumb_height',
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
					'{{WRAPPER}} .rs-academic-cards .single-item .thumb-wrapper img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'thumb_wrapper_ctrl_heading',
			[
				'label'     => esc_html__( 'Wrapper', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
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
					'{{WRAPPER}} .rs-academic-cards .single-item .thumb-wrapper' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'thumb_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-cards .single-item .thumb-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .rs-academic-cards .single-item .thumb-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .rs-academic-cards .single-item .thumb-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
				'selector' => '{{WRAPPER}} .rs-academic-cards .single-item .thumb-wrapper',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'thumb_border',
				'selector' => '{{WRAPPER}} .rs-academic-cards .single-item .thumb-wrapper',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'thumb_box_shadow',
				'selector' => '{{WRAPPER}} .rs-academic-cards .single-item .thumb-wrapper',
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
				'selector' => '{{WRAPPER}} .rs-academic-cards .single-item .thumb-wrapper:hover',
			]
		);
		$this->add_control(
			'thumb_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item .thumb-wrapper:hover' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'thumb_box_shadow_hover',
				'selector' => '{{WRAPPER}} .rs-academic-cards .single-item .thumb-wrapper:hover',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		// Thumbnail Style End

		// Content Wrapper Style Start
		$this->start_controls_section(
			'section_content_wrapper_style',
			[
				'label' => esc_html__( 'Content Wrapper', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'content_wrapper_text_align',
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
					'{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper' => 'text-align: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_flex_v_align',
			[
				'label'     => esc_html__( 'Vertical Align', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [ 'title' => esc_html__( 'Top', 'univet-addons' ), 'icon' => 'eicon-align-start-v' ],
					'center'     => [ 'title' => esc_html__( 'Middle', 'univet-addons' ), 'icon' => 'eicon-align-center-v' ],
					'flex-end'   => [ 'title' => esc_html__( 'Bottom', 'univet-addons' ), 'icon' => 'eicon-align-end-v' ],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper' => 'align-items: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_flex_h_align',
			[
				'label'     => esc_html__( 'Horizontal Align', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start'    => [ 'title' => esc_html__( 'Start', 'univet-addons' ), 'icon' => 'eicon-align-start-h' ],
					'center'        => [ 'title' => esc_html__( 'Center', 'univet-addons' ), 'icon' => 'eicon-align-center-h' ],
					'flex-end'      => [ 'title' => esc_html__( 'End', 'univet-addons' ), 'icon' => 'eicon-align-end-h' ],
					'space-between' => [ 'title' => esc_html__( 'Space Between', 'univet-addons' ), 'icon' => 'eicon-justify-space-between-h' ],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper' => 'justify-content: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_flex_dir',
			[
				'label'     => esc_html__( 'Column Direction', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'row'            => [ 'title' => esc_html__( 'Row', 'univet-addons' ), 'icon' => 'eicon-justify-start-h' ],
					'row-reverse'    => [ 'title' => esc_html__( 'Row Reverse', 'univet-addons' ), 'icon' => 'eicon-wrap' ],
					'column'         => [ 'title' => esc_html__( 'Column', 'univet-addons' ), 'icon' => 'eicon-justify-start-v' ],
					'column-reverse' => [ 'title' => esc_html__( 'Column Reverse', 'univet-addons' ), 'icon' => 'eicon-wrap' ],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper' => 'flex-direction: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_flex_wrap',
			[
				'label'     => esc_html__( 'Flex Wrap', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'nowrap' => [ 'title' => esc_html__( 'No Wrap', 'univet-addons' ), 'icon' => 'eicon-nowrap' ],
					'wrap'   => [ 'title' => esc_html__( 'Wrap', 'univet-addons' ), 'icon' => 'eicon-wrap' ],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper' => 'flex-wrap: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_flex_gap',
			[
				'label'      => esc_html__( 'Gap Between', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 1000 ],
					'%'  => [ 'min' => 0, 'max' => 100 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_min_height',
			[
				'label'      => esc_html__( 'Min Height', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper' => 'min-height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->start_controls_tabs( 'content_wrapper_style_tabs' );
		$this->start_controls_tab(
			'content_wrapper_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'content_wrapper_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'content_wrapper_border',
				'selector' => '{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'content_wrapper_box_shadow',
				'selector' => '{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper',
			]
		);
		$this->add_responsive_control(
			'content_wrapper_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'content_wrapper_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'content_wrapper_background_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-academic-cards .single-item:hover .content-wrapper',
			]
		);
		$this->add_control(
			'content_wrapper_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item:hover .content-wrapper' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'content_wrapper_box_shadow_hover',
				'selector' => '{{WRAPPER}} .rs-academic-cards .single-item:hover .content-wrapper',
			]
		);
		$this->add_responsive_control(
			'content_wrapper_padding_hover',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-cards .single-item:hover .content-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_margin_hover',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-cards .single-item:hover .content-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		// Content Wrapper Style End

		// Title & Excerpt Style Start
		$this->start_controls_section(
			'title_and_excerpt_style',
			[
				'label' => esc_html__( 'Title & Excerpt', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'title_style_ctrl_heading',
			[
				'label'   => esc_html__( 'Title', 'univet-addons' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper .title',
			]
		);
		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper .title a' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'title_color_hover',
			[
				'label'     => esc_html__( 'Color (Link Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper .title a:hover' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'title_color_box_hover',
			[
				'label'     => esc_html__( 'Color (Box Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item:hover .content-wrapper .title a' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_responsive_control(
			'title_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper .title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'excerpt_style_ctrl_heading',
			[
				'label'     => esc_html__( 'Excerpt', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
				'condition' => [
					'show_excerpt' => 'yes'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'excerpt_typography',
				'selector'  => '{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper .title',
				'condition' => [
					'show_excerpt' => 'yes'
				]
			]
		);
		$this->add_control(
			'excerpt_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper .p-desc' => 'color: {{VALUE}}',
				],
				'condition' => [
					'show_excerpt' => 'yes'
				]
			]
		);
		$this->add_control(
			'excerpt_color_hover',
			[
				'label'     => esc_html__( 'Color (Box Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-cards .single-item:hover .content-wrapper .p-desc' => 'color: {{VALUE}}',
				],
				'condition' => [
					'show_excerpt' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'excerpt_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-cards .single-item .content-wrapper .p-desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'  => [
					'show_excerpt' => 'yes'
				]
			]
		);
		$this->end_controls_section();
		// Title & Excerpt Style End

		// Button Style Start
		$this->start_controls_section(
			'button_style',
			[
				'label'     => esc_html__( 'Button', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_button' => 'yes'
				],
			]
		);

		$this->register_button_style_controls();

		$this->end_controls_section();
		// Button Style End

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

		// Query Start
		$paged  = max( 1, get_query_var( 'paged' ) );
		$ppp    = (int) $settings[ 'per_page' ];
		$offset = (int) $settings[ 'offset' ];

		$args = [
			'post_type'           => $settings[ 'post_type' ],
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

		if ( 'specific' === $settings[ 'post_from' ] ) {
			switch ( $settings[ 'post_type' ] ) {
				case 'research':
					if ( ! empty( $settings[ 'research_ids' ] ) ) {
						$args[ 'post__in' ] = $settings[ 'research_ids' ];
					}
					break;
				case 'program':
					if ( ! empty( $settings[ 'program_ids' ] ) ) {
						$args[ 'post__in' ] = $settings[ 'program_ids' ];
					}
					break;
				case 'department':
					if ( ! empty( $settings[ 'department_ids' ] ) ) {
						$args[ 'post__in' ] = $settings[ 'department_ids' ];
					}
					break;
				case 'faculty':
					if ( ! empty( $settings[ 'faculty_ids' ] ) ) {
						$args[ 'post__in' ] = $settings[ 'faculty_ids' ];
					}
					break;
			}
		}

		$query = new WP_Query( $args );

		if ( ! $query->have_posts() ) {
			echo '<span>' . esc_html__( 'Sorry, no post found.', 'univet-addons' ) . '</span>';

			return;
		}

		$this->add_render_attribute( 'wrapper', [
			'class' => 'rs-academic-cards style-' . $settings[ 'style' ],
		] );

		$this->add_render_attribute( 'inner_wrapper', [
			'class' => ( 'slider' === $layout ) ? 'swiper-wrapper' : 'grid-wrapper'
		] );

		if ( 'yes' === $settings[ 'gsap_fixed' ] && 'grid' === $layout ) {
			$this->add_render_attribute( 'inner_wrapper', 'class', 'gsap-fixed-yes' );
			if ( ! empty( $settings[ 'gsap_fix_at' ] ) ) {
				$this->add_render_attribute( 'inner_wrapper', 'class', 'start-' . $settings[ 'gsap_fix_at' ] );
			}
			if ( ! empty( $settings[ 'gsap_fix_stop_under' ] ) ) {
				$this->add_render_attribute( 'inner_wrapper', 'data-stop-under', $settings[ 'gsap_fix_stop_under' ] );
			}
		}

		if ( 'slider' === $layout ) {
			echo '<div ' . $this->get_render_attribute_string( 'main' ) . '>'; // Slider Main Open
		}
		?>
        <div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
            <div <?php $this->print_render_attribute_string( 'inner_wrapper' ); ?>>
				<?php
				while ( $query->have_posts() ): $query->the_post();
					echo ( 'slider' === $layout ) ? '<div class="swiper-slide">' : '';
					$id = get_the_ID();

					$title   = get_the_title();
					$excerpt = get_the_excerpt();

					switch ( $settings[ 'style' ] ) {
						case 'two':
							include RSADDONS_INCLUDES . 'widgets/templates/academic-card/two.php';
							break;
						default:
							include RSADDONS_INCLUDES . 'widgets/templates/academic-card/one.php';
							break;
					}
					echo ( 'slider' === $layout ) ? '</div>' : '';
				endwhile;
				wp_reset_postdata();
				?>
            </div>
        </div>
		<?php if ( 'slider' === $layout ) :
			$this->rs_render_sl_nav_content();

			echo '</div>'; // Slider Main Closed
		else :
			if ( 'yes' === $settings[ 'show_pagination' ] ) :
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
		endif;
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
}
