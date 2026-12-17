<?php

namespace RSAddons\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Utils;
use RSAddons\Abstracts\Widget_Base;
use RSAddons\Traits\Button_Helper;
use WP_Query;

defined( 'ABSPATH' ) || die();

class Academic_Filter extends Widget_Base {

	use Button_Helper;

	public function get_title(): string {
		return esc_html__( 'RS Academic Filter', 'univet-addons' );
	}

	public function widget_keywords(): array {
		return [ 'academic', 'program', 'faculties', 'departments' ];
	}

	public function widget_styles(): array {
		return [ 'rs-academic-filter' ];
	}

	public function widget_scripts(): array {
		return [ 'rs-academic-filter' ];
	}

	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_widget_general',
			[
				'label' => esc_html__( 'General Query', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'filter_for',
			[
				'label'       => esc_html__( 'Filter For', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => false,
				'options'     => [
					'program'    => esc_html__( 'Programs', 'univet-addons' ),
					'department' => esc_html__( 'Departments', 'univet-addons' ),
					'faculty'    => esc_html__( 'Faculties', 'univet-addons' ),
				],
				'default'     => 'program',
			]
		);

		$this->add_control(
			'query_heading',
			[
				'label'     => esc_html__( 'Query', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'per_page', [
				'label'   => esc_html__( 'Limit Item', 'univet-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 6,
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

		$this->end_controls_section();

		$this->start_controls_section(
			'section_filter_sidebar',
			[
				'label' => esc_html__( 'Filter Sidebar', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_sidebar',
			[
				'label'        => esc_html__( 'Show Sidebar', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'filter_sidebar_title',
			[
				'label'       => esc_html__( 'Sidebar Title', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => false,
				'default'     => esc_html__( 'Filter By', 'univet-addons' ),
				'placeholder' => esc_html__( 'Enter sidebar title', 'univet-addons' ),
				'condition'   => [
					'show_sidebar' => 'yes'
				]
			]
		);

		$this->add_control(
			'criteria_faculties_heading',
			[
				'label'     => esc_html__( 'By Faculties', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
				'condition' => [
					'show_sidebar' => 'yes',
					'filter_for'   => [ 'department', 'program' ],
				]
			]
		);

		$this->add_control(
			'criteria_faculties',
			[
				'label'        => esc_html__( 'Enable Faculties', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [
					'show_sidebar' => 'yes',
					'filter_for'   => [ 'department', 'program' ],
				]
			]
		);

		$this->add_control(
			'criteria_faculties_title',
			[
				'label'       => esc_html__( 'Title', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => false,
				'default'     => esc_html__( 'Faculties', 'univet-addons' ),
				'condition'   => [
					'show_sidebar'       => 'yes',
					'filter_for'         => [ 'department', 'program' ],
					'criteria_faculties' => 'yes'
				]
			]
		);

		$this->add_control(
			'criteria_faculties_from',
			[
				'label'       => esc_html__( 'Faculties From', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => false,
				'options'     => [
					'all'      => esc_html__( 'All', 'univet-addons' ),
					'specific' => esc_html__( 'Specific', 'univet-addons' ),
				],
				'default'     => 'all',
				'condition'   => [
					'show_sidebar'       => 'yes',
					'filter_for'         => [ 'department', 'program' ],
					'criteria_faculties' => 'yes'
				]
			]
		);

		$this->add_control(
			'criteria_faculties_ids',
			[
				'label'       => esc_html__( 'Select Faculties', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'label_block' => true,
				'options'     => $this->select_posts( 'faculty' ),
				'multiple'    => true,
				'condition'   => [
					'show_sidebar'            => 'yes',
					'filter_for'              => [ 'department', 'program' ],
					'criteria_faculties'      => 'yes',
					'criteria_faculties_from' => 'specific'
				]
			]
		);

		$this->add_control(
			'criteria_departments_heading',
			[
				'label'     => esc_html__( 'By Departments', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
				'condition' => [
					'show_sidebar' => 'yes',
					'filter_for'   => [ 'program' ],
				]
			]
		);

		$this->add_control(
			'criteria_departments',
			[
				'label'        => esc_html__( 'Enable Departments', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [
					'show_sidebar' => 'yes',
					'filter_for'   => [ 'program' ],
				],
			]
		);

		$this->add_control(
			'criteria_departments_title',
			[
				'label'       => esc_html__( 'Title', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => false,
				'default'     => esc_html__( 'Departments', 'univet-addons' ),
				'condition'   => [
					'show_sidebar'         => 'yes',
					'filter_for'           => [ 'program' ],
					'criteria_departments' => 'yes'
				]
			]
		);

		$this->add_control(
			'criteria_departments_from',
			[
				'label'       => esc_html__( 'Departments From', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => false,
				'options'     => [
					'all'      => esc_html__( 'All', 'univet-addons' ),
					'specific' => esc_html__( 'Specific', 'univet-addons' ),
				],
				'default'     => 'all',
				'condition'   => [
					'show_sidebar'         => 'yes',
					'filter_for'           => [ 'program' ],
					'criteria_departments' => 'yes'
				]
			]
		);

		$this->add_control(
			'criteria_departments_ids',
			[
				'label'       => esc_html__( 'Select Departments', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'label_block' => true,
				'options'     => $this->select_posts( 'department' ),
				'multiple'    => true,
				'condition'   => [
					'show_sidebar'              => 'yes',
					'filter_for'                => [ 'program' ],
					'criteria_departments'      => 'yes',
					'criteria_departments_from' => 'specific'
				]
			]
		);

		$this->add_control(
			'criteria_level_heading',
			[
				'label'     => esc_html__( 'By Program Level', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
				'condition' => [
					'show_sidebar' => 'yes',
					'filter_for'   => [ 'program' ],
				]
			]
		);

		$this->add_control(
			'criteria_levels',
			[
				'label'        => esc_html__( 'Enable Program Level', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [
					'show_sidebar' => 'yes',
					'filter_for'   => [ 'program' ],
				],
			]
		);

		$this->add_control(
			'criteria_levels_title',
			[
				'label'       => esc_html__( 'Title', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => false,
				'default'     => esc_html__( 'Program Level', 'univet-addons' ),
				'condition'   => [
					'show_sidebar'    => 'yes',
					'filter_for'      => [ 'program' ],
					'criteria_levels' => 'yes'
				]
			]
		);

		$this->add_control(
			'criteria_levels_from',
			[
				'label'       => esc_html__( 'Levels From', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => false,
				'options'     => [
					'all'      => esc_html__( 'All', 'univet-addons' ),
					'specific' => esc_html__( 'Specific', 'univet-addons' ),
				],
				'default'     => 'all',
				'condition'   => [
					'show_sidebar'    => 'yes',
					'filter_for'      => [ 'program' ],
					'criteria_levels' => 'yes'
				]
			]
		);

		$this->add_control(
			'criteria_levels_ids',
			[
				'label'       => esc_html__( 'Select Levels', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'label_block' => true,
				'options'     => $this->select_taxonomies( 'program-level' ),
				'multiple'    => true,
				'condition'   => [
					'show_sidebar'         => 'yes',
					'filter_for'           => [ 'program' ],
					'criteria_levels'      => 'yes',
					'criteria_levels_from' => 'specific'
				]
			]
		);

		$this->add_control(
			'criteria_other_settings',
			[
				'label'     => esc_html__( 'List Settings', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
				'condition' => [
					'show_sidebar' => 'yes',
				]
			]
		);

		$this->add_control(
			'criteria_list_init_cont',
			[
				'label'     => esc_html__( 'Initial Count', 'univet-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0,
				'max'       => 50,
				'step'      => 1,
				'default'   => 5,
				'condition' => [
					'show_sidebar' => 'yes',
				]
			]
		);

		$this->add_control(
			'criteria_show_more_text',
			[
				'label'       => esc_html__( 'Show More Text', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => false,
				'default'     => esc_html__( 'Show More', 'univet-addons' ),
				'ai'          => false,
				'condition'   => [
					'show_sidebar' => 'yes',
				]
			]
		);

		$this->add_control(
			'criteria_show_less_text',
			[
				'label'       => esc_html__( 'Show Less Text', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => false,
				'default'     => esc_html__( 'Show Less', 'univet-addons' ),
				'ai'          => false,
				'condition'   => [
					'show_sidebar' => 'yes',
				]
			]
		);

		$this->add_control(
			'reset_button_heading',
			[
				'label'     => esc_html__( 'Reset Button', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
				'condition' => [
					'show_sidebar' => 'yes',
				]
			]
		);

		$this->add_control(
			'show_filter_reset',
			[
				'label'        => esc_html__( 'Show Button', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [
					'show_sidebar' => 'yes',
				]
			]
		);

		$this->add_control(
			'filter_reset_btn_text',
			[
				'label'       => esc_html__( 'Button Text', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => false,
				'default'     => esc_html__( 'Reset', 'univet-addons' ),
				'condition'   => [
					'show_sidebar'      => 'yes',
					'show_filter_reset' => 'yes'
				]
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_other_settings',
			[
				'label' => esc_html__( 'Others Settings', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'filter_area_title',
			[
				'label'       => esc_html__( 'Filter Area Title', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Academic Area', 'univet-addons' ),
			]
		);

		$this->add_control(
			'filter_area_title_tag',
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
				'default' => 'h3',
			]
		);

		$this->add_control(
			'filter_result_heading',
			[
				'label'     => esc_html__( 'Filter Result', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
			]
		);

		$this->add_control(
			'show_filter_result',
			[
				'label'        => esc_html__( 'Show Result', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'filter_result_text',
			[
				'label'       => esc_html__( 'Result Text', 'univet-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'default'     => esc_html__( 'Total {count} results found', 'univet-addons' ),
				'rows'        => 3,
				'condition'   => [
					'show_filter_result' => 'yes',
				],
			]
		);

		$this->add_control(
			'filter_no_result_heading',
			[
				'label'     => esc_html__( 'No Result Text', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
			]
		);

		$this->add_control(
			'no_result_text',
			[
				'label'       => esc_html__( 'No Result Text', 'univet-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'rows'        => 3,
				'default'     => esc_html__( 'No Result Found', 'univet-addons' ),
			]
		);

		$this->add_control(
			'criteria_search_heading',
			[
				'label'     => esc_html__( 'Search Form', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'criteria_search',
			[
				'label'        => esc_html__( 'Enable Search', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'criteria_search_placeholder',
			[
				'label'       => esc_html__( 'Placeholder', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => false,
				'default'     => esc_html__( 'Enter keyword', 'univet-addons' ),
				'placeholder' => esc_html__( 'Search Placeholder', 'univet-addons' ),
				'condition'   => [
					'criteria_search' => 'yes'
				]
			]
		);

		$this->add_control(
			'search_icon',
			[
				'label'       => esc_html__( 'Search Icon', 'univet-addons' ),
				'type'        => Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
				'default'     => [
					'value'   => 'fas fa-search',
					'library' => 'fa-solid',
				],
				'condition'   => [
					'criteria_search' => 'yes'
				]
			]
		);

		$this->add_control(
			'filter_load_more_heading',
			[
				'label'     => esc_html__( 'Load More', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'enable_load_more',
			[
				'label'        => esc_html__( 'Enable Load More', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'load_more_btn_text',
			[
				'label'       => esc_html__( 'Button Text', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => false,
				'default'     => esc_html__( 'Load More', 'univet-addons' ),
				'placeholder' => esc_html__( 'Search Placeholder', 'univet-addons' ),
				'condition'   => [
					'enable_load_more' => 'yes'
				]
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_card_settings',
			[
				'label' => esc_html__( 'Filter Cards', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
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
				'label'        => esc_html__( 'Show Excerpt?', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'excerpt_word',
			[
				'label'     => esc_html__( 'Excerpt Length', 'univet-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 12,
				'condition' => [
					'show_excerpt' => 'yes',
				],
			]
		);

		$this->add_control(
			'show_thumbnail',
			[
				'label'        => esc_html__( 'Show Thumbnail?', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'      => 'thumbnail',
				'default'   => 'large',
				'exclude'   => [
					'custom',
				],
				'condition' => [
					'show_thumbnail' => 'yes',
				],
			]
		);

		$this->add_control(
			'show_meta',
			[
				'label'        => esc_html__( 'Show Meta', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'grid_col_heading',
			[
				'label'     => esc_html__( 'Grid Settings', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'item_gird_column',
			[
				'label'     => esc_html__( 'Column', 'univet-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 10,
				'step'      => 1,
				'selectors' => [
					'{{WRAPPER}} .filter-items-wrapper' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));'
				]
			]
		);

		$this->add_responsive_control(
			'item_gird_gap',
			[
				'label'      => esc_html__( 'Item Gaps', 'univet-addons' ),
				'type'       => Controls_Manager::GAPS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-items-wrapper' => 'row-gap: {{ROW}}{{UNIT}}; column-gap: {{COLUMN}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_button_content',
			[
				'label' => esc_html__( 'Cards Button', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'show_read_more_btn',
			[
				'label'        => esc_html__( 'Show Button', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->register_button_content_controls( [
			'conditions'    => [ 'show_read_more_btn' => 'yes' ],
			'default_text'  => __( 'Read More', 'univet-addons' ),
			'link_control'  => false,
			'align_control' => false
		] );

		$this->end_controls_section();

		$this->start_controls_section(
			'section_filter_top_bar',
			[
				'label' => esc_html__( 'Filter Topbar', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'topbar_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-top-bar' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'topbar_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-top-bar' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'topbar_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .filter-top-bar',
			]
		);

		$this->add_responsive_control(
			'topbar_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-top-bar' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'filter_area_title_heading',
			[
				'label'     => esc_html__( 'Filter Area Title', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
			]
		);

		$this->add_control(
			'filter_area_title_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .filter-area-title' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'filter_area_title_typo',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .filter-area-title',
			]
		);

		$this->add_control(
			'search_form_heading_s',
			[
				'label'     => esc_html__( 'Search Form', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
				'condition' => [
					'criteria_search' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'search_area_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-search-wrap' => 'width: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'criteria_search' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'search_area_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-search-wrap .filter-search-input' => 'height: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'criteria_search' => 'yes'
				]
			]
		);

		$this->add_control(
			'search_area_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .filter-search-wrap .filter-search-input' => 'color: {{VALUE}}',
				],
				'condition' => [
					'criteria_search' => 'yes'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'search_area_typo',
				'label'     => esc_html__( 'Typography', 'univet-addons' ),
				'selector'  => '{{WRAPPER}} .filter-search-wrap .filter-search-input',
				'condition' => [
					'criteria_search' => 'yes'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'search_area_border',
				'label'     => esc_html__( 'Border', 'univet-addons' ),
				'selector'  => '{{WRAPPER}} .filter-search-wrap .filter-search-input',
				'condition' => [
					'criteria_search' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'search_area_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-search-wrap .filter-search-input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'  => [
					'criteria_search' => 'yes'
				]
			]
		);

		$this->add_control(
			'result_text_heading_s',
			[
				'label'     => esc_html__( 'Result Text', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
				'condition' => [
					'show_filter_result' => 'yes'
				]
			]
		);

		$this->add_control(
			'result_text_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .filter-result' => 'color: {{VALUE}}',
				],
				'condition' => [
					'show_filter_result' => 'yes'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'result_text_typo',
				'label'     => esc_html__( 'Typography', 'univet-addons' ),
				'selector'  => '{{WRAPPER}} .filter-result',
				'condition' => [
					'show_filter_result' => 'yes'
				]
			]
		);


		$this->add_control(
			'result_text_count_color',
			[
				'label'     => esc_html__( 'Count Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .filter-result span' => 'color: {{VALUE}}',
				],
				'condition' => [
					'show_filter_result' => 'yes'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'result_text_count_typo',
				'label'     => esc_html__( 'Count Typography', 'univet-addons' ),
				'selector'  => '{{WRAPPER}} .filter-result span',
				'condition' => [
					'show_filter_result' => 'yes'
				]
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_sidebar_style',
			[
				'label' => esc_html__( 'Filter Sidebar', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'sidebar_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-sidebar' => 'width: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'sidebar_toggle_style',
			[
				'label'        => esc_html__( 'Sidebar Toggle', 'univet-addons' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'None', 'univet-addons' ),
				'label_on'     => esc_html__( 'Custom', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->start_popover();

		$this->add_responsive_control(
			'sidebar_toggle_w',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-filter-area .filter-toggle-btn' => 'width: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'sidebar_toggle_h',
			[
				'label'      => esc_html__( 'height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-filter-area .filter-toggle-btn' => 'height: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'sidebar_toggle_f',
			[
				'label'      => esc_html__( 'Font Size', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-filter-area .filter-toggle-btn' => 'font-size: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'sidebar_toggle_b',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .rs-academic-filter-area .filter-toggle-btn',
			]
		);

		$this->add_responsive_control(
			'sidebar_toggle_b_r',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-academic-filter-area .filter-toggle-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'sidebar_toggle_c',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-filter-area .filter-toggle-btn' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'sidebar_toggle_bg',
			[
				'label'     => esc_html__( 'Background', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-filter-area .filter-toggle-btn' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'sidebar_toggle_c_h',
			[
				'label'     => esc_html__( 'Color(Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-filter-area .filter-toggle-btn:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'sidebar_toggle_bg_h',
			[
				'label'     => esc_html__( 'Background(Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-filter-area .filter-toggle-btn:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->end_popover();

		$this->add_responsive_control(
			'sidebar_gap',
			[
				'label'     => esc_html__( 'Gap', 'univet-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'selectors' => [
					'{{WRAPPER}} .rs-academic-filter-area' => 'gap: {{SIZE}}px',
				],
			]
		);

		$this->add_responsive_control(
			'sidebar_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-sidebar' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);


		$this->add_control(
			'sidebar_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .filter-sidebar' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'sidebar_title_heading',
			[
				'label'     => esc_html__( 'Sidebar Title', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'sidebar_title_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .sidebar-title' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'sidebar_title_typo',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .sidebar-title',
			]
		);

		$this->add_control(
			'sidebar_divider_color',
			[
				'label'     => esc_html__( 'Divider Color 1', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .sidebar-title' => 'border-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'sidebar_divider_color_2',
			[
				'label'     => esc_html__( 'Divider Color 2', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .sidebar-title::before' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'filter_criteria_heading',
			[
				'label'     => esc_html__( 'Filter Criteria', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);

		$this->add_control(
			'criteria_title_color',
			[
				'label'     => esc_html__( 'Title Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .criteria-title' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'criteria_title_typo',
				'label'    => esc_html__( 'Title Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .criteria-title',
			]
		);

		$this->add_control(
			'criteria_list_color',
			[
				'label'     => esc_html__( 'List Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .criteria-checkboxes label' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'criteria_list_typo',
				'label'    => esc_html__( 'List Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .criteria-checkboxes label',
			]
		);

		$this->add_responsive_control(
			'criteria_checkcards_size',
			[
				'label'     => esc_html__( 'Checkbox Size', 'univet-addons' ),
				'type'      => Controls_Manager::NUMBER,
				'selectors' => [
					'{{WRAPPER}} .criteria-checkboxes input[type="checkbox"]' => 'width: {{SIZE}}px; height: {{SIZE}}px',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_filter_cards_style',
			[
				'label' => esc_html__( 'Filter Cards', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'cards_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'cards_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .filter-item',
			]
		);

		$this->add_responsive_control(
			'cards_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'cards_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .filter-item',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'cards_shadow',
				'selector' => '{{WRAPPER}} .filter-item',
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
					'start'  => [
						'title' => esc_html__( 'Left', 'univet-addons' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'univet-addons' ),
						'icon'  => 'eicon-text-align-center',
					],
					'end'    => [
						'title' => esc_html__( 'Right', 'univet-addons' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .filter-item'            => 'text-align: {{VALUE}}',
					'{{WRAPPER}} .filter-item .item-meta' => 'justify-content: {{VALUE}}'
				],
			]
		);

		$this->add_responsive_control(
			'cards_col_direction',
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
					'{{WRAPPER}} .filter-item' => 'flex-direction: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'cards_justify_content',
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
					'{{WRAPPER}} .filter-item' => 'justify-content: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'cards_align_items',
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
					'{{WRAPPER}} .filter-item' => 'align-items: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_cards_content_style',
			[
				'label' => esc_html__( 'Cards Content', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'content_area_padding',
			[
				'label'      => esc_html__( 'Content Area Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-item .item-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'title_style_heading',
			[
				'label'     => esc_html__( 'Title', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .filter-item .item-title' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .filter-item .item-title',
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
					'{{WRAPPER}} .filter-item .item-desc' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'excerpt_typography',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .filter-item .item-desc',
			]
		);

		$this->add_responsive_control(
			'desc_top_gap',
			[
				'label'      => esc_html__( 'Top Spacing', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-item .item-desc' => 'margin-top: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'meta_style_heading',
			[
				'label'     => esc_html__( 'Meta', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'meta_top_spacing',
			[
				'label'      => esc_html__( 'Top Spacing', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-item .item-meta' => 'margin-top: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_responsive_control(
			'meta_item_padding',
			[
				'label'      => esc_html__( 'Item Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-item .item-meta li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'meta_item_color',
			[
				'label'     => esc_html__( 'Item Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .filter-item .item-meta li a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'meta_item_color_h',
			[
				'label'     => esc_html__( 'Item Color(Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .filter-item .item-meta li a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'meta_item_typo',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .filter-item .item-meta li',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'meta_item_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .filter-item .item-meta li',
			]
		);

		$this->add_responsive_control(
			'meta_item_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-item .item-meta li' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'post_thumb_section',
			[
				'label' => esc_html__( 'Cards Thumbnail', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'thumb_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-item .item-thumbnail' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'thumb_size',
			[
				'label'        => esc_html__( 'Thumb Size', 'univet-addons' ),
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
					'{{WRAPPER}} .filter-item .item-thumbnail' => 'width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'thumb_size' => 'yes'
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
					'{{WRAPPER}} .filter-item .item-thumbnail' => 'height: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'thumb_size' => 'yes'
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
					'{{WRAPPER}} .filter-item .item-thumbnail img' => 'object-fit: {{VALUE}};',
				],
				'condition' => [
					'thumb_size' => 'yes'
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
					'{{WRAPPER}} .filter-item .item-thumbnail img' => 'object-position: {{VALUE}};',
				],
				'condition' => [
					'thumb_size' => 'yes'
				]
			]
		);

		$this->end_popover();

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'thumb_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .filter-item .item-thumbnail',
			]
		);

		$this->add_responsive_control(
			'thumb_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-item .item-thumbnail' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'thumb_cards_shadow',
				'selector' => '{{WRAPPER}} .filter-item .item-thumbnail',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_button_style',
			[
				'label'     => esc_html__( 'Cards Button', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_read_more_btn' => 'yes'
				],
			]
		);

		$this->register_button_style_controls();

		$this->end_controls_section();

		$this->start_controls_section(
			'section_load_more_btn_style',
			[
				'label'     => esc_html__( 'Load More', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'enable_load_more' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'load_more_space_top',
			[
				'label'      => esc_html__( 'Space Top', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-load-more-wrap' => 'margin-top: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'load_more_typo',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .filter-load-more',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'load_more_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .filter-load-more',
			]
		);

		$this->add_responsive_control(
			'load_more_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .filter-load-more' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'load_more_style_tabs' );

		$this->start_controls_tab(
			'load_more_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);

		$this->add_control(
			'load_more_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .filter-load-more' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'load_more_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .filter-load-more' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'load_more_shadow',
				'selector' => '{{WRAPPER}} .filter-load-more',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'load_more_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);

		$this->add_control(
			'load_more_color_h',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .filter-load-more:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'load_more_bg_color_h',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .filter-load-more:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'load_more_border_color_h',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .filter-load-more:hover' => 'border-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'load_more_shadow_h',
				'selector' => '{{WRAPPER}} .filter-load-more:hover',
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

		$filter_args = [
			'post_type'           => $settings[ 'filter_for' ],
			'post_status'         => 'publish',
			'posts_per_page'      => $settings[ 'per_page' ],
			'orderby'             => $settings[ 'orderby' ],
			'order'               => $settings[ 'sort_order' ],
			'ignore_sticky_posts' => 1,
		];

		$filter_query = new WP_Query( $filter_args );
		$total_posts  = $filter_query->found_posts;
		$total_pages  = $filter_query->max_num_pages;

		$req_settings = [
			'filter_for'          => $settings[ 'filter_for' ],
			'per_page'            => $settings[ 'per_page' ],
			'orderby'             => $settings[ 'orderby' ],
			'sort_order'          => $settings[ 'sort_order' ],
			'no_result_text'      => $settings[ 'no_result_text' ],
			'show_thumbnail'      => $settings[ 'show_thumbnail' ],
			'thumbnail_size'      => $settings[ 'thumbnail_size' ],
			'title_tag'           => $settings[ 'title_tag' ],
			'show_meta'           => $settings[ 'show_meta' ],
			'show_excerpt'        => $settings[ 'show_excerpt' ],
			'excerpt_word'        => $settings[ 'excerpt_word' ],
			'show_read_more_btn'  => $settings[ 'show_read_more_btn' ],
			'trait_btn_style'     => $settings[ 'trait_btn_style' ],
			'trait_btn_icon_anim' => $settings[ 'trait_btn_icon_anim' ],
			'trait_btn_text_anim' => $settings[ 'trait_btn_text_anim' ],
			'trait_btn_icon'      => $settings[ 'trait_btn_icon' ],
			'trait_btn_text'      => $settings[ 'trait_btn_text' ]
		];

		$filter_config = [
			'nonce'    => wp_create_nonce( 'rs_academic_filter_nonce' ),
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'settings' => $req_settings
		];
		?>
        <div class="rs-academic-filter-area"
             data-widget-id="<?php echo esc_attr( $this->get_id() ); ?>"
             data-config="<?php echo esc_attr( wp_json_encode( $filter_config ) ); ?>"
        >
			<?php if ( 'yes' === $settings[ 'show_sidebar' ] ) : ?>
                <div class="filter-sidebar-overly"></div>
                <div class="filter-sidebar">
                    <h4 class="sidebar-title">
						<?php echo esc_html( $settings[ 'filter_sidebar_title' ] ); ?>
						<?php if ( 'yes' === $settings[ 'show_filter_reset' ] ) : ?>
                            <span class="filter-reset-btn" style="display: none;">
                            <?php echo esc_html( $settings[ 'filter_reset_btn_text' ] ); ?>
                        </span>
						<?php endif; ?>
                    </h4>
					<?php
					$this->render_filter_criteria( 'faculties', 'faculty', 'post' );
					$this->render_filter_criteria( 'departments', 'department', 'post' );
					$this->render_filter_criteria( 'levels', 'program-level', 'taxonomy' );
					?>
                </div>
			<?php endif; ?>

            <div class="filter-content">
                <div class="filter-top-bar">
					<?php
					if ( 'yes' === $settings[ 'show_sidebar' ] ) {
						echo '<button class="filter-toggle-btn"><i class="ri-menu-2-fill"></i></button>';
					}
					if ( ! empty( $settings[ 'filter_area_title' ] ) ) {
						printf( '<%1$s class="filter-area-title">%2$s</%1$s>',
							Utils::validate_html_tag( $settings[ 'filter_area_title_tag' ] ),
							esc_html( $settings[ 'filter_area_title' ] )
						);
					}
					?>
					<?php if ( 'yes' === $settings[ 'show_filter_result' ] ) : ?>
                        <span class="filter-result">
                            <?php
                            $result_text = str_replace( '{count}', '<span class="result-count">' . esc_html( $total_posts ) . '</span>', $settings[ 'filter_result_text' ] );
                            echo $result_text
                            ?>
                        </span>
					<?php endif; ?>
					<?php if ( 'yes' === $settings[ 'criteria_search' ] ) : ?>
                        <span class="filter-search-wrap">
                            <input
                                    class="filter-search-input"
                                    type="text"
                                    placeholder="<?php echo esc_attr( $settings[ 'criteria_search_placeholder' ] ); ?>"
                            >
                            <?php if ( ! empty( $settings[ 'search_icon' ][ 'value' ] ) ) : ?>
                                <span class="search-icon">
                                    <?php Icons_Manager::render_icon( $settings[ 'search_icon' ] ); ?>
                                </span>
                            <?php endif; ?>
                        </span>
					<?php endif; ?>
                </div>

                <div class="filter-items-wrapper">
					<?php
					if ( $filter_query->have_posts() ) {
						while ( $filter_query->have_posts() ) : $filter_query->the_post();
							$this->render_filter_item( $req_settings );
						endwhile;
					} else {
						echo '<p class="filter-no-results">' . esc_html( $settings[ 'no_result_text' ] ) . '</p>';
					}
					wp_reset_postdata();
					?>
                </div>

				<?php if ( $total_pages > 1 && 'yes' === $settings[ 'enable_load_more' ] ) : ?>
                    <div class="filter-load-more-wrap">
                        <button class="filter-load-more" data-page="1" data-total-pages="<?php echo esc_attr( $total_pages ); ?>">
	                        <span class="button-text">
                                <?php echo esc_html( $settings[ 'load_more_btn_text' ] ); ?>
                            </span>
                        </button>
                    </div>
				<?php endif; ?>
            </div>
        </div>
		<?php
	}

	protected function render_filter_item( $settings ): void {
		$id            = get_the_ID();
		$faculty_id    = get_post_meta( $id, 'rs_related_faculty_id', true );
		$department_id = get_post_meta( $id, 'rs_related_department_id', true );
		?>
        <div class="filter-item">
			<?php if ( has_post_thumbnail() && 'yes' === $settings[ 'show_thumbnail' ] ) : ?>
                <div class="item-thumbnail">
					<?php
					echo '<a href="' . esc_url( get_the_permalink() ) . '">';
                    the_post_thumbnail( $settings[ 'thumbnail_size' ] );
					echo '</a>';
                    ?>
                </div>
			<?php endif; ?>
            <div class="item-content">
				<?php
				printf( '<%1$s class="item-title"><a href="%2$s">%3$s</a></%1$s>',
					Utils::validate_html_tag( $settings[ 'title_tag' ] ),
					esc_url( get_the_permalink() ),
					esc_html( get_the_title() )
				);
				if ( 'yes' === $settings[ 'show_meta' ] ) : ?>
                    <ul class="item-meta">
						<?php if ( $faculty_id ) : ?>
                            <li>
                                <a href="<?php echo esc_url( get_the_permalink( $faculty_id ) ); ?>">
									<?php echo esc_html( get_the_title( $faculty_id ) ); ?>
                                </a>
                            </li>
						<?php endif; ?>
						<?php if ( $department_id ) : ?>
                            <li>
                                <a href="<?php echo esc_url( get_the_permalink( $department_id ) ); ?>">
									<?php echo esc_html( get_the_title( $department_id ) ); ?>
                                </a>
                            </li>
						<?php endif; ?>
                    </ul>
				<?php endif;
				if ( 'yes' === $settings[ 'show_excerpt' ] && has_excerpt() ) :
					$the_excerpt = wp_trim_words( get_the_excerpt(), $settings[ 'excerpt_word' ], '...' );
					?>
                    <p class="item-desc">
						<?php echo esc_html( $the_excerpt ); ?>
                    </p>
				<?php endif; ?>
				<?php
				if ( 'yes' === $settings[ 'show_read_more_btn' ] ) {
					$this->render_button( [
						'dynamic_url' => get_the_permalink()
					] );
				} ?>
            </div>
        </div>
		<?php
	}

	protected function render_filter_criteria( $criteria_key, $source_key, $source_type = 'post' ): void {
		$settings = $this->get_settings_for_display();

		if ( 'yes' !== $settings[ "criteria_{$criteria_key}" ] ) {
			return;
		}

		$items       = $this->get_filter_items( $criteria_key, $source_key, $source_type, $settings );
		$items_count = count( $items );
		$show_limit  = $settings[ 'criteria_list_init_cont' ] ?? 5;
		?>
        <div class="filter-criteria">
			<?php
			if ( ! empty( $settings[ "criteria_{$criteria_key}_title" ] ) ) {
				echo '<h5 class="criteria-title">' . esc_html( $settings[ "criteria_{$criteria_key}_title" ] ) . '</h5>';
			}
			?>
            <ul class="criteria-checkboxes">
				<?php
				foreach ( $items as $index => $item ) :
					$item_id = $source_type === 'taxonomy' ? $item->term_id : $item->ID;
					$item_name = $source_type === 'taxonomy' ? $item->name : $item->post_title;
					$is_hidden = '';
					if ( $index >= $show_limit ) {
						$is_hidden = 'style=display:none;';
					}
					?>
                    <li class="criteria-item" <?php echo esc_attr( $is_hidden ) ?>>
                        <label for="<?php echo esc_attr( "{$source_key}-{$item_id}" ); ?>">
                            <input
                                    type="checkbox"
                                    name="<?php echo esc_attr( $criteria_key ); ?>"
                                    value="<?php echo esc_attr( $item_id ); ?>"
                                    id="<?php echo esc_attr( "{$source_key}-{$item_id}" ); ?>"
                            >
							<?php echo esc_html( $item_name ); ?>
                        </label>
                    </li>
				<?php endforeach; ?>
            </ul>
			<?php if ( $items_count > $show_limit ) : ?>
                <span class="criteria-show-more" data-show-text="<?php echo esc_attr( $settings[ 'criteria_show_more_text' ] ) ?>" data-hide-text="<?php echo esc_attr( $settings[ 'criteria_show_less_text' ] ) ?>">
                    <?php echo esc_html( $settings[ 'criteria_show_more_text' ] ) ?>
                </span>
			<?php endif; ?>
        </div>
		<?php
	}

	protected function get_filter_items( $criteria_key, $source_key, $source_type, $settings ) {
		if ( $source_type === 'taxonomy' ) {
			$args = [
				'taxonomy'   => $source_key,
				'hide_empty' => true,
			];

			if ( 'specific' === $settings[ "criteria_{$criteria_key}_from" ] && ! empty( $settings[ "criteria_{$criteria_key}_ids" ] ) ) {
				$args[ 'include' ] = $settings[ "criteria_{$criteria_key}_ids" ];
			}

			return get_terms( $args );
		} else {
			$args = [
				'post_type'      => $source_key,
				'posts_per_page' => - 1,
				'post_status'    => 'publish',
			];

			if ( 'specific' === $settings[ "criteria_{$criteria_key}_from" ] && ! empty( $settings[ "criteria_{$criteria_key}_ids" ] ) ) {
				$args[ 'include' ] = $settings[ "criteria_{$criteria_key}_ids" ];
			}

			return get_posts( $args );
		}
	}
}