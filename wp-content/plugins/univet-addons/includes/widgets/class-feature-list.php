<?php

namespace RSAddons\Widgets;

use Elementor\Control_Media;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use RSAddons\Abstracts\Widget_Base;

defined( 'ABSPATH' ) || die();

class Feature_List extends Widget_Base {

	public function get_title(): string {
		return esc_html__( 'RS Features List', 'univet-addons' );
	}

	public function widget_keywords(): array {
		return [ 'list', 'features', 'heading', 'plan' ];
	}

	public function widget_styles(): array {
		return [ 'rs-feature-list' ];
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Content', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'feature_title',
			[
				'label'       => esc_html__( 'Feature Title', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'placeholder' => esc_html__( 'Feature Title', 'univet-addons' ),
				'separator'   => 'before',
			]
		);
		$this->add_control(
			'feature_text',
			[
				'label'       => esc_html__( 'Feature Text', 'univet-addons' ),
				'type'        => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'placeholder' => esc_html__( 'Feature Text', 'univet-addons' ),
				'separator'   => 'before',
			]
		);
		$this->add_control(
			'feature_image',
			[
				'label'     => esc_html__( 'Feature Image', 'univet-addons' ),
				'type'      => Controls_Manager::MEDIA,
				'separator' => 'before',
			]
		);
		$this->add_control(
			'image_alignment',
			[
				'label'   => esc_html__( 'Image Alignment', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'top-image',
				'options' => [
					'top-image'  => esc_html__( 'Top', 'univet-addons' ),
					'left-image' => esc_html__( 'left', 'univet-addons' ),
				],
			]
		);
		$this->add_responsive_control(
			'title_and_img_main_wrapper_alignment',
			[
				'label'     => esc_html__( 'Img & Title Wrapper Alignment', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Top', 'univet-addons' ),
						'icon'  => 'eicon-align-start-h',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'univet-addons' ),
						'icon'  => 'eicon-align-center-h',
					],
					'flex-end'   => [
						'title' => esc_html__( 'Bottom', 'univet-addons' ),
						'icon'  => 'eicon-align-end-h',
					],

				],
				'default'   => 'center',
				'toggle'    => true,
				'selectors' => [
					'{{WRAPPER}} .rs-features-list-content li' => 'align-items: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'add_link',
			[
				'label'        => esc_html__( 'Add Link', 'univet-addons' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_control(
			'border_option',
			[
				'label'     => esc_html__( 'Border Option', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'border-disable',
				'options'   => [
					'border-disable' => esc_html__( 'Disable', 'univet-addons' ),
					'border-enable'  => esc_html__( 'Enable', 'univet-addons' ),
				],
				'condition' => [
					'image_alignment' => 'left-image',
				],
			]
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'text',
			[
				'label'   => esc_html__( 'Text', 'univet-addons' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( '100GB free space with hosting', 'univet-addons' ),
			]
		);
		$repeater->add_control(
			'feature_list_link',
			[
				'label'       => esc_html__( 'Link', 'univet-addons' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( '#', 'univet-addons' ),
				'options'     => [ 'url', 'is_external', 'nofollow' ],
				'default'     => [
					'url'         => '#',
					'is_external' => true,
					'nofollow'    => true,
				],
				'label_block' => true,
				'condition'   => [
					'add_link' => 'yes',
				],
			]
		);
		$repeater->add_control(
			'icon_type',
			[
				'label'   => esc_html__( 'Select Icon Type', 'univet-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'icon',
				'options' => [
					'icon'  => esc_html__( 'Icon', 'univet-addons' ),
					'image' => esc_html__( 'Image', 'univet-addons' ),
				],
			]
		);
		$repeater->add_control(
			'icon',
			[
				'label'     => esc_html__( 'Icon', 'univet-addons' ),
				'type'      => \Elementor\Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-check',
					'library' => 'fa-solid'
				],
				'condition' => [
					'icon_type' => 'icon',
				],
			]
		);
		$repeater->add_control(
			'selected_image',
			[
				'label' => esc_html__( 'Choose Image', 'univet-addons' ),
				'type'  => Controls_Manager::MEDIA,

				'condition' => [
					'icon_type' => 'image',
				],
			]
		);

		$this->add_control(
			'features_list',
			[
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'show_label'  => false,
				'default'     => [
					[
						'text'              => esc_html__( '100GB Free Space with Hosting', 'univet-addons' ),
						'icon'              => 'fa fa-check',
						'feature_list_link' => [
							'url' => '#',
						],
					],
					[
						'text'              => esc_html__( 'Responsive Features List', 'univet-addons' ),
						'icon'              => 'fa fa-check',
						'feature_list_link' => [
							'url' => '#',
						],
					],
					[
						'text'              => esc_html__( 'Auto Renew After Finish', 'univet-addons' ),
						'icon'              => 'fa fa-close',
						'feature_list_link' => [
							'url' => '#',
						],
					],
					[
						'text'              => esc_html__( 'Hurry UP! RSElements Now Free', 'univet-addons' ),
						'icon'              => 'fa fa-check',
						'feature_list_link' => [
							'url' => '#',
						],
					],
				],
				'title_field' => '{{{ text }}}',
			]
		);
		$this->end_controls_section();


		$this->start_controls_section(
			'_section_style_general',
			[
				'label' => esc_html__( 'General', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'background_color',
				'label'    => esc_html__( 'List Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-features-list li',
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'background_hover_color',
				'label'    => esc_html__( 'List Hover Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-features-list li:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'general_box_shadow',
				'exclude'  => [
					'box_shadow_position',
				],
				'selector' => '{{WRAPPER}} .rs-features-list li'
			]
		);

		$this->add_responsive_control(
			'general_padding',
			[
				'label'      => esc_html__( 'List Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .rs-features-list li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'general_margin',
			[
				'label'      => esc_html__( 'List Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-features-list li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'list_item_border',
				'selector' => '{{WRAPPER}} .rs-features-list li'
			]
		);
		$this->add_responsive_control(
			'features_title_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-features-list li' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'_section_style_title',
			[
				'label' => esc_html__( 'Title, Description & Image', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Description Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-features-list-content .feature-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .rs-features-list-content .feature-title',
			]
		);
		$this->add_responsive_control(
			'title_margin',
			[
				'label'      => esc_html__( 'Title Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-features-list-content .feature-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'desc_color',
			[
				'label'     => esc_html__( 'Description Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-features-list-content .desc' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'desc_margin',
			[
				'label'      => esc_html__( 'Description Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-features-list-content .desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'image_width',
			[
				'label'      => esc_html__( 'Image Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-features-list-content .feature-image img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'image_height',
			[
				'label'      => esc_html__( 'Image Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-features-list-content .feature-image img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'image_margin',
			[
				'label'      => esc_html__( 'Image Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-features-list-content .feature-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'image_border_color',
			[
				'label'     => esc_html__( 'Border Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-features-list-content.border-enable .feature-image img'                                                                              => 'border-color: {{VALUE}};',
					'{{WRAPPER}} .rs-features-list-content.border-enable .feature-image:after, {{WRAPPER}} .rs-features-list-content.border-enable .feature-image:before' => 'background: {{VALUE}};',
				],
				'condition' => [
					'border_option' => 'border-enable',
				],
			]
		);
		$this->end_controls_section();


		$this->start_controls_section(
			'_section_style_text',
			[
				'label' => esc_html__( 'Text', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'text__alignment',
			[
				'label'     => esc_html__( 'Text Alignment', 'univet-addons' ),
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
					'{{WRAPPER}} .list-feature-content' => 'text-align: {{VALUE}};',
				]
			]
		);
		$this->add_control(
			'text_color',
			[
				'label'     => esc_html__( 'Text Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-feature-text' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'text_hover_color',
			[
				'label'     => esc_html__( 'Text Hover Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-features-list li:hover .rs-feature-text, {{WRAPPER}} .rs-features-list li:hover .rs-feature-text a' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'text_typography',
				'selector' => '{{WRAPPER}} .rs-feature-text',
			]
		);
		$this->end_controls_section();


		$this->start_controls_section(
			'_section_style_icon',
			[
				'label' => esc_html__( 'Icon & image', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'icon_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-features-list li i'        => 'color: {{VALUE}};',
					'{{WRAPPER}} .rs-features-list li svg path' => 'fill: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'icon_bg',
				'label'    => esc_html__( 'Icon Background', 'univet-addons' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '
                    {{WRAPPER}} .rs-features-list li img,
                    {{WRAPPER}} .rs-features-list li i,
                    {{WRAPPER}} .rs-features-list li svg
                ',
			]
		);
		$this->add_responsive_control(
			'icon_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-features-list li img,
                    {{WRAPPER}} .rs-features-list li i,
                    {{WRAPPER}} .rs-features-list li svg' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-features-list li img, {{WRAPPER}} .rs-features-list li i, {{WRAPPER}} .rs-features-list li svg' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'list_item_icon_border',
				'selector' => '{{WRAPPER}} .rs-features-list li img, {{WRAPPER}} .rs-features-list li i, {{WRAPPER}} .rs-features-list li svg',

			]
		);
		$this->add_responsive_control(
			'features_icon_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-features-list li img, {{WRAPPER}} .rs-features-list li i, {{WRAPPER}} .rs-features-list li svg' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'icon_wrapper_heading',
			[
				'label'   => esc_html__( 'Image/Icon Wrapper Border', 'textdomain' ),
				'type'    => \Elementor\Controls_Manager::HEADING,
				'classes' => 'rs-control-type-heading',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'list_item_icon_wrapper_border',
				'selector'  => '{{WRAPPER}} .rs-features-list li .list-feature-image',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'icon_wrapper_padding',
			[
				'label'      => esc_html__( 'Wrapper Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} ..rs-features-list li .list-feature-image' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'icon_wrapper_margin',
			[
				'label'      => esc_html__( 'Wrapper Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-features-list li .list-feature-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'icon_size',
			[
				'label'      => esc_html__( 'Icon Font Size', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-features-list li i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .rs-features-list li svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}} !important;',
				],
			]
		);
		$this->add_responsive_control(
			'icon_width',
			[
				'label'      => esc_html__( 'Icon Width', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-features-list li img, {{WRAPPER}} .rs-features-list li i' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_height',
			[
				'label'      => esc_html__( 'Icon Height', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-features-list li img, {{WRAPPER}} .rs-features-list li i' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_line_height',
			[
				'label'      => esc_html__( 'Line Height', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-features-list li img, {{WRAPPER}} .rs-features-list li i' => 'line-height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon__alignment',
			[
				'label'     => esc_html__( 'Icon Alignment', 'univet-addons' ),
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
					'{{WRAPPER}} .rs-features-list li i' => 'text-align: {{VALUE}};',
				]
			]
		);
		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display(); ?>

        <div class="rs-features-list-content <?php echo esc_html( $settings[ 'image_alignment' ] ); ?> <?php echo esc_html( $settings[ 'border_option' ] ); ?>">

			<?php if ( ! empty( $settings[ 'feature_image' ][ 'url' ] ) ) : ?>
                <div class="feature-image">
                    <img src="<?php echo esc_url( $settings[ 'feature_image' ][ 'url' ] ); ?>" alt="<?php echo esc_attr( Control_Media::get_image_alt( $settings[ 'feature_image' ] ) ); ?>"/>
                </div>
			<?php endif; ?>

            <div class="feature-content">
				<?php if ( ! empty( $settings[ 'feature_title' ] ) ) { ?>
                    <h3 class="feature-title"><?php echo esc_html( $settings[ 'feature_title' ] ); ?> </h3>
				<?php } ?>

				<?php if ( ! empty( $settings[ 'feature_text' ] ) ) { ?>
                    <div class="desc"><?php echo esc_html( $settings[ 'feature_text' ] ); ?> </div>
				<?php } ?>

				<?php if ( is_array( $settings[ 'features_list' ] ) ) : ?>
                    <ul class="rs-features-list">
						<?php foreach ( $settings[ 'features_list' ] as $index => $feature ) :
							$name_key = $this->get_repeater_setting_key( 'text', 'features_list', $index );
							$this->add_inline_editing_attributes( $name_key, 'basic' );
							$this->add_render_attribute( $name_key, 'class', 'rs-feature-text' );
							?>
                            <li class="<?php echo esc_attr( 'elementor-repeater-item-' . $feature[ '_id' ] ); ?>">
								<?php if ( 'image' === $feature[ 'icon_type' ] ) {
									if ( ! empty( $feature[ 'selected_image' ][ 'id' ] ) ) { ?>
                                        <div class="list-feature-image">
                                            <img src="<?php echo esc_url( $feature[ 'selected_image' ][ 'url' ] ); ?>" alt="<?php echo esc_attr( Control_Media::get_image_alt( $settings[ 'selected_image' ] ) ); ?>">
                                        </div>
									<?php }
								} else {
									if ( ! empty( $feature[ 'icon' ][ 'value' ] ) ) {
										\Elementor\Icons_Manager::render_icon( $feature[ 'icon' ], [ 'aria-hidden' => 'true' ] );
									}
								} ?>
                                <div class="list-feature-content">
                                    <span <?php $this->print_render_attribute_string( $name_key ); ?>><?php echo wp_kses_post( $feature[ 'text' ] ); ?></span>
                                </div>
                            </li>
						<?php endforeach; ?>
                    </ul>
				<?php endif; ?>
            </div>
        </div>
		<?php
	}
}