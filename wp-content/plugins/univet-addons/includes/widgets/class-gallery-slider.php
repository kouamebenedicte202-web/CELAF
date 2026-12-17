<?php

namespace RSAddons\Widgets;

use Elementor\Control_Media;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Utils;
use RSAddons\Abstracts\Widget_Base;
use RSAddons\Traits\Swiper_Config;

defined( 'ABSPATH' ) || die();

class Gallery_Slider extends Widget_Base {

	use Swiper_Config;

	public function get_title(): string {
		return esc_html__( 'RS Gallery', 'univet-addons' );
	}

	public function widget_keywords(): array {
		return [ 'gallery', 'gallery slider' ];
	}

	public function widget_styles(): array {
		return [ 'rs-swiper', 'rs-gallery-slider' ];
	}

	public function widget_scripts(): array {
		return [ 'rs-swiper' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'_section_gallery_slider',
			[
				'label' => esc_html__( 'Gallery Content', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Layout Type', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'slider',
				'options' => [
					'slider' => esc_html__( 'Slider', 'univet-addons' ),
					'grid'   => esc_html__( 'Grid', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-gallery-slider .grid-wrapper' => 'grid-template-columns: repeat({{SIZE}}, 1fr);'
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
					'{{WRAPPER}} .rs-gallery-slider .grid-wrapper' => 'row-gap: {{ROW}}{{UNIT}}; column-gap: {{COLUMN}}{{UNIT}};',
				],
				'condition'  => [
					'layout!' => 'slider'
				]
			]
		);
		$this->add_control(
			'slider_thumb',
			[
				'label'        => esc_html__( 'Thumbnail Slider', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
				'frontend_available' => true,
				'condition'    => [
					'layout' => 'slider'
				]
			]
		);
		$this->add_control(
			'light_box',
			[
				'label'        => esc_html__( 'Popup Image', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
			]
		);
		$this->add_control(
			'light_box_icon',
			[
				'label'       => esc_html__( 'Popup Icon', 'univet-addons' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [
					'value'   => 'fas fa-plus',
					'library' => 'fa-solid',
				],
				'condition'   => [
					'light_box' => 'yes'
				],
				'skin'        => 'inline',
				'label_block' => false,
			]
		);
		$this->add_control(
			'media_caption',
			[
				'label'        => esc_html__( 'Attachment Caption', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before'
			]
		);
		$this->add_control(
			'glass_effect',
			[
				'label'        => esc_html__( 'Glass Effect', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'No', 'univet-addons' ),
				'label_off'    => esc_html__( 'Yes', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
			]
		);
		$this->add_control(
			'gallery_overlay',
			[
				'label'        => esc_html__( 'Gallery Overlay', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'No', 'univet-addons' ),
				'label_off'    => esc_html__( 'Yes', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
			]
		);
		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'      => 'thumbnail',
				'default'   => 'full',
				'separator' => 'before',
			]
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'gallery_image',
			[
				'label'   => esc_html__( 'Layer Image', 'univet-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);
		$repeater->add_responsive_control(
			'this_width',
			[
				'label'      => esc_html__( 'Item Width (Grid Layout)', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 1000,
						'step' => 5,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default'    => [
					'unit' => '%',
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-gallery-slider .row {{CURRENT_ITEM}}' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'slider_list',
			[
				'show_label' => false,
				'type'       => Controls_Manager::REPEATER,
				'fields'     => $repeater->get_controls(),
				'default'    => [
					[ 'gallery_image' => [ 'url' => Utils::get_placeholder_image_src() ] ],
					[ 'gallery_image' => [ 'url' => Utils::get_placeholder_image_src() ] ],
					[ 'gallery_image' => [ 'url' => Utils::get_placeholder_image_src() ] ],
					[ 'gallery_image' => [ 'url' => Utils::get_placeholder_image_src() ] ],
					[ 'gallery_image' => [ 'url' => Utils::get_placeholder_image_src() ] ],
					[ 'gallery_image' => [ 'url' => Utils::get_placeholder_image_src() ] ],
					[ 'gallery_image' => [ 'url' => Utils::get_placeholder_image_src() ] ],
					[ 'gallery_image' => [ 'url' => Utils::get_placeholder_image_src() ] ],
				]
			]
		);
		$this->end_controls_section();

		// Slider Control Start
		$this->rs_sl_config_control( true );
		// Slider Control Start

		// Thumb Slider Control Start
		$this->rs_thumb_sl_config_control( true, [ 'sl_thumb_vertical' => 'vertical' ] );
		// Thumb Slider Control Start

		// Thumbnail Style Start
		$this->start_controls_section(
			'_section_thumbnail_style',
			[
				'label'     => esc_html__( 'Thumbnail & Gallery Wrapper', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'slider_thumb' => 'yes',
					'layout'           => 'slider'
				]
			]
		);
		$this->add_control(
			'g_thumb_sl_wrapper_options',
			[
				'label'   => esc_html__( 'Both Wrapper Options', 'univet-addons' ),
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

		$this->add_control(
			'gallery_wrapper_options',
			[
				'label'     => esc_html__( 'Gallery Wrapper Options', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading2',
				'separator' => 'before'
			]
		);
		$this->add_responsive_control(
			'gallery_wrapper_width',
			[
				'label'      => esc_html__( 'Wrapper Width', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-gallery-slider' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'thumb_wrapper_options',
			[
				'label'     => esc_html__( 'Thumbnail Wrapper Options', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading2',
				'separator' => 'before'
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
			'thumb_wrapper_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'thumb_wrapper_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'thumb_wrapper_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				],
			]
		);
		$this->add_responsive_control(
			'thumb_wrapper_background_blur',
			[
				'label'     => esc_html__( 'Background Blur', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl' => 'backdrop-filter: blur({{SIZE}}px);',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'thumb_wrapper_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'thumb_wrapper_border',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'thumb_wrapper_box_shadow',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl',
			]
		);
		// Thumbnail Wrapper Position Maker Start
		$this->add_control(
			'thumb_wrapper_position_maker',
			[
				'label'        => esc_html__( 'Position Maker', 'univet-addons' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'Default', 'univet-addons' ),
				'label_on'     => esc_html__( 'Custom', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->start_popover();
		$this->add_responsive_control(
			'thumb_wrapper_position',
			[
				'label'     => esc_html__( 'Position', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''         => esc_html__( 'Default', 'univet-addons' ),
					'unset'    => esc_html__( 'Unset', 'univet-addons' ),
					'relative' => esc_html__( 'Relative', 'univet-addons' ),
					'absolute' => esc_html__( 'Absolute', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl' => 'position: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'thumb_wrapper_p_top',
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
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl' => 'top: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'thumb_wrapper_position' => [ 'relative', 'absolute' ]
				]
			]
		);
		$this->add_responsive_control(
			'thumb_wrapper_p_right',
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
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl' => 'right: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'thumb_wrapper_position' => [ 'relative', 'absolute' ]
				]
			]
		);
		$this->add_responsive_control(
			'thumb_wrapper_p_bottom',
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
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl' => 'bottom: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'thumb_wrapper_position' => [ 'relative', 'absolute' ]
				]
			]
		);
		$this->add_responsive_control(
			'thumb_wrapper_p_left',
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
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl' => 'left: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'thumb_wrapper_position' => [ 'relative', 'absolute' ]
				]
			]
		);
		$this->end_popover();
		// Thumbnail Wrapper Position Maker End
		$this->end_controls_section();
		// Thumbnail Style End

		// Gallery Style Start
		$this->start_controls_section(
			'_section_gallery_style',
			[
				'label' => esc_html__( 'Gallery Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'g_img_options',
			[
				'label'   => esc_html__( 'Image Options', 'univet-addons' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);
		$this->add_responsive_control(
			'g_img_width',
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
					'{{WRAPPER}} .rs-gallery-slider .g-item .image-part img' => 'width: {{SIZE}}{{UNIT}}; height: auto;',
				],
			]
		);
		$this->add_responsive_control(
			'g_img_height',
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
					'{{WRAPPER}} .rs-gallery-slider .g-item .image-part img' => 'height: {{SIZE}}{{UNIT}} !important;',
				],
			]
		);
		$this->add_control(
			'img_object_fit',
			[
				'label'     => esc_html__( 'Object Fit', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''           => esc_html__( 'Default', 'univet-addons' ),
					'cover'      => esc_html__( 'Cover', 'univet-addons' ),
					'contain'    => esc_html__( 'Contain', 'univet-addons' ),
					'fill'       => esc_html__( 'Fill', 'univet-addons' ),
					'none'       => esc_html__( 'None', 'univet-addons' ),
					'scale-down' => esc_html__( 'Scale Down', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .rs-gallery-slider .g-item .image-part img' => 'object-fit: {{VALUE}} !important;',
				],
			]
		);
		$this->add_control(
			'img_object_position',
			[
				'label'     => esc_html__( 'Object Position', 'univet-addons' ),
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
					'bottom right'  => esc_html__( 'Bottom Right', 'univet-addons' )
				],
				'selectors' => [
					'{{WRAPPER}} .rs-gallery-slider .g-item .image-part img' => 'object-position: {{VALUE}} !important;',
				],
			]
		);
		$this->add_responsive_control(
			'g_img_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-gallery-slider:not(.lightbox-enabled) .g-item .image-part img,
                        {{WRAPPER}} .rs-gallery-slider.lightbox-enabled .g-item .image-part a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'popup_icon_heading',
			[
				'label'     => esc_html__( 'Popup Icon', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
				'condition' => [
					'light_box' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'popup_icon_area_size',
			[
				'label'      => esc_html__( 'Area Size', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-gallery-slider .image-part a .lightbox-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'light_box' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'popup_icon_font_size',
			[
				'label'      => esc_html__( 'Icon Size', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-gallery-slider .image-part a .lightbox-icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'light_box' => 'yes'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'popup_icon_border',
				'label'     => esc_html__( 'Border', 'univet-addons' ),
				'selector'  => '{{WRAPPER}} .rs-gallery-slider .image-part a .lightbox-icon',
				'condition' => [
					'light_box' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'popup_icon_border',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-gallery-slider .image-part a .lightbox-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'  => [
					'light_box' => 'yes'
				]
			]
		);
		$this->add_control(
			'popup_icon_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-gallery-slider .image-part a .lightbox-icon' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'popup_icon_bg',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-gallery-slider .image-part a .lightbox-icon' => 'background-color: {{VALUE}}',
				],
				'condition' => [
					'light_box' => 'yes'
				]
			]
		);
		$this->add_control(
			'popup_img_overly',
			[
				'label'     => esc_html__( 'Overly Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .image-part a::after' => 'background-color: {{VALUE}}',
				],
				'condition' => [
					'light_box' => 'yes'
				],
				'separator' => 'before'
			]
		);
		$this->add_control(
			'gallery_overlay_options',
			[
				'label'     => esc_html__( 'Gallery Overlay', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
				'condition' => [
					'gallery_overlay' => 'yes'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'gallery_overlay_bg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .rs-gallery-slider .g-item .image-part::before',
				'condition' => [
					'gallery_overlay' => 'yes'
				]
			]
		);
		$this->add_control(
			'g_img_wrapper_options',
			[
				'label'     => esc_html__( 'Wrapper Options', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before'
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
					'{{WRAPPER}} .rs-gallery-slider .swiper-wrapper, {{WRAPPER}} .rs-gallery-slider .row' => 'text-align: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_img_wrapper_display_style',
			[
				'label'     => esc_html__( 'Display Style (Inline / Block)', 'univet-addons' ),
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
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .rs-gallery-slider .g-item .image-part' => 'display: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_img_wrapper_column_align',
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
					'{{WRAPPER}} .rs-gallery-slider .g-item .image-part' => 'flex-direction: {{VALUE}};',
				],
				'condition' => [
					'g_img_wrapper_display_style' => 'flex'
				]
			]
		);
		$this->add_responsive_control(
			'g_img_wrapper_v_align',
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
					'{{WRAPPER}} .rs-gallery-slider .g-item .image-part' => 'align-items: {{VALUE}};',
				],
				'condition' => [
					'g_img_wrapper_display_style' => 'flex'
				]
			]
		);
		$this->add_responsive_control(
			'g_img_wrapper_h_align',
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
					'{{WRAPPER}} .rs-gallery-slider .g-item .image-part' => 'justify-content: {{VALUE}};',
				],
				'condition' => [
					'g_img_wrapper_display_style' => 'flex'
				]
			]
		);

		$this->add_responsive_control(
			'g_overflow',
			[
				'label'     => esc_html__( 'Overflow', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''        => esc_html__( 'Default', 'univet-addons' ),
					'hidden'  => esc_html__( 'Hidden', 'univet-addons' ),
					'visible' => esc_html__( 'Visible', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .rs-gallery-slider:not(.lightbox-enabled) .g-item .image-part,
                        {{WRAPPER}} .rs-gallery-slider.lightbox-enabled .g-item .image-part a' => 'overflow: {{VALUE}};',
				],
				'separator' => 'before'
			]
		);

		$this->add_responsive_control(
			'g_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-gallery-slider .g-item .image-part' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .rs-gallery-slider .g-item .image-part' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .rs-gallery-slider .g-item .image-part' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_item_min_height_full',
			[
				'label'       => esc_html__( 'Item Min Height', 'univet-addons' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px', '%', 'custom' ],
				'range'       => [
					'px' => [
						'min' => 0,
						'max' => 1500,
					],
				],
				'selectors'   => [
					'{{WRAPPER}} .rs-gallery-slider .g-item .image-part' => 'min-height: {{SIZE}}{{UNIT}};'
				],
				'render_type' => 'template'
			]
		);
		$this->add_responsive_control(
			'g_filter_blur',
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
					'{{WRAPPER}} .rs-gallery-slider .g-item .image-part' => 'backdrop-filter: blur({{SIZE}}{{UNIT}});',
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'g_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-gallery-slider .g-item .image-part',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'g_border',
				'selector' => '{{WRAPPER}} .rs-gallery-slider .g-item .image-part',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'g_box_shadow',
				'selector' => '{{WRAPPER}} .rs-gallery-slider .g-item .image-part',
			]
		);
		$this->end_controls_section();
		// Gallery Style End

		// Image Style Start
		$this->start_controls_section(
			'_section_thumb_style',
			[
				'label'     => esc_html__( 'Thumbnail Style', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'slider_thumb' => 'yes',
					'layout'           => 'slider'
				]
			]
		);
		$this->add_control(
			'image_heading',
			[
				'label'   => esc_html__( 'Image Options', 'univet-addons' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);
		$this->add_responsive_control(
			'img_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1500,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .image-part img' => 'width: {{SIZE}}{{UNIT}}; height: auto;'
				],
			]
		);
		$this->add_responsive_control(
			'img_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1500,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .image-part img' => 'height: {{SIZE}}{{UNIT}};'
				],
			]
		);
		$this->add_control(
			'img_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .image-part img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'img_wrapper_heading',
			[
				'label'     => esc_html__( 'Wrapper Options', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
			]
		);
		$this->add_responsive_control(
			'img_wrapper_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1500,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .image-part' => 'width: {{SIZE}}{{UNIT}};'
				],
			]
		);
		$this->add_responsive_control(
			'img_wrapper_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 1500,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .image-part' => 'height: {{SIZE}}{{UNIT}};'
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'img_wrapper_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .image-part',
			]
		);
		$this->add_control(
			'img_wrapper_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .image-part' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'img_wrapper_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .image-part' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
				],
			]
		);
		$this->add_control(
			'img_wrapper_parent_margin',
			[
				'label'      => esc_html__( 'Parent Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->start_controls_tabs(
			'thumb_img_style_tabs'
		);
		$this->start_controls_tab(
			'thumb_img_style_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'img_wrapper_border',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .image-part',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'img_wrapper_box_shadow',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .image-part',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'thumb_img_style_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);
		$this->add_control(
			'img_wrapper_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .image-part:hover' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'img_wrapper_box_shadow_hover',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .image-part:hover',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'thumb_img_style_active_tab',
			[
				'label' => esc_html__( 'Active', 'univet-addons' ),
			]
		);
		$this->add_control(
			'img_wrapper_border_color_active',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .swiper-slide-thumb-active .image-part' => 'border-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'img_wrapper_box_shadow_active',
				'selector' => '{{WRAPPER}} .rsaddon-unique-slider .rs-thumb-sl .swiper-slide-thumb-active .image-part',
			]
		);
		$this->end_controls_tab();

		$this->end_controls_tabs();
		$this->end_controls_section();
		// Image Style End

		// Content Style Start
		$this->start_controls_section(
			'_section_content_style',
			[
				'label'     => esc_html__( 'Content Style', 'univet-addons' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'media_caption' => 'yes',
				]
			]
		);
		$this->add_control(
			'content_wrapper_options_heading',
			[
				'label'   => esc_html__( 'Wrapper Options', 'univet-addons' ),
				'type'    => Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);
		$this->add_responsive_control(
			'content_wrapper_align',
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
					'{{WRAPPER}} .rs-gallery-slider .content-part' => 'text-align: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_width',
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
					'{{WRAPPER}} .rs-gallery-slider .content-part' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_max_width',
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
					'{{WRAPPER}} .rs-gallery-slider .content-part' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_min_width',
			[
				'label'      => esc_html__( 'Min Width', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-gallery-slider .content-part' => 'min-width: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .rs-gallery-slider .content-part' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .rs-gallery-slider .content-part' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-gallery-slider .content-part' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'content_wrapper_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-gallery-slider .content-part',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'content_wrapper_border',
				'selector' => '{{WRAPPER}} .rs-gallery-slider .content-part',
			]
		);
		// Position Maker Start
		$this->add_control(
			'content_wrapper_position_maker',
			[
				'label'        => esc_html__( 'Position Maker', 'univet-addons' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'Default', 'univet-addons' ),
				'label_on'     => esc_html__( 'Custom', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->start_popover();
		$this->add_responsive_control(
			'content_wrapper_position',
			[
				'label'     => esc_html__( 'Position', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''         => esc_html__( 'Default', 'univet-addons' ),
					'unset'    => esc_html__( 'Unset', 'univet-addons' ),
					'relative' => esc_html__( 'Relative', 'univet-addons' ),
					'absolute' => esc_html__( 'Absolute', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .rs-gallery-slider .content-part' => 'position: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'content_wrapper_p_top',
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
				'selectors'  => [
					'{{WRAPPER}} .rs-gallery-slider .content-part' => 'top: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'content_wrapper_position' => [ 'relative', 'absolute' ]
				]
			]
		);
		$this->add_responsive_control(
			'content_wrapper_p_right',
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
				'selectors'  => [
					'{{WRAPPER}} .rs-gallery-slider .content-part' => 'right: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'content_wrapper_position' => [ 'relative', 'absolute' ]
				]
			]
		);
		$this->add_responsive_control(
			'content_wrapper_p_bottom',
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
				'selectors'  => [
					'{{WRAPPER}} .rs-gallery-slider .content-part' => 'bottom: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'content_wrapper_position' => [ 'relative', 'absolute' ]
				]
			]
		);
		$this->add_responsive_control(
			'content_wrapper_p_left',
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
				'selectors'  => [
					'{{WRAPPER}} .rs-gallery-slider .content-part' => 'left: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'content_wrapper_position' => [ 'relative', 'absolute' ]
				]
			]
		);
		$this->end_popover();
		// Position Maker End

		$this->add_control(
			'content_caption_options_heading',
			[
				'label'     => esc_html__( 'Caption Options', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading2',
				'separator' => 'before',
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'caption_typography',
				'selector' => '{{WRAPPER}} .rs-gallery-slider .content-part .m-caption',
			]
		);
		$this->add_control(
			'caption_color',
			[
				'label'     => esc_html__( 'Text Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-gallery-slider .content-part .m-caption' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_responsive_control(
			'caption_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-gallery-slider .content-part .m-caption' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
		// Content Style End

		// Slider Control Style Start
		$this->rs_sl_nav_style_control();
		// Slider Control Style End

	}

	protected function render() {

		$settings 		= $this->get_settings_for_display();
		$id       		= $this->get_id();
		$unique   		= $id . '-' . wp_rand( 2012, 35120 );
		$layout         = $settings[ 'layout' ];
		$slideItem      = 0;
		$slideThumbItem = 0;
		$galleryOverlay = ( 'yes' === $settings[ 'gallery_overlay' ] ) ? 'gallery-overlay' : '';
		$lightBoxCls    = ( 'yes' === $settings[ 'light_box' ] ) ? 'lightbox-enabled' : '';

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

			$this->add_render_attribute( 'main', [
				'id'    => 'rs-unique-slider-' . $unique,
				'class' => [
					'rsaddon-unique-slider rs-gallery-thumb-slider',
					$sliderNavCls,
					$sliderDotsCls
				],
			] );

			$this->add_render_attribute( 'wrapper', [
				'dir'   => ( 'true' === $rtl ) ? 'rtl' : 'ltr',
				'class' => [
					'swiper',
					'rs-addon-slider'
				]
			] );
		}
		$this->add_render_attribute(
			'wrapper',
			[
				'class' => [
					'rs-gallery-slider',
					$lightBoxCls
				],
			]
		);

		if ( empty( $settings[ 'slider_list' ] ) ) {
			return;
		}
		if ( 'slider' === $layout ) {
			echo '<div ' . $this->get_render_attribute_string( 'main' ) . '>'; // Slider Main Open
		} ?>
        <div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
			<div class="<?php echo esc_attr( ( 'slider' === $layout ) ? 'swiper-wrapper' : 'grid-wrapper' ); ?>">
				<?php foreach ( $settings[ 'slider_list' ] as $index => $item ) :
					$slideItem ++;
					$slideThumbItem ++;
					$gallery_image = wp_get_attachment_image_url( $item[ 'gallery_image' ][ 'id' ], $settings[ 'thumbnail_size' ] );
					if ( ! $gallery_image ) {
						$gallery_image = Utils::get_placeholder_image_src();
					}
					$image_id      = $item[ 'gallery_image' ][ 'id' ];
					$image_alt     = Control_Media::get_image_alt( $item[ 'gallery_image' ] );
					$image_caption = ! empty( get_post( $image_id )->post_excerpt ) ? get_post( $image_id )->post_excerpt : '';
					$mediaCaption  = $settings[ 'media_caption' ] === 'yes' ? ( ! empty( $image_caption ) ? $image_caption : $image_alt ) : '';
					$loopUnique    = $id . '_' . wp_rand( 45454, 88687 );
					?>
					<div class="<?php echo esc_attr( ( 'slider' === $layout ) ? 'swiper-slide' : '' ); ?> g-item elementor-repeater-item-<?php echo esc_attr( $item[ '_id' ] ); ?>">
						<div class="image-part <?php echo esc_attr( $galleryOverlay ); ?> unique-<?php echo esc_attr( $loopUnique ); ?>">
							<?php if ( 'yes' === $settings[ 'light_box' ] ) { ?>
								<a href="<?php echo esc_url( $gallery_image ); ?>"
								data-elementor-open-lightbox="yes"
								data-elementor-lightbox-slideshow="gallery-<?php echo esc_attr( $unique ); ?>"
								data-elementor-lightbox-title="<?php echo esc_attr( $mediaCaption ); ?>">
									<img src="<?php echo esc_url( $gallery_image ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>">
									<?php if ( ! empty( $settings[ 'light_box_icon' ][ 'value' ] ) ) : ?>
										<span class="lightbox-icon">
											<?php Icons_Manager::render_icon( $settings[ 'light_box_icon' ] ) ?>
										</span>
									<?php endif; ?>
								</a>
							<?php } else { ?>
								<img src="<?php echo esc_url( $gallery_image ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>">
							<?php } ?>
						</div>
						<?php if ( ( 'yes' === $settings[ 'media_caption' ] ) ) { ?>
							<div class="content-part">
								<div class="m-caption"><?php echo esc_html( $mediaCaption ); ?></div>
							</div>
						<?php } ?>
					</div>
				<?php endforeach; ?>
			</div>
        </div>
		<?php if ( 'slider' === $layout ) {
			if ( 'yes' == $settings[ 'slider_thumb' ] ) { ?>
				<div class="swiper rs-thumb-sl" thumbsSlider="" lenis-prevent-default>
					<div class="swiper-wrapper">
						<?php foreach ( $settings[ 'slider_list' ] as $index => $item ) {
							$slideItem ++;
							$gallery_image = wp_get_attachment_image_url( $item[ 'gallery_image' ][ 'id' ], $settings[ 'thumbnail_size' ] );
							if ( ! $gallery_image ) {
								$gallery_image = Utils::get_placeholder_image_src();
							} ?>
							<div class="swiper-slide item-<?php echo esc_attr( $slideItem ); ?>">
								<div class="image-part">
									<img src="<?php echo esc_url( $gallery_image ); ?>" alt="<?php echo esc_attr( Control_Media::get_image_alt( $item[ 'gallery_image' ] ) ); ?>">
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