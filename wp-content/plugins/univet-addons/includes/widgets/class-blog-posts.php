<?php

namespace RSAddons\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use RSAddons\Abstracts\Widget_Base;
use RSAddons\Traits\Swiper_Config;
use WP_Query;

defined( 'ABSPATH' ) || die();

class Blog_Posts extends Widget_Base {

	use Swiper_Config;

	public function get_title(): string {
		return esc_html__( 'RS Blog Posts', 'univet-addons' );
	}

	public function widget_keywords(): array {
		return [ 'blog', 'posts' ];
	}

	public function widget_styles(): array {
		return [ 'rs-swiper', 'rs-blog-posts' ];
	}

	public function widget_scripts(): array {
		return [ 'rs-swiper', 'rs-swiper-init', ];
	}

	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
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
			'content_style',
			[
				'label'   => esc_html__( 'Content Style', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'default',
				'options' => [
					'default' => esc_html__( 'Default', 'univet-addons' ),
					'overly'  => esc_html__( 'Overly Content', 'univet-addons' ),
				],
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'       => esc_html__( 'Title Tag', 'univet-addons' ),
				'type'        => Controls_Manager::CHOOSE,
				'label_block' => false,
				'options'     => [
					'h2' => [ 'title' => 'H2', 'icon' => 'eicon-editor-h2', ],
					'h3' => [ 'title' => 'H3', 'icon' => 'eicon-editor-h3', ],
					'h4' => [ 'title' => 'H4', 'icon' => 'eicon-editor-h4', ],
					'h5' => [ 'title' => 'H5', 'icon' => 'eicon-editor-h5', ],
					'h6' => [ 'title' => 'H6', 'icon' => 'eicon-editor-h6', ],
				],
				'default'     => 'h4',
				'toggle'      => false,
				'separator'   => 'before',
			]
		);

		$this->add_control(
			'title_word',
			[
				'label'   => esc_html__( 'Title Length', 'univet-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 10,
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
			'show_read_more',
			[
				'label'        => esc_html__( 'Show Read More', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'read_more_text',
			[
				'label'     => esc_html__( 'Read More Text', 'univet-addons' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Read More', 'univet-addons' ),
				'condition' => [
					'show_read_more' => 'yes',
				],
			]
		);

		$this->add_control(
			'read_more_icon',
			[
				'label'       => esc_html__( 'Read More Icon', 'univet-addons' ),
				'label_block' => false,
				'type'        => Controls_Manager::ICONS,
				'skin'        => 'inline',
				'condition'   => [
					'show_read_more' => 'yes',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_post_thumbnail',
			[
				'label' => esc_html__( 'Thumbnail', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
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

		$this->add_responsive_control(
			'thumb_position',
			[
				'label'        => esc_html__( 'Thumbnail Position', 'univet-addons' ),
				'type'         => Controls_Manager::CHOOSE,
				'options'      => [
					'left'  => [
						'title' => esc_html__( 'Left', 'univet-addons' ),
						'icon'  => 'eicon-h-align-left',
					],
					'top'   => [
						'title' => esc_html__( 'Top', 'univet-addons' ),
						'icon'  => 'eicon-v-align-top',
					],
					'right' => [
						'title' => esc_html__( 'right', 'univet-addons' ),
						'icon'  => 'eicon-h-align-right',
					],
				],
				'default'      => 'top',
				'toggle'       => false,
				'prefix_class' => 'rs%s-thumb-',
				'condition'    => [
					'show_thumbnail' => 'yes',
					'content_style!' => 'overly',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'      => 'post_thumbnail',
				'default'   => 'large',
				'exclude'   => [
					'custom',
				],
				'condition' => [
					'show_thumbnail' => 'yes',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_post_meta',
			[
				'label' => esc_html__( 'Post Meta', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'bt_meta_ctrl_heading',
			[
				'label'   => esc_html__( 'Before Title', 'univet-addons' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);
		$this->add_control(
			'bt_meta',
			[
				'label'       => esc_html__( 'Meta', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'label_block' => true,
				'multiple'    => true,
				'options'     => [
					'author'   => esc_html__( 'Author', 'univet-addons' ),
					'category' => esc_html__( 'Category', 'univet-addons' ),
					'date'     => esc_html__( 'Date', 'univet-addons' ),
					'comments' => esc_html__( 'Comments', 'univet-addons' ),
				],
			]
		);
		$this->add_control(
			'bt_meta_first_cat',
			[
				'label'        => esc_html__( 'First Category?', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [
					'bt_meta' => 'category'
				]
			]
		);
		$this->add_control(
			'bt_meta_icon',
			[
				'label'        => esc_html__( 'Show Icon', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);
		$this->add_control(
			'bt_meta_avatar_icon',
			[
				'label'        => esc_html__( 'Show Avatar', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [
					'bt_meta_icon' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'bt_meta_avatar_size',
			[
				'label'      => esc_html__( 'Size', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-blog-posts .post-meta.before-title .meta-author img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'bt_meta_icon'        => 'yes',
					'bt_meta_avatar_icon' => 'yes',
				]
			]
		);
		$this->add_control(
			'bt_meta_divider',
			[
				'label'        => esc_html__( 'Show Divider', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);
		$this->add_control(
			'at_meta_ctrl_heading',
			[
				'label'     => esc_html__( 'After Title', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_control(
			'at_meta',
			[
				'label'       => esc_html__( 'Meta', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'label_block' => true,
				'multiple'    => true,
				'options'     => [
					'author'   => esc_html__( 'Author', 'univet-addons' ),
					'category' => esc_html__( 'Category', 'univet-addons' ),
					'date'     => esc_html__( 'Date', 'univet-addons' ),
					'comments' => esc_html__( 'Comments', 'univet-addons' ),
				],
			]
		);
		$this->add_control(
			'at_meta_first_cat',
			[
				'label'        => esc_html__( 'First Category?', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [
					'at_meta' => 'category'
				]
			]
		);
		$this->add_control(
			'at_meta_icon',
			[
				'label'        => esc_html__( 'Show Icon?', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);
		$this->add_control(
			'at_meta_avatar_icon',
			[
				'label'        => esc_html__( 'Show Avatar', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [
					'at_meta_icon' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'at_meta_avatar_size',
			[
				'label'      => esc_html__( 'Size', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-blog-posts .post-meta.after-title .meta-author img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'at_meta_icon'        => 'yes',
					'at_meta_avatar_icon' => 'yes',
				]
			]
		);
		$this->add_control(
			'at_meta_divider',
			[
				'label'        => esc_html__( 'Show Divider', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);
		$this->add_control(
			'ont_meta_ctrl_heading',
			[
				'label'     => esc_html__( 'On Thumbnail', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_control(
			'ont_meta',
			[
				'label'       => esc_html__( 'Meta', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'label_block' => true,
				'multiple'    => true,
				'options'     => [
					'author'   => esc_html__( 'Author', 'univet-addons' ),
					'category' => esc_html__( 'Category', 'univet-addons' ),
					'date'     => esc_html__( 'Date', 'univet-addons' ),
					'comments' => esc_html__( 'Comments', 'univet-addons' ),
				],
			]
		);
		$this->add_control(
			'ont_meta_first_cat',
			[
				'label'        => esc_html__( 'First Category?', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [
					'ont_meta' => 'category'
				]
			]
		);
		$this->add_control(
			'ont_meta_icon',
			[
				'label'        => esc_html__( 'Show Icon?', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);
		$this->add_control(
			'ont_meta_avatar_icon',
			[
				'label'        => esc_html__( 'Show Avatar', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => [
					'ont_meta_icon' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'ont_meta_avatar_size',
			[
				'label'      => esc_html__( 'Size', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-blog-posts .post-meta.on-thumbnail .meta-author img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'ont_meta_icon'        => 'yes',
					'ont_meta_avatar_icon' => 'yes',
				]
			]
		);
		$this->add_control(
			'ont_meta_divider',
			[
				'label'        => esc_html__( 'Show Divider', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'query_content',
			[
				'label' => esc_html__( 'Query', 'univet-addons' ),
			]
		);
		$this->add_control(
			'post_from', [
				'label'   => esc_html__( 'Post From', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'all'           => esc_html__( 'All Posts', 'univet-addons' ),
					'categories'    => esc_html__( 'Categories', 'univet-addons' ),
					'specific-post' => esc_html__( 'Specific Posts', 'univet-addons' ),
				],
				'default' => 'all',
			]
		);

		$this->add_control(
			'post_ids',
			[
				'label'       => esc_html__( 'Select Posts', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => $this->select_posts(),
				'multiple'    => true,
				'label_block' => true,
				'condition'   => [
					'post_from' => 'specific-post',
				],
			]
		);

		$this->add_control(
			'cat_slugs',
			[
				'label'       => esc_html__( 'Select Categories', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => $this->select_categories(),
				'multiple'    => true,
				'label_block' => true,
				'condition'   => [
					'post_from' => 'categories',
				],
			]
		);

		$this->add_control(
			'per_page', [
				'label'   => esc_html__( 'Post Per Page', 'univet-addons' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 3,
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

		// Grid Config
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
					'.rs-blog-posts .grid-wrapper' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));'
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
					'{{WRAPPER}} .rs-blog-posts .grid-wrapper' => 'row-gap: {{ROW}}{{UNIT}}; column-gap: {{COLUMN}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_blog_item',
			[
				'label' => esc_html__( 'Post Item', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'item_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .blog-post-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'item_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .blog-post-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'item_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .blog-post-item',
			]
		);

		$this->add_responsive_control(
			'item_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .blog-post-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'blog_item_style_tab' );

		$this->start_controls_tab(
			'blog_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'item_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .blog-post-item',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'item_box_shadow',
				'selector' => '{{WRAPPER}} .blog-post-item',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'blog_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'item_hover_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .blog-post-item:hover',
			]
		);

		$this->add_control(
			'item_hover_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-item:hover' => 'border-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'item_hover_box_shadow',
				'selector' => '{{WRAPPER}} .blog-post-item:hover',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'text_align',
			[
				'label'     => esc_html__( 'Text Align', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'start'  => [
						'title' => esc_html__( 'Start', 'univet-addons' ),
						'icon'  => 'eicon-h-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'univet-addons' ),
						'icon'  => 'eicon-h-align-center',
					],
					'end'    => [
						'title' => esc_html__( 'End', 'univet-addons' ),
						'icon'  => 'eicon-h-align-right',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .blog-post-item' => 'text-align: {{VALUE}}',
					'{{WRAPPER}} .post-meta'      => 'justify-content: {{VALUE}}',
				],
				'separator' => 'before'
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'post_thumb_section',
			[
				'label'     => esc_html__( 'Thumbnail', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_thumbnail' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'thumb_gap',
			[
				'label'      => esc_html__( 'Gap', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 100,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-blog-posts' => '--thumb-gap: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'content_style!' => 'overly',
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
					'{{WRAPPER}} .post-thumbnail' => 'width: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .post-thumbnail' => 'height: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .post-thumbnail img' => 'object-fit: {{VALUE}};',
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
					'{{WRAPPER}} .post-thumbnail img' => 'object-position: {{VALUE}};',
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
				'selector' => '{{WRAPPER}} .post-thumbnail',
			]
		);

		$this->add_responsive_control(
			'thumb_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-thumbnail' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'thumbnail_style_tab' );

		$this->start_controls_tab(
			'thumb_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'thumb_box_shadow',
				'selector' => '{{WRAPPER}} .post-thumbnail',
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'thumb_overly',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .post-thumbnail::before',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'thumb_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);

		$this->add_control(
			'hover_thumb_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-item:hover .post-thumbnail' => 'border-color: {{VALUE}}',
				],
				'condition' => [
					'thumb_border_border!' => ''
				]
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'hover_thumb_box_shadow',
				'selector' => '{{WRAPPER}} .blog-post-item:hover .post-thumbnail',
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'hover_thumb_overly',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .blog-post-item:hover .post-thumbnail::before',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();

		$this->start_controls_section(
			'section_post_content_style',
			[
				'label' => esc_html__( 'Post Content', 'univet-addons' ),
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
					'{{WRAPPER}} .post-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .post-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'content_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .post-content',
			]
		);

		$this->add_responsive_control(
			'content_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'content_style_tabs' );

		$this->start_controls_tab(
			'content_normal_tab',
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
					'{{WRAPPER}} .post-content' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'content_box_shadow',
				'selector' => '{{WRAPPER}} .post-content',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'content_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);

		$this->add_control(
			'hover_content_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-item:hover .post-content' => 'border-color: {{VALUE}}',
				],
				'condition' => [
					'content_border_border!' => ''
				]
			]
		);

		$this->add_control(
			'hover_content_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-item:hover .post-content' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'hover_content_box_shadow',
				'selector' => '{{WRAPPER}} .blog-post-item:hover .post-content',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'overly_content_heading',
			[
				'label'     => esc_html__( 'Overly Content', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'content_style' => 'overly'
				]
			]
		);

		$this->add_responsive_control(
			'overly_content_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-content-hover' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'  => [
					'content_style' => 'overly'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'overly_content_border',
				'label'     => esc_html__( 'Border', 'univet-addons' ),
				'selector'  => '{{WRAPPER}} .post-content-hover',
				'condition' => [
					'content_style' => 'overly'
				]
			]
		);

		$this->add_responsive_control(
			'overly_content_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-content-hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'  => [
					'content_style' => 'overly'
				]
			]
		);

		$this->add_control(
			'overly_content_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-content-hover' => 'background-color: {{VALUE}}',
				],
				'condition' => [
					'content_style' => 'overly'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'      => 'overly_content_box_shadow',
				'selector'  => '{{WRAPPER}} .post-content-hover',
				'condition' => [
					'content_style' => 'overly'
				]
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_title_desc_style',
			[
				'label' => esc_html__( 'Title/Excerpt/Read More', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'title_heading',
			[
				'label' => esc_html__( 'Title', 'univet-addons' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-title' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'title_hover_color',
			[
				'label'     => esc_html__( 'Color(Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-title:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'overly_title_color',
			[
				'label'     => esc_html__( 'Color(Overly Content)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-content-hover .post-title' => 'color: {{VALUE}}',
				],
				'condition' => [
					'content_style' => 'overly'
				]
			]
		);

		$this->add_control(
			'title_hover_color_2',
			[
				'label'     => esc_html__( 'Color(Item Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-item:hover .post-title' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typo',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .post-title',
			]
		);

		$this->add_control(
			'title_animated_border',
			[
				'label'        => esc_html__( 'Animated Border', 'univet-addons' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->start_popover();

		$this->add_responsive_control(
			'title_animated_border_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-title::before' => 'width: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'title_animated_border' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'title_animated_border_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-title::before, {{WRAPPER}} .post-title::after' => 'height: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'title_animated_border' => 'yes'
				]
			]
		);

		$this->add_control(
			'title_animated_first_color',
			[
				'label'     => esc_html__( 'First Border', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-title::before' => 'background-color: {{VALUE}}',
				],
				'condition' => [
					'title_animated_border' => 'yes'
				]
			]
		);

		$this->add_control(
			'title_animated_second_color',
			[
				'label'     => esc_html__( 'Second Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-title::after' => 'background-color: {{VALUE}}',
				],
				'condition' => [
					'title_animated_border' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'title_animated_top_space',
			[
				'label'      => esc_html__( 'Top Space', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .title-animated-border' => 'padding-bottom: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'title_animated_border' => 'yes'
				]
			]
		);

		$this->end_popover();

		$this->add_control(
			'excerpt_heading',
			[
				'label'     => esc_html__( 'Description', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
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
					'{{WRAPPER}} .post-excerpt' => 'color: {{VALUE}}',
				],
				'condition' => [
					'show_excerpt' => 'yes'
				]
			]
		);

		$this->add_control(
			'excerpt_hover_color',
			[
				'label'     => esc_html__( 'Color(Item Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-item:hover .post-excerpt' => 'color: {{VALUE}}',
				],
				'condition' => [
					'show_excerpt' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'excerpt_space_top',
			[
				'label'      => esc_html__( 'Space Top', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-excerpt' => 'margin-top: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'show_excerpt' => 'yes'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'excerpt_typo',
				'label'     => esc_html__( 'Typography', 'univet-addons' ),
				'selector'  => '{{WRAPPER}} .post-excerpt',
				'condition' => [
					'show_excerpt' => 'yes'
				]
			]
		);

		$this->add_control(
			'read_more_heading',
			[
				'label'     => esc_html__( 'Read More', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'show_read_more' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'read_more_spacing',
			[
				'label'      => esc_html__( 'Spacing', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-read-more' => 'margin-top: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'show_read_more' => 'yes'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'read_more_typo',
				'label'     => esc_html__( 'Typography', 'univet-addons' ),
				'selector'  => '{{WRAPPER}} .post-read-more',
				'condition' => [
					'show_read_more' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'read_more_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-read-more' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'  => [
					'show_read_more' => 'yes'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'read_more_border',
				'label'     => esc_html__( 'Border', 'univet-addons' ),
				'selector'  => '{{WRAPPER}} .post-read-more',
				'condition' => [
					'show_read_more' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'read_more_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-read-more' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'  => [
					'show_read_more' => 'yes'
				]
			]
		);

		$this->start_controls_tabs(
			'read_more_style_tabs',
			[
				'condition' => [
					'show_read_more' => 'yes'
				]
			]
		);

		$this->start_controls_tab(
			'read_more_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);

		$this->add_control(
			'read_more_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-read-more' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'read_more_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-read-more' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'read_more_box_shadow',
				'selector' => '{{WRAPPER}} .post-read-more',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'read_more_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);

		$this->add_control(
			'hover_read_more_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-read-more:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'hover_read_more_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-read-more:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'hover_read_more_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-read-more:hover' => 'border-color: {{VALUE}}',
				],
				'condition' => [
					'read_more_border_border!' => ''
				]
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'hover_read_more_box_shadow',
				'selector' => '{{WRAPPER}} .post-read-more:hover',
			]
		);

		$this->add_control(
			'item_hover_btn_style',
			[
				'label'     => esc_html__( 'Item Hover', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'item_hover_read_more_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-item:hover .post-read-more' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'item_hover_read_more_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-item:hover .post-read-more' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'item_read_more_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-item:hover .post-read-more' => 'border-color: {{VALUE}}',
				],
				'condition' => [
					'read_more_border_border!' => ''
				]
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'item_hover_read_more_box_shadow',
				'selector' => '{{WRAPPER}} .blog-post-item:hover .post-read-more',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();

		$this->start_controls_section(
			'section_post_meta_style',
			[
				'label' => esc_html__( 'Post Meta', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->start_controls_tabs( 'post_meta_style_tab' );

		$this->start_controls_tab(
			'bt_meta_style',
			[
				'label' => esc_html__( 'Before Title', 'univet-addons' ),
			]
		);

		$this->add_responsive_control(
			'bt_meta_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.before-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'bt_meta_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.before-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'bt_meta_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .post-meta.before-title',
			]
		);

		$this->add_responsive_control(
			'bt_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.before-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'bt_meta_bg_color',
			[
				'label'     => esc_html__( 'Background', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-meta.before-title' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'ih_bt_meta_bg_color',
			[
				'label'     => esc_html__( 'Background(Item Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-item:hover .post-meta.before-title' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'bt_meta_gap',
			[
				'label'      => esc_html__( 'Items Gaps', 'univet-addons' ),
				'type'       => Controls_Manager::GAPS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.before-title' => 'row-gap: {{ROW}}{{UNIT}}; column-gap: {{COLUMN}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'bt_meta_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-meta.before-title a' => 'color: {{VALUE}}',
				],
				'separator' => 'before',
			]
		);

		$this->add_control(
			'before_title_meta_hover_color',
			[
				'label'     => esc_html__( 'Color(Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-meta.before-title a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'bt_meta_hover_color_2',
			[
				'label'     => esc_html__( 'Color(Item Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-item:hover .post-meta.before-title a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'bt_meta_typo',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .post-meta.before-title a',
			]
		);

		$this->add_control(
			'bt_divider_heading',
			[
				'label'     => esc_html__( 'Divider', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'bt_divider_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-meta.before-title .meta-divider' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'bt_divider_size',
			[
				'label'        => esc_html__( 'Divider Size', 'univet-addons' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'None', 'univet-addons' ),
				'label_on'     => esc_html__( 'Custom', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->start_popover();

		$this->add_responsive_control(
			'bt_divider_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.before-title .meta-divider' => 'width: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'bt_divider_size' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'bt_divider_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.before-title .meta-divider' => 'height: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'bt_divider_size' => 'yes'
				]
			]
		);

		$this->end_popover();

		$this->add_responsive_control(
			'bt_divider_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.before-title .meta-divider' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'at_meta_style',
			[
				'label' => esc_html__( 'After Title', 'univet-addons' ),
			]
		);

		$this->add_responsive_control(
			'at_meta_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.after-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'at_meta_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.after-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'at_meta_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .post-meta.after-title',
			]
		);

		$this->add_control(
			'at_meta_bg_color',
			[
				'label'     => esc_html__( 'Background', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-meta.after-title' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'at_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.after-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'ih_at_meta_bg_color',
			[
				'label'     => esc_html__( 'Background(Item Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-item:hover .post-meta.after-title' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'at_meta_gap',
			[
				'label'      => esc_html__( 'Items Gaps', 'univet-addons' ),
				'type'       => Controls_Manager::GAPS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.after-title' => 'row-gap: {{ROW}}{{UNIT}}; column-gap: {{COLUMN}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'at_meta_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-meta.after-title a' => 'color: {{VALUE}}',
				],
				'separator' => 'before'
			]
		);

		$this->add_control(
			'at_meta_hover_color',
			[
				'label'     => esc_html__( 'Color(Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-meta.after-title a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'at_meta_hover_color_2',
			[
				'label'     => esc_html__( 'Color(Item Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-item:hover .post-meta.after-title a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'at_meta_typo',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .post-meta.after-title a',
			]
		);

		$this->add_control(
			'at_divider_heading',
			[
				'label'     => esc_html__( 'Divider', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'at_divider_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-meta.after-title .meta-divider' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'at_divider_size',
			[
				'label'        => esc_html__( 'Divider Size', 'univet-addons' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'None', 'univet-addons' ),
				'label_on'     => esc_html__( 'Custom', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->start_popover();

		$this->add_responsive_control(
			'at_divider_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.after-title .meta-divider' => 'width: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'at_divider_size' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'at_divider_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.after-title .meta-divider' => 'height: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'at_divider_size' => 'yes'
				]
			]
		);

		$this->end_popover();

		$this->add_responsive_control(
			'at_divider_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.after-title .meta-divider' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'ont_meta_style',
			[
				'label' => esc_html__( 'On Thumbnail', 'univet-addons' ),
			]
		);

		$this->add_control(
			'ont_meta_position',
			[
				'label'        => esc_html__( 'Position', 'univet-addons' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'None', 'univet-addons' ),
				'label_on'     => esc_html__( 'Custom', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->start_popover();

		$this->add_responsive_control(
			'ont_meta_position_l',
			[
				'label'      => esc_html__( 'Left', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.on-thumbnail' => 'left: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'ont_meta_position' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'ont_meta_position_r',
			[
				'label'      => esc_html__( 'Right', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.on-thumbnail' => 'right: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'ont_meta_position' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'ont_meta_position_t',
			[
				'label'      => esc_html__( 'Top', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.on-thumbnail' => 'top: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'ont_meta_position' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'ont_meta_position_b',
			[
				'label'      => esc_html__( 'Bottom', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.on-thumbnail' => 'bottom: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'ont_meta_position' => 'yes'
				]
			]
		);

		$this->end_popover();

		$this->add_responsive_control(
			'ont_meta_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.on-thumbnail' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'ont_meta_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .post-meta.on-thumbnail',
			]
		);

		$this->add_responsive_control(
			'ont_meta_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.on-thumbnail' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'ont_meta_bg_color',
			[
				'label'     => esc_html__( 'Background', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-meta.on-thumbnail' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'ih_ont_meta_bg_color',
			[
				'label'     => esc_html__( 'Background(Item Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-item:hover .post-meta.on-thumbnail' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'ont_meta_gap',
			[
				'label'      => esc_html__( 'Items Gaps', 'univet-addons' ),
				'type'       => Controls_Manager::GAPS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.on-thumbnail' => 'row-gap: {{ROW}}{{UNIT}}; column-gap: {{COLUMN}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'ont_meta_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-meta.on-thumbnail a' => 'color: {{VALUE}}',
				],
				'separator' => 'before'
			]
		);

		$this->add_control(
			'ont_meta_hover_color',
			[
				'label'     => esc_html__( 'Color(Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-meta.on-thumbnail a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'ont_meta_hover_color_2',
			[
				'label'     => esc_html__( 'Color(Item Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .blog-post-item:hover .post-meta.on-thumbnail a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'ont_meta_typo',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .post-meta.on-thumbnail a',
			]
		);

		$this->add_control(
			'ont_divider_heading',
			[
				'label'     => esc_html__( 'Divider', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'ont_divider_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .post-meta.on-thumbnail .meta-divider' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'ont_divider_size',
			[
				'label'        => esc_html__( 'Divider Size', 'univet-addons' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'None', 'univet-addons' ),
				'label_on'     => esc_html__( 'Custom', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->start_popover();

		$this->add_responsive_control(
			'ont_divider_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.on-thumbnail .meta-divider' => 'width: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'ont_divider_size' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'ont_divider_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.on-thumbnail .meta-divider' => 'height: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'ont_divider_size' => 'yes'
				]
			]
		);

		$this->end_popover();

		$this->add_responsive_control(
			'ont_divider_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .post-meta.on-thumbnail .meta-divider' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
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

	private function select_posts(): array {
		$args = [
			'post_type'      => 'post',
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

	private function select_categories(): array {
		$terms = get_terms( [
			'taxonomy'   => 'category',
			'hide_empty' => true,
		] );

		$options = [];

		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$options[ $term->slug ] = $term->name;
			}
		}

		return $options;
	}

	protected function render() {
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
				'dir' => ( 'true' === $rtl ) ? 'rtl' : 'ltr',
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

		$paged  = max( 1, get_query_var( 'paged' ) );
		$ppp    = (int) $settings[ 'per_page' ];
		$offset = (int) $settings[ 'offset' ];

		$args = [
			'post_type'           => 'post',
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

		if ( 'categories' === $settings[ 'post_from' ] && $settings[ 'cat_slugs' ] ) {
			$args[ 'tax_query' ] = [
				[
					'taxonomy' => 'category',
					'field'    => 'slug',
					'terms'    => $settings[ 'cat_slugs' ],
				],
			];
		}

		if ( 'specific-post' === $settings[ 'post_from' ] && $settings[ 'post_ids' ] ) {
			$args[ 'post__in' ] = $settings[ 'post_ids' ];
		}

		$query = new WP_Query( $args );

		if ( ! $query->have_posts() ) {
			echo '<span>' . esc_html__( 'Sorry, no posts found.', 'univet-addons' ) . '</span>';

			return;
		}

		$this->add_render_attribute( 'wrapper', [
			'class' => 'rs-blog-posts style-' . $settings[ 'content_style' ] . ' ' . ( 'slider' === $layout ? ' swiper' : '' )
		] );

		if ( 'slider' === $layout ) {
			echo '<div ' . $this->get_render_attribute_string( 'main' ) . '>'; // Slider Main Open
		}
		?>
        <div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
            <div class="<?php echo esc_attr( ( 'slider' === $layout ) ? 'swiper-wrapper' : 'grid-wrapper' ); ?>">
				<?php
				while ( $query->have_posts() ): $query->the_post();
					echo ( 'slider' === $layout ) ? '<div class="swiper-slide">' : '';
					$this->render_post_item();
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

	private function render_post_item() {
		$settings           = $this->get_settings_for_display();
		$ont_meta           = $settings[ 'ont_meta' ];
		$ont_meta_icon      = $settings[ 'ont_meta_icon' ];
		$ont_avatar         = $settings[ 'ont_meta_avatar_icon' ];
		$ont_meta_first_cat = $settings[ 'ont_meta_first_cat' ];
		$ont_meta_divider   = $settings[ 'ont_meta_divider' ];

		$animated_border = 'yes' === $settings[ 'title_animated_border' ];
		?>
        <div class="blog-post-item">
			<?php if ( has_post_thumbnail() && 'yes' === $settings[ 'show_thumbnail' ] ): ?>
                <div class="post-thumbnail">
					<?php
					echo '<a href="' . esc_url( get_the_permalink() ) . '">';
					echo get_the_post_thumbnail( get_the_ID(), $settings[ 'post_thumbnail_size' ] );
					echo '</a>';

					$this->render_post_meta(
						$ont_meta,
						$ont_meta_first_cat,
						$ont_meta_icon,
						$ont_avatar,
						$ont_meta_divider,
						'on-thumbnail'
					);
					?>
                </div>
			<?php endif; ?>
            <div class="post-content">
				<?php
				$this->render_post_title( $animated_border );
				if ( 'overly' !== $settings[ 'content_style' ] ) {
					$this->render_post_excerpt();
					$this->render_post_read_more();
				}
				?>
            </div>
			<?php if ( 'overly' === $settings[ 'content_style' ] ) : ?>
                <div class="post-content-hover">
					<?php
					$this->render_post_title( $animated_border );
					$this->render_post_excerpt();
					$this->render_post_read_more();
					?>
                </div>
			<?php endif; ?>
        </div>
		<?php
	}

	private function render_post_title( $animated_border = false ) {
		$settings  = $this->get_settings_for_display();
		$the_title = ! empty( $settings[ 'title_word' ] ) ? wp_trim_words( get_the_title(), $settings[ 'title_word' ], '..' ) : get_the_title();

		// Before title meta
		$bt_meta           = $settings[ 'bt_meta' ];
		$bt_meta_icon      = $settings[ 'bt_meta_icon' ];
		$bt_avatar         = $settings[ 'bt_meta_avatar_icon' ];
		$bt_meta_first_cat = $settings[ 'bt_meta_first_cat' ];
		$bt_meta_divider   = $settings[ 'bt_meta_divider' ];

		// After title meta
		$at_meta           = $settings[ 'at_meta' ];
		$at_meta_icon      = $settings[ 'at_meta_icon' ];
		$at_avatar         = $settings[ 'at_meta_avatar_icon' ];
		$at_meta_first_cat = $settings[ 'at_meta_first_cat' ];
		$at_meta_divider   = $settings[ 'at_meta_divider' ];

		$this->render_post_meta(
			$bt_meta,
			$bt_meta_first_cat,
			$bt_meta_icon,
			$bt_avatar,
			$bt_meta_divider,
			'before-title'
		);

		if ( $animated_border ) {
			$title_class = 'post-title title-animated-border';
		} else {
			$title_class = 'post-title';
		}

		printf( '<%1$s class="%2$s"><a href="%3$s">%4$s</a></%1$s>',
			$settings[ 'title_tag' ],
			esc_attr( $title_class ),
			get_the_permalink(),
			$the_title
		);

		$this->render_post_meta(
			$at_meta,
			$at_meta_first_cat,
			$at_meta_icon,
			$at_avatar,
			$at_meta_divider,
			'after-title'
		);
	}

	private function render_post_excerpt() {
		$settings = $this->get_settings_for_display();

		if ( 'yes' !== $settings[ 'show_excerpt' ] ) {
			return;
		}

		$raw_excerpt = has_excerpt() ? get_the_excerpt() : wp_strip_all_tags( get_the_content() );
		$the_excerpt = wp_trim_words( $raw_excerpt, $settings[ 'excerpt_word' ], '...' );

		printf( '<p class="post-excerpt">%1$s</p>',
			$the_excerpt
		);
	}

	private function render_post_read_more() {
		$settings = $this->get_settings_for_display();

		if ( 'yes' !== $settings[ 'show_read_more' ] || empty( $settings[ 'read_more_text' ] ) ) {
			return;
		}
		?>
        <a href="<?php echo esc_url( get_the_permalink() ) ?>" class="post-read-more">
			<?php echo esc_html( $settings[ 'read_more_text' ] ) ?>
			<?php if ( ! empty( $settings[ 'read_more_icon' ][ 'value' ] ) ) : ?>
                <span class="read-more-icon">
                    <?php Icons_Manager::render_icon( $settings[ 'read_more_icon' ] ); ?>
                </span>
			<?php endif; ?>
        </a>
		<?php
	}

	private function render_post_meta( $items, $first_cat, $icon, $avatar, $divider, $additional_class = '' ): void {
		if ( ! array( $items ) || empty( $items ) ) {
			return;
		}

		$wrapper = 'post-meta';

		if ( ! empty( $additional_class ) ) {
			$wrapper .= ' ' . $additional_class;
		}
		?>
        <div class="<?php echo esc_attr( $wrapper ) ?>">
			<?php foreach ( $items as $item ) {
				$this->render_post_meta_item( $item, $first_cat, $icon, $avatar, $divider );
			} ?>
        </div>
		<?php
	}

	private function render_post_meta_item( $item, $first_cat = true, $icon = false, $avatar = false, $divider = false ) {
		$author_id = get_post_field( 'post_author', get_the_ID() );
		if ( 'author' === $item ) : ?>
            <a href="<?php echo esc_url( get_author_posts_url( $author_id ) ) ?>" class="meta-author">
				<?php if ( $icon ) {
					if ( $avatar ) {
						echo get_avatar( $author_id, 'full' );
					} else {
						echo '<i class="ri-user-line"></i>';
					}
				} ?>
				<?php echo esc_html( get_the_author_meta( 'display_name', $author_id ) ) ?>
            </a>
			<?php if ( $divider ) {
				echo '<span class="meta-divider"></span>';
			} ?>
		<?php elseif ( 'category' === $item ):
			echo self::get_post_category( $first_cat, $icon );
			if ( $divider ) {
				echo '<span class="meta-divider"></span>';
			} ?>
		<?php elseif ( 'date' === $item ) : ?>
            <a href="<?php echo esc_url( get_the_permalink( get_the_ID() ) ) ?>" class="meta-date">
				<?php if ( $icon ) {
					echo '<i class="ri-calendar-line"></i>';
				} ?>
				<?php echo esc_html( get_the_date() ) ?>
            </a>
			<?php if ( $divider ) {
				echo '<span class="meta-divider"></span>';
			} ?>
		<?php elseif ( 'comments' === $item && ! post_password_required() && comments_open() ) : ?>
            <a href="<?php echo esc_url( esc_url( get_comments_link() ) ) ?>" class="meta-comments">
				<?php if ( $icon ) {
					echo '<i class="ri-discuss-line"></i>';
				} ?>
                <span class="comment-text"><?php echo esc_html__( 'Comments ', 'xeno' ) ?></span>
				<?php echo '(' . esc_html( get_comments_number() ) . ')' ?>
            </a>
			<?php if ( $divider ) {
				echo '<span class="meta-divider"></span>';
			} ?>
		<?php endif;
	}

	private function get_post_category( $first_cat = true, $icon = true ): string {
		$categories = get_the_category();
		if ( empty( $categories ) ) {
			return '';
		}

		$links = [];
		foreach ( $categories as $category ) {
			$icon_html = $icon ? '<i class="ri-price-tag-3-line"></i>' : '';
			$links[]   = sprintf(
				'<a class="meta-category" href="%s">%s%s</a>',
				get_category_link( $category->term_id ),
				$first_cat ? $icon_html : '',
				esc_html( $category->name )
			);

			if ( $first_cat ) {
				break;
			}
		}

		if ( $first_cat ) {
			return $links[ 0 ];
		}

		return '<div class="meta-categories">
		    ' . ( $icon ? '<i class="ri-price-tag-3-line"></i>' : '' ) . '
		    ' . implode( ' ', $links ) . '
		</div>';
	}
}