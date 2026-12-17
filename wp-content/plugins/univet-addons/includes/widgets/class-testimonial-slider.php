<?php

namespace RSAddons\Widgets;

use Elementor\Control_Media;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;
use RSAddons\Abstracts\Widget_Base;
use RSAddons\Traits\Swiper_Config;

defined( 'ABSPATH' ) || die();

class Testimonial_Slider extends Widget_Base {

	use Swiper_Config;

	public function get_title(): string {
		return esc_html__( 'RS Testimonial', 'univet-addons' );
	}

	public function get_keywords(): array {
		return [ 'testimonial', 'slider', 'grid' ];
	}

	public function widget_styles(): array {
		return [ 'rs-swiper', 'rs-testimonial-slider' ];
	}

	public function widget_scripts(): array {
		return [ 'rs-swiper', 'rs-swiper-init', ];
	}

	protected function register_controls(): void {

		$this->start_controls_section(
			'_section_logo',
			[
				'label' => esc_html__( 'Testimonial Item', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'testimonial_style',
			[
				'label'   => esc_html__( 'Testimonial Style', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '1',
				'options' => [
					'1' => esc_html__( 'Style 1', 'univet-addons' ),
					'2' => esc_html__( 'Style 2', 'univet-addons' ),
					'3' => esc_html__( 'Style 3', 'univet-addons' )
				],
			]
		);
		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Type', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'slider',
				'options' => [
					'slider' => esc_html__( 'Slider', 'univet-addons' ),
					'grid'   => esc_html__( 'Grid', 'univet-addons' )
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
					'{{WRAPPER}} .rs-testimonial-slider .grid-wrapper' => 'grid-template-columns: repeat({{SIZE}}, 1fr);'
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
					'{{WRAPPER}} .rs-testimonial-slider .grid-wrapper' => 'row-gap: {{ROW}}{{UNIT}}; column-gap: {{COLUMN}}{{UNIT}};',
				],
				'condition'  => [
					'layout!' => 'slider'
				]
			]
		);
		$this->add_control(
			'testimonial_quote_icon',
			[
				'label'     => __( 'Icon', 'univet-addons' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-quote-right',
					'library' => 'fa-solid',
				],
				'separator' => 'before'
			]
		);
		$this->add_control(
			'ratings_show',
			[
				'label'        => esc_html__( 'Ratings Show', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);
		$this->add_control(
			'title_show',
			[
				'label'        => esc_html__( 'Title Show', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);
		$this->add_control(
			'company_logo_show',
			[
				'label'        => esc_html__( 'Company Logo Show', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);
		$this->add_control(
			'slider_thumb',
			[
				'label'              => esc_html__( 'Thumbnail Slider', 'univet-addons' ),
				'type'               => Controls_Manager::SWITCHER,
				'label_on'           => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'          => esc_html__( 'No', 'univet-addons' ),
				'return_value'       => 'yes',
				'default'            => 'no',
				'frontend_available' => true,
				'condition'          => [
					'testimonial_style' => '1',
					'layout'            => 'slider'
				]
			]
		);
		$this->add_control(
			'separator_content',
			[
				'label'       => esc_html__( 'Separator', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( '/', 'univet-addons' ),
				'label_block' => true,
				'placeholder' => esc_html__( 'Separator ( / )', 'univet-addons' ),
				'separator'   => 'before',
				'condition'   => [
					'testimonial_style' => '3'
				]
			]
		);
		$repeater = new Repeater();
		$repeater->add_control(
			'vendor_image',
			[
				'label'   => esc_html__( 'Vendor Image', 'univet-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);
		$repeater->add_control(
			'name',
			[
				'label'       => esc_html__( 'Name', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( '', 'univet-addons' ),
				'label_block' => true,
				'placeholder' => esc_html__( 'Name', 'univet-addons' ),
				'separator'   => 'before',
			]
		);
		$repeater->add_control(
			'description',
			[
				'label'       => esc_html__( 'Description', 'univet-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( '', 'univet-addons' ),
				'label_block' => true,
				'placeholder' => esc_html__( 'Description', 'univet-addons' ),
				'separator'   => 'before',
			]
		);
		$repeater->add_control(
			'designation',
			[
				'label'       => esc_html__( 'Designation', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( '', 'univet-addons' ),
				'label_block' => true,
				'placeholder' => esc_html__( 'Designation', 'univet-addons' ),
				'separator'   => 'before',
			]
		);
		$repeater->add_control(
			'title',
			[
				'label'       => esc_html__( 'Title', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( '', 'univet-addons' ),
				'label_block' => true,
				'placeholder' => esc_html__( 'Title Here', 'univet-addons' ),
				'separator'   => 'before',
			]
		);
		$repeater->add_control(
			'ratings',
			[
				'label'   => esc_html__( 'Rating', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '4.5',
				'options' => [
					'1.0' => esc_html__( '1.0', 'univet-addons' ),
					'1.5' => esc_html__( '1.5', 'univet-addons' ),
					'2.0' => esc_html__( '2.0', 'univet-addons' ),
					'2.5' => esc_html__( '2.5', 'univet-addons' ),
					'3.0' => esc_html__( '3.0', 'univet-addons' ),
					'3.5' => esc_html__( '3.5', 'univet-addons' ),
					'4.0' => esc_html__( '4.0', 'univet-addons' ),
					'4.5' => esc_html__( '4.5', 'univet-addons' ),
					'5.0' => esc_html__( '5.0', 'univet-addons' ),
				],
			]
		);
		$repeater->add_control(
			'company_logo',
			[
				'label'   => esc_html__( 'Company Logo', 'univet-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);
		$this->add_control(
			'testi_list',
			[
				'show_label'  => false,
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ name }}}',
				'default'     => [
					[
						'name'        => esc_html__( 'Abdur Rashid', 'univet-addons' ),
						'description' => esc_html__( "Holly is one of the best content writers I've ever worked with. Her ability to write clearly and help the reader achieve their goals is remarkable.", 'univet-addons' ),
						'designation' => esc_html__( "Founder & CEO", 'univet-addons' ),
					],
					[
						'name'        => esc_html__( 'Brish Jhonson', 'univet-addons' ),
						'description' => esc_html__( "Holly is one of the best content writers I've ever worked with. Her ability to write clearly and help the reader achieve their goals is remarkable.", 'univet-addons' ),
						'designation' => esc_html__( "Web Developer", 'univet-addons' ),
					],
					[
						'name'        => esc_html__( 'Marry Jaen', 'univet-addons' ),
						'description' => esc_html__( "Holly is one of the best content writers I've ever worked with. Her ability to write clearly and help the reader achieve their goals is remarkable.", 'univet-addons' ),
						'designation' => esc_html__( "Web Designer", 'univet-addons' ),
					],
					[
						'name'        => esc_html__( 'Alen Walker', 'univet-addons' ),
						'description' => esc_html__( "Holly is one of the best content writers I've ever worked with. Her ability to write clearly and help the reader achieve their goals is remarkable.", 'univet-addons' ),
						'designation' => esc_html__( "Manager", 'univet-addons' ),
					],
				]
			]
		);
		$this->add_control(
			'right_clip_path_enable',
			[
				'label'        => esc_html__( 'Clip Path Enable?', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'condition'    => [
					'testimonial_style' => '1'
				],
			]
		);
		$this->end_controls_section();

		// Slider Control Start
		$this->rs_sl_config_control( true );
		// Slider Control Start

		// Thumb Slider Control Start
		$this->rs_thumb_sl_config_control( true );
		// Thumb Slider Control Start

		// Thumbnail Style Start
		$this->start_controls_section(
			'_section_thumbnail_style',
			[
				'label'     => esc_html__( 'Thumbnail & Content Wrapper', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'testimonial_style' => '1',
					'slider_thumb'      => 'yes',
					'layout'            => 'slider'
				]
			]
		);
		$this->add_control(
			'g_thumb_sl_wrapper_options',
			[
				'label'   => esc_html__( 'Wrapper Options', 'univet-addons' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);
		$this->add_responsive_control(
			'g_thumb_sl_vertical_align',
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
					'{{WRAPPER}} .rsaddon-unique-slider' => 'align-items: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_thumb_sl_column_align',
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
					'{{WRAPPER}} .rsaddon-unique-slider' => 'flex-direction: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_thumb_sl_h_align',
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
					'{{WRAPPER}} .rsaddon-unique-slider' => 'justify-content: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_thumb_sl_flex_wrap',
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
					'{{WRAPPER}} .rsaddon-unique-slider' => 'flex-wrap: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'thumb_wrapper_width',
			[
				'label'      => esc_html__( 'Thumb Wrapper Width', 'univet-addons' ),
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
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'thumb_wrapper_height',
			[
				'label'      => esc_html__( 'Thumb Wrapper Height', 'univet-addons' ),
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
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_width',
			[
				'label'      => esc_html__( 'Content Wrapper Width', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-testimonial-slider' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
		// Thumbnail Style End

		// Global Style Start
		$this->start_controls_section(
			'_section_global_style',
			[
				'label' => esc_html__( 'General Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'g_text_align',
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
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .swiper-wrapper' => 'text-align: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_display_style',
			[
				'label'     => esc_html__( 'Display Style (Inline / Block)', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex'  => [
						'title' => esc_html__( 'Inline', 'univet-addons' ),
						'icon'  => 'eicon-post-list',
					],
					'block' => [
						'title' => esc_html__( 'Block', 'univet-addons' ),
						'icon'  => 'eicon-posts-grid',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner' => 'display: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_vertical_align',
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
					'g_display_style' => 'flex',
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner' => 'align-items: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_column_align',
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
					'g_display_style' => 'flex',
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner' => 'flex-direction: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_h_align',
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
				'condition' => [
					'g_display_style' => 'flex',
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner' => 'justify-content: {{VALUE}};',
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
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'g_min_height',
			[
				'label'      => esc_html__( 'Min Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1500,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner' => 'min-height: {{SIZE}}{{UNIT}};'
				],
			]
		);

		$this->start_controls_tabs(
			'g_hover_normal_tabs'
		);
		$this->start_controls_tab(
			'g_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'g_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner',
			]
		);
		$this->add_responsive_control(
			'box_filter_blur',
			[
				'label'      => esc_html__( 'Filter Blur', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 100,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner' => 'backdrop-filter: blur({{SIZE}}{{UNIT}});',
				]
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'g_border',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'g_box_shadow',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner',
			]
		);
		$this->end_controls_tab();

		$this->start_controls_tab(
			'g_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'g_background_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover',
			]
		);

		$this->add_responsive_control(
			'box_hover_filter_blur',
			[
				'label'      => esc_html__( 'Filter Blur', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 100,
					]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover' => 'backdrop-filter: blur({{SIZE}}{{UNIT}});',
				]
			]
		);
		$this->add_control(
			'g_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'g_box_shadow_hover',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'g_active_tab',
			[
				'label'     => esc_html__( 'Active', 'univet-addons' ),
				'condition' => [
					'slider_centerMode' => 'true'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'g_background_active',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner',
			]
		);
		$this->add_control(
			'g_border_color_active',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'g_box_shadow_active',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		// Global Style End

		// Quote Icon Style Start
		$this->start_controls_section(
			'_section_quote_icon_style',
			[
				'label' => esc_html__( 'Quote Icon Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'quote_font_size',
			[
				'label'      => esc_html__( 'Font Size', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 18,
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon svg' => 'width: {{SIZE}}{{UNIT}}; height: auto;',
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon i'   => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'quote_text_align',
			[
				'label'     => esc_html__( 'Inner Alignment', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon' => 'text-align: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'quote_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon' => 'width: {{SIZE}}{{UNIT}};'
				],
			]
		);
		$this->add_responsive_control(
			'quote_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon' => 'height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};'
				],
			]
		);
		$this->add_responsive_control(
			'quote_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'quote_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'quote_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		// Quote Icon Position Maker Start
		$this->add_control(
			'quote_icon_position_maker',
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
			'quote_icon_position',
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
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon' => 'position: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'quote_icon_p_top',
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
					'quote_icon_position' => [ 'absolute', 'relative' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'quote_icon_p_right',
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
					'quote_icon_position' => [ 'absolute', 'relative' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon' => 'right: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'quote_icon_p_bottom',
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
					'quote_icon_position' => [ 'absolute', 'relative' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon' => 'bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'quote_icon_p_left',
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
					'quote_icon_position' => [ 'absolute', 'relative' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->end_popover();
		// Quote Icon Position Maker End

		$this->start_controls_tabs( 'quote_icon_style_tabs' );
		$this->start_controls_tab(
			'quote_icon_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_control(
			'quote_color',
			[
				'label'     => esc_html__( 'Icon Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon i'        => 'color: {{VALUE}}',
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon svg path' => 'fill: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'quote_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon',
			]
		);
		$this->add_responsive_control(
			'quote_icon_opacity',
			[
				'label'      => esc_html__( 'Opacity', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'show_label' => true,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 1,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon' => 'opacity: {{SIZE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'quote_border',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'quote_box_shadow',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .quote_icon',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'quote_icon_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_control(
			'quote_color_hover',
			[
				'label'     => esc_html__( 'Icon Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .quote_icon i'        => 'color: {{VALUE}}',
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .quote_icon svg path' => 'fill: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'quote_background_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .quote_icon',
			]
		);
		$this->add_responsive_control(
			'quote_icon_opacity_hover',
			[
				'label'      => esc_html__( 'Opacity', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'show_label' => true,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 1,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .quote_icon' => 'opacity: {{SIZE}};',
				],
			]
		);
		$this->add_control(
			'quote_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .quote_icon' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'quote_box_shadow_hover',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .quote_icon',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'quote_icon_active_tab',
			[
				'label'     => esc_html__( 'Active', 'univet-addons' ),
				'condition' => [
					'slider_centerMode' => 'true'
				]
			]
		);
		$this->add_control(
			'quote_color_active',
			[
				'label'     => esc_html__( 'Icon Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .quote_icon i'        => 'color: {{VALUE}}',
					'{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .quote_icon svg path' => 'fill: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'quote_background_active',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .quote_icon',
			]
		);
		$this->add_responsive_control(
			'quote_icon_opacity_active',
			[
				'label'      => esc_html__( 'Opacity', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'show_label' => true,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 1,
						'step' => 0.1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .quote_icon' => 'opacity: {{SIZE}};',
				],
			]
		);
		$this->add_control(
			'quote_border_color_active',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .quote_icon' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'quote_box_shadow_active',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .quote_icon',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
		// Quote Icon Style End

		// Ratings Icon Style Start
		$this->start_controls_section(
			'_section_rating_style',
			[
				'label'     => esc_html__( 'Rating Style', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'ratings_show' => 'yes'
				]
			]
		);
		$this->add_control(
			'rating_text_align',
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
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .ratings' => 'text-align: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'rating_icon_font_size',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .ratings i',
			]
		);
		$this->add_control(
			'rating_icon_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .ratings i' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_responsive_control(
			'rating_icon_display',
			[
				'label'     => esc_html__( 'Display Style', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex'        => [
						'title' => esc_html__( 'Block', 'univet-addons' ),
						'icon'  => 'eicon-post-list',
					],
					'inline-flex' => [
						'title' => esc_html__( 'Inline Flex', 'univet-addons' ),
						'icon'  => 'eicon-post-list',
					],
				],
				'default'   => 'flex',
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .ratings' => 'display: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'rating_icon_h_align',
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
				'condition' => [
					'rating_icon_display' => [ 'flex', 'inline-flex' ],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .ratings' => 'justify-content: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'rating_icon_column_align',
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
				'condition' => [
					'rating_icon_display' => [ 'flex', 'inline-flex' ],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .ratings' => 'flex-direction: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'rating_icon_vertical_align',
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
					'rating_icon_display' => [ 'flex', 'inline-flex' ],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .ratings' => 'align-items: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'rating_icon_gap_between_icon',
			[
				'label'      => esc_html__( 'Icon Space Between', 'univet-addons' ),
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
				'condition'  => [
					'rating_icon_display' => [ 'flex', 'inline-flex' ],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .ratings' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'rating_wrapper_control',
			[
				'label'     => esc_html__( 'Wrapper Control', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'rating_wrapper_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .ratings',
			]
		);
		$this->add_responsive_control(
			'rating_wrapper_width',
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
					'{{WRAPPER}} .rs-testimonial-slider .ratings' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'rating_wrapper_height',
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
					'{{WRAPPER}} .rs-testimonial-slider .ratings' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'rating_wrapper_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .ratings' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'rating_wrapper_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .ratings' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'rating_wrapper_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .ratings' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'rating_wrapper__border',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .ratings',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'rating_wrapper_box_shadow',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .ratings',
			]
		);
		// Text
		$this->add_control(
			'ratting_count_style_options_heading',
			[
				'label'     => esc_html__( 'Ratting Count Options', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'ratting_count_style_font_size',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .ratings .rating-count',
			]
		);
		$this->add_control(
			'ratting_count_style_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .ratings .rating-count' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_responsive_control(
			'ratting_count_style_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .ratings .rating-count' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		// Rating Icon Position Maker Start
		$this->add_control(
			'rating_wrapper_position_maker',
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
			'rating_wrapper_position',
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
					'{{WRAPPER}} .rs-testimonial-slider .ratings' => 'position: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'rating_wrapper_p_top',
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
					'rating_wrapper_position' => [ 'absolute', 'relative' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .ratings' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'rating_wrapper_p_right',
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
					'rating_wrapper_position' => [ 'absolute', 'relative' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .ratings' => 'right: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'rating_wrapper_p_bottom',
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
					'rating_wrapper_position' => [ 'absolute', 'relative' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .ratings' => 'bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'rating_wrapper_p_left',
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
					'rating_wrapper_position' => [ 'absolute', 'relative' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .ratings' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->end_popover();
		// Rating Icon Position Maker End

		$this->end_controls_section();
		// Ratings Icon Style End

		// Vendor Image Style Start
		$this->start_controls_section(
			'_section_vendor_image_style',
			[
				'label' => esc_html__( 'Author Image Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'vendor_img_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .vendor-img img' => 'width: {{SIZE}}{{UNIT}}; height: auto;'
				],
				'condition'  => [
					'slider_thumb!' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'vendor_img_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .vendor-img img' => 'height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};'
				],
				'condition'  => [
					'slider_thumb!' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'vendor_img_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .vendor-img img,
                        {{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .vendor-img img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);

		$this->add_control(
			'vendor_img_wrapper_ctrl_heading',
			[
				'label'     => esc_html__( 'Wrapper Control', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before'
			]
		);
		$this->add_control(
			'vendor_img_wrapper_overflow',
			[
				'label'     => esc_html__( 'Wrapper Overflow', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''        => esc_html__( 'Default', 'univet-addons' ),
					'visible' => esc_html__( 'Visible', 'univet-addons' ),
					'hidden'  => esc_html__( 'Hidden', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .vendor-img,
                        {{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .vendor-img' => 'overflow: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'vendor_img_wrapper_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .vendor-img' => 'width: {{SIZE}}{{UNIT}};'
				],
				'condition'  => [
					'slider_thumb!' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'vendor_img_wrapper_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .vendor-img' => 'height: {{SIZE}}{{UNIT}};'
				],
				'condition'  => [
					'slider_thumb!' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'vendor_img_wrapper_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .vendor-img,
                        {{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .vendor-img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
		$this->add_responsive_control(
			'vendor_img_wrapper_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .vendor-img,
                        {{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .vendor-img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				]
			]
		);
		$this->add_responsive_control(
			'vendor_img_wrapper_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .vendor-img,
                        {{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .vendor-img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->start_controls_tabs( 'vendor_img_wrapper_style_tabs' );
		$this->start_controls_tab(
			'vendor_img_wrapper_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'vendor_img_wrapper_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '
                                {{WRAPPER}} .rs-testimonial-slider .testimonial-inner .vendor-img,
                                {{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .vendor-img
                            ',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'vendor_img_wrapper_border',
				'selector' => '
                                {{WRAPPER}} .rs-testimonial-slider .testimonial-inner .vendor-img,
                                {{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .vendor-img
                            ',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'vendor_img_wrapper_box_shadow',
				'selector' => '
                                {{WRAPPER}} .rs-testimonial-slider .testimonial-inner .vendor-img,
                                {{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .vendor-img
                            ',
			]
		);
		$this->add_responsive_control(
			'vendor_img_scale',
			[
				'label'     => esc_html__( 'Transform Scale', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 2,
						'step' => 0.1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .swiper-slide .vendor-img' => 'transform: scale({{SIZE}});',
				],
				'condition' => [
					'slider_thumb' => 'yes'
				]
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'vendor_img_wrapper_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'vendor_img_wrapper_background_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '
                                {{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .vendor-img,
                                {{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .vendor-img:hover
                            ',
			]
		);
		$this->add_control(
			'vendor_img_wrapper_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .vendor-img,
                                {{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .vendor-img:hover' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'vendor_img_wrapper_box_shadow_hover',
				'selector' => '
                                {{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .vendor-img,
                                {{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .vendor-img:hover
                            ',
			]
		);
		$this->add_responsive_control(
			'vendor_img_scale_hover',
			[
				'label'     => esc_html__( 'Transform Scale', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 2,
						'step' => 0.1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .swiper-slide:not(.swiper-slide-active):hover .vendor-img' => 'transform: scale({{SIZE}});',
				],
				'condition' => [
					'slider_thumb' => 'yes'
				]
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'vendor_img_wrapper_active_tab',
			[
				'label'     => esc_html__( 'Active', 'univet-addons' ),
				'condition' => [
					'slider_centerMode' => 'true',
					'slider_thumb!'     => 'yes'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'vendor_img_wrapper_background_active',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .vendor-img',
			]
		);
		$this->add_control(
			'vendor_img_wrapper_border_color_active',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .vendor-img' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'vendor_img_wrapper_box_shadow_active',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .vendor-img',
			]
		);
		$this->end_controls_tab();
		// Thumbs Active Start
		$this->start_controls_tab(
			'vendor_img_thumb_mood_wrapper_active_tab',
			[
				'label'     => esc_html__( 'Active', 'univet-addons' ),
				'condition' => [
					'slider_thumb' => 'yes'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'vendor_img_thumb_mood_wrapper_background_active',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .swiper-slide.swiper-slide-active .vendor-img',
			]
		);
		$this->add_control(
			'vendor_img_thumb_mood_wrapper_border_color_active',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .swiper-slide.swiper-slide-active .vendor-img' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'vendor_img_thumb_mood_wrapper_box_shadow_active',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .swiper-slide.swiper-slide-active .vendor-img',
			]
		);
		$this->add_responsive_control(
			'vendor_img_scale_scale',
			[
				'label'     => esc_html__( 'Transform Scale', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => 0,
						'max'  => 2,
						'step' => 0.1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .swiper-slide.swiper-slide-active.vendor-img' => 'transform: scale({{SIZE}});',
				],
				'condition' => [
					'slider_thumb' => 'yes'
				]
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		// Vendor Image Style End

		// Company Logo Style Start
		$this->start_controls_section(
			'_section_company_logo_style',
			[
				'label'     => esc_html__( 'Company Logo Style', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'company_logo_show' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'logo_img_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img img' => 'width: {{SIZE}}{{UNIT}}; height: auto;'
				],
			]
		);
		$this->add_responsive_control(
			'logo_img_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img img' => 'height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};'
				],
			]
		);
		$this->add_responsive_control(
			'logo_img_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'logo_img_wrapper_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'logo_img_wrapper_margins',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',

				],
			]
		);
		$this->add_control(
			'logo_img_wrapper_ctrl_heading',
			[
				'label'     => esc_html__( 'Wrapper Control', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_control(
			'logo_img_wrapper_overflow',
			[
				'label'     => esc_html__( 'Wrapper Overflow', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''        => esc_html__( 'Default', 'univet-addons' ),
					'visible' => esc_html__( 'Visible', 'univet-addons' ),
					'hidden'  => esc_html__( 'Hidden', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img' => 'overflow: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'logo_img_wrapper_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img' => 'width: {{SIZE}}{{UNIT}};'
				],
			]
		);
		$this->add_responsive_control(
			'logo_img_wrapper_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img' => 'height: {{SIZE}}{{UNIT}};'
				],
			]
		);
		$this->add_responsive_control(
			'logo_img_wrapper_padding__',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'logo_img_wrapper_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'logo_img_wrapper_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		// Quote Icon Position Maker Start
		$this->add_control(
			'clogo_icon_position_maker',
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
			'clogo_position',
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
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img' => 'position: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'clogo_p_top',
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
					'clogo_position' => [ 'absolute', 'relative' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'clogo_p_right',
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
					'clogo_position' => [ 'absolute', 'relative' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img' => 'right: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'clogo_icon_p_bottom',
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
					'clogo_position' => [ 'absolute', 'relative' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img' => 'bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'clogo_icon_p_left',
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
					'clogo_position' => [ 'absolute', 'relative' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->end_popover();
		// Quote Icon Position Maker End

		$this->start_controls_tabs( 'clogo_icon_style_tabs' );
		$this->start_controls_tab(
			'clogo_icon_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'logo_img_wrapper_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'logo_img_wrapper_border',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'logo_img_wrapper_box_shadow',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .logo-img',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'clogo_icon_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'logo_img_wrapper_background_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .logo-img',
			]
		);
		$this->add_control(
			'logo_img_wrapper_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .logo-img' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'logo_img_wrapper_box_shadow_hover',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .logo-img',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'clogo_icon_active_tab',
			[
				'label'     => esc_html__( 'Active', 'univet-addons' ),
				'condition' => [
					'slider_centerMode' => 'true'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'logo_img_wrapper_background_active',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .logo-img',
			]
		);
		$this->add_control(
			'logo_img_wrapper_border_color_active',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .logo-img' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'logo_img_wrapper_box_shadow_active',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .logo-img',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		// Company Logo Style End

		// Content Style Start
		$this->start_controls_section(
			'_section_content_inner_style',
			[
				'label' => esc_html__( 'Content & Wrapper Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'content_wrapper_text_align',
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
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom' => 'text-align: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_display_style',
			[
				'label'     => esc_html__( 'Box Style (Inline / Block)', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex'  => [
						'title' => esc_html__( 'Inline', 'univet-addons' ),
						'icon'  => 'eicon-post-list',
					],
					'block' => [
						'title' => esc_html__( 'Block', 'univet-addons' ),
						'icon'  => 'eicon-posts-grid',
					],
				],
				'default'   => 'block',
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom' => 'display: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_vertical_align',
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
				'default'   => 'flex-start',
				'condition' => [
					'content_wrapper_display_style' => 'flex',
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom' => 'align-items: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_column_align',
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
				'default'   => 'row',
				'condition' => [
					'content_wrapper_display_style' => 'flex',
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom' => 'flex-direction: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_box_h_align',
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
				'default'   => 'flex-start',
				'condition' => [
					'content_wrapper_display_style' => 'flex',
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom' => 'justify-content: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_gap',
			[
				'label'      => esc_html__( 'Gap Between', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom' => 'gap: {{SIZE}}{{UNIT}};'
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_area_width',
			[
				'label'      => esc_html__( 'Area Width', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'show_border_effect',
			[
				'label'        => esc_html__( 'Show Border Effect', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'condition'    => [
					'testimonial_style' => '1',
					'slider_centerMode' => 'true'
				]
			]
		);
		$this->add_control(
			'border_effect_color',
			[
				'label'     => esc_html__( 'Effect Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom.border-effect:before,
                        {{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom.border-effect:after' => 'background: linear-gradient(90deg, rgba(0, 0, 0, 0) 0%, {{VALUE}} 50%, rgba(0, 0, 0, 0) 100%);',
				],
				'condition' => [
					'testimonial_style'  => '1',
					'show_border_effect' => 'yes',
					'slider_centerMode'  => 'true'
				]
			]
		);
		$this->add_control(
			'border_effect_color_active',
			[
				'label'     => esc_html__( 'Effect Color (Active)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .grid-item.swiper-slide.swiper-slide-active .testimonial-inner .testi-card-bottom.border-effect:before,
                        {{WRAPPER}} .rs-testimonial-slider .grid-item.swiper-slide.swiper-slide-active .testimonial-inner .testi-card-bottom.border-effect:after' => 'background: linear-gradient(90deg, rgba(0, 0, 0, 0) 0%, {{VALUE}} 50%, rgba(0, 0, 0, 0) 100%);',
				],
				'condition' => [
					'testimonial_style'  => '1',
					'show_border_effect' => 'yes',
					'slider_centerMode'  => 'true'
				]
			]
		);
		$this->add_responsive_control(
			'border_effect_height',
			[
				'label'      => esc_html__( 'Effect Height', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom.border-effect:before,
                        {{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom.border-effect:after' => 'height: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'testimonial_style'  => '1',
					'show_border_effect' => 'yes',
					'slider_centerMode'  => 'true'
				]
			]
		);

		// Name & Designation Control
		$this->add_control(
			'name_&_designation_ctrl_heading',
			[
				'label'     => esc_html__( 'Name & Designation Control', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
				'condition' => [
					'testimonial_style' => '1'
				]
			]
		);
		$this->add_responsive_control(
			'name_&_designation_display_style',
			[
				'label'     => esc_html__( 'Inline / Block', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex'  => [
						'title' => esc_html__( 'Inline', 'univet-addons' ),
						'icon'  => 'eicon-post-list',
					],
					'block' => [
						'title' => esc_html__( 'Block', 'univet-addons' ),
						'icon'  => 'eicon-posts-grid',
					],
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom .content-part' => 'display: {{VALUE}};',
				],
				'condition' => [
					'testimonial_style' => '1'
				]
			]
		);
		$this->add_responsive_control(
			'name_&_designation__vertical_align',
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
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom .content-part' => 'align-items: {{VALUE}};',
				],
				'condition' => [
					'testimonial_style' => '1'
				]
			]
		);
		$this->add_responsive_control(
			'name_&_designation_column_align',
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
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom .content-part' => 'flex-direction: {{VALUE}};',
				],
				'condition' => [
					'testimonial_style' => '1'
				]
			]
		);
		$this->add_responsive_control(
			'name_&_designation_h_align',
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
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom .content-part' => 'justify-content: {{VALUE}};',
				],
				'condition' => [
					'testimonial_style' => '1'
				]
			]
		);
		$this->add_responsive_control(
			'name_&_designation_gap_between',
			[
				'label'      => esc_html__( 'Gap Between', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-card-bottom .content-part' => 'gap: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'testimonial_style' => '1'
				]
			]
		);

		// Name
		$this->add_control(
			'name_ctrl_heading',
			[
				'label'     => esc_html__( 'Name Control', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'name_typography',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part .name,
                        {{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part-modify .name',
			]
		);
		$this->add_responsive_control(
			'name_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part .name,
                        {{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part-modify .name' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'name_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part .name,
                        {{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part-modify .name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->start_controls_tabs( 'name_text_style_tabs' );
		$this->start_controls_tab(
			'name_text_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_control(
			'name_text_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part .name,
                                {{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part-modify .name' => 'color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'name_text_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_control(
			'name_text_color_hover',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .content-part .name,
                                {{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .content-part-modify .name' => 'color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'name_text_active_tab',
			[
				'label'     => esc_html__( 'Active', 'univet-addons' ),
				'condition' => [
					'slider_centerMode' => 'true'
				]
			]
		);
		$this->add_control(
			'name_text_color_active',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .content-part .name,
                                {{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .content-part-modify .name' => 'color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();

		// Description
		$this->add_control(
			'description_ctrl_heading',
			[
				'label'     => esc_html__( 'Description Control', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_control(
			'description_text_align',
			[
				'label'     => esc_html__( 'Description Alignment', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .descripti' => 'text-align: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'description_typography',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .descripti',
			]
		);
		$this->add_responsive_control(
			'description_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .descripti' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'description_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .descripti' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'description_max_width',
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
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .descripti' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'description_border',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .descripti',
			]
		);
		$this->start_controls_tabs( 'description_style_tabs' );
		$this->start_controls_tab(
			'description_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_control(
			'description_text_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .descripti' => 'color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'description_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_control(
			'description_text_color_hover',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .descripti' => 'color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'description_active_tab',
			[
				'label'     => esc_html__( 'Active', 'univet-addons' ),
				'condition' => [
					'slider_centerMode' => 'true'
				]
			]
		);
		$this->add_control(
			'description_text_color_active',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .descripti' => 'color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();

		// Designation
		$this->add_control(
			'designation_ctrl_heading',
			[
				'label'     => esc_html__( 'Designation Control', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'designation_typography',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part .testi-designation,
                        {{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part-modify .testi-designation',
			]
		);
		$this->add_responsive_control(
			'designation_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part .testi-designation,
                        {{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part-modify .testi-designation' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'designation_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part .testi-designation,
                        {{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part-modify .testi-designation' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->start_controls_tabs( 'designation_style_tabs' );
		$this->start_controls_tab(
			'designation_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_control(
			'designation_text_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part .testi-designation,
                                {{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part-modify .testi-designation' => 'color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'designation_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_control(
			'designation_text_color_hover',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .content-part .testi-designation,
                                {{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .content-part-modify .testi-designation' => 'color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'designation_active_tab',
			[
				'label'     => esc_html__( 'Active', 'univet-addons' ),
				'condition' => [
					'slider_centerMode' => 'true'
				]
			]
		);
		$this->add_control(
			'designation_text_color_active',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .content-part .testi-designation,
                                {{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .content-part-modify .testi-designation' => 'color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();

		// Title & Designation Flex Style 3
		$this->add_control(
			'title_designation_style',
			[
				'label'     => esc_html__( 'Title & Designation Style', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
				'condition' => [
					'testimonial_style' => '3'
				]
			]
		);
		$this->add_control(
			'separator_content_show',
			[
				'label'        => esc_html__( 'Separator Show/Hide', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [
					'testimonial_style' => '3'
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'      => 'separator_content_typography',
				'selector'  => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-separator',
				'condition' => [
					'separator_content_show' => 'yes',
					'testimonial_style'      => '3'
				]
			]
		);
		$this->start_controls_tabs(
			'separator_content_style_tabs',
			[
				'condition' => [
					'separator_content_show' => 'yes',
					'testimonial_style'      => '3'
				]
			]
		);
		$this->start_controls_tab(
			'separator_content_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_control(
			'separator_content_color',
			[
				'label'     => esc_html__( 'Separator Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .testi-separator' => 'color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'separator_content_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_control(
			'separator_content_hover_color',
			[
				'label'     => esc_html__( 'Separator Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .testi-separator' => 'color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'separator_content_active_tab',
			[
				'label'     => esc_html__( 'Active', 'univet-addons' ),
				'condition' => [
					'slider_centerMode' => 'true'
				]
			]
		);
		$this->add_control(
			'separator_content_active_color',
			[
				'label'     => esc_html__( 'Separator Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .testi-separator' => 'color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'title_designation_display_style',
			[
				'label'     => esc_html__( 'Display Style (Inline / Block)', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex'  => [
						'title' => esc_html__( 'Inline', 'univet-addons' ),
						'icon'  => 'eicon-post-list',
					],
					'block' => [
						'title' => esc_html__( 'Block', 'univet-addons' ),
						'icon'  => 'eicon-posts-grid',
					],
				],
				'default'   => 'flex',
				'toggle'    => true,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part-modify' => 'display: {{VALUE}};',
				],
				'condition' => [
					'testimonial_style' => '3'
				]
			]
		);
		$this->add_responsive_control(
			'title_designation_vertical_align',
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
				'default'   => 'flex-start',
				'condition' => [
					'title_designation_display_style' => 'flex',
					'testimonial_style'               => '3'
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part-modify' => 'align-items: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'title_designation_column_align',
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
				'default'   => 'row',
				'condition' => [
					'title_designation_display_style' => 'flex',
					'testimonial_style'               => '3'
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part-modify' => 'flex-direction: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'title_designation_box_h_align',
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
				'default'   => 'flex-start',
				'condition' => [
					'title_designation_display_style' => 'flex',
					'testimonial_style'               => '3'
				],
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part-modify' => 'justify-content: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'title_designation_gap',
			[
				'label'      => esc_html__( 'Gap Between', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 15,
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .content-part-modify' => 'gap: {{SIZE}}{{UNIT}};'
				],
				'condition'  => [
					'title_designation_display_style' => 'flex',
					'testimonial_style'               => '3'
				]
			]
		);
		$this->end_controls_section();
		// Content Style End

		// Title Style Start
		$this->start_controls_section(
			'_section_testi_title_style',
			[
				'label' => esc_html__( 'Title Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .title',
			]
		);
		$this->add_responsive_control(
			'title_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'title_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->start_controls_tabs( 'title_style_tabs' );
		$this->start_controls_tab(
			'title_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_control(
			'title_text_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner .title' => 'color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'title_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_control(
			'title_text_hover_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .testimonial-inner:hover .title' => 'color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'title_active_tab',
			[
				'label'     => esc_html__( 'Active', 'univet-addons' ),
				'condition' => [
					'slider_centerMode' => 'true'
				]
			]
		);
		$this->add_control(
			'title_text_active_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-testimonial-slider .swiper-slide.swiper-slide-active .testimonial-inner .title' => 'color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		// Title Style End

		// Slider Control Style Start
		$this->rs_sl_nav_style_control();
		// Slider Control Style End

	}

	protected function render(): void {

		$settings         = $this->get_settings_for_display();
		$unique   		  =  'id-'.$this->get_id();
		$clip_path_enable = ( 'yes' == $settings[ 'right_clip_path_enable' ] ) ? 'clip-path-css' : '';
		$borderEffect     = ( 'yes' === $settings[ 'show_border_effect' ] ) ? 'border-effect' : '';
		$layout           = $settings[ 'layout' ];
		$grid_cols        = ( 'slider' === $layout ) ? 'swiper-slide' : '';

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
				'class' => [
					'swiper',
					'rs-addon-slider'
				]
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
		$this->add_render_attribute(
			'wrapper',
			[
				'class' => [
					'rs-testimonial-slider',
					'style' . $settings[ 'testimonial_style' ],
					$clip_path_enable
				],
			]
		);
		if ( empty( $settings[ 'testi_list' ] ) ) {
			return;
		}

		if ( 'slider' === $layout ) {
			echo '<div ' . $this->get_render_attribute_string( 'main' ) . '>'; // Slider Main Open
		} ?>
        <div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
            <div class="<?php echo esc_attr( ( 'slider' === $layout ) ? 'swiper-wrapper' : 'grid-wrapper' ); ?>">
				<?php foreach ( $settings[ 'testi_list' ] as $index => $item ) :
					$vendor_image = wp_get_attachment_image_url( $item[ 'vendor_image' ][ 'id' ], 'full' );
					$company_logo = wp_get_attachment_image_url( $item[ 'company_logo' ][ 'id' ], 'full' );
					$name         = ! empty( $item[ 'name' ] ) ? $item[ 'name' ] : '';
					$title        = ! empty( $item[ 'title' ] ) ? $item[ 'title' ] : '';
					$description  = ! empty( $item[ 'description' ] ) ? $item[ 'description' ] : '';
					$designation  = ! empty( $item[ 'designation' ] ) ? $item[ 'designation' ] : '';

					// Rating Start
					if ( $settings[ 'ratings_show' ] == 'yes' ) {
						$ratings     = $item[ 'ratings' ];
						$ratingstars = '';
						$fullStars   = floor( $ratings );
						$halfStar    = ( $ratings - $fullStars ) == 0.5;
						for ( $i = 1; $i <= 5; $i ++ ) {
							$class = ( $i <= $fullStars ) ? 'ri-star-fill' : 'ri-star-line';

							if ( $i == $fullStars + 1 && $halfStar ) {
								$class = 'ri-star-half-line';
							}
							$ratingstars .= '<i class="' . $class . '"></i>';
						}
					}
					if ( '3' == $settings[ 'testimonial_style' ] ) {
						include RSADDONS_INCLUDES . 'widgets/templates/testimonial/style3.php';
					} elseif ( '2' == $settings[ 'testimonial_style' ] ) {
						include RSADDONS_INCLUDES . 'widgets/templates/testimonial/style2.php';
					} else {
						include RSADDONS_INCLUDES . 'widgets/templates/testimonial/style1.php';
					}
				endforeach; ?>
            </div>
        </div>
		<?php if ( 'slider' === $layout ) { ?>
			<?php if ( 'yes' == $settings[ 'slider_thumb' ] ) { ?>
                <div class="rs-thumb-sl swiper">
                    <div class="swiper-wrapper">
						<?php foreach ( $settings[ 'testi_list' ] as $index => $item ) {
							$vendor_image = wp_get_attachment_image_url( $item[ 'vendor_image' ][ 'id' ], 'full' ); ?>
                            <div class="swiper-slide">
                                <div class="vendor-img">
                                    <img src="<?php echo esc_url( $vendor_image ); ?>" alt="<?php echo esc_attr( Control_Media::get_image_alt( $item[ 'vendor_image' ] ) ); ?>">
                                </div>
                            </div>
						<?php } ?>
                    </div>
                </div>
			<?php }
			$this->rs_render_sl_nav_content();

			echo '</div>'; // Slider Main End
		}
	}
}