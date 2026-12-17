<?php

namespace RSAddons\Traits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;

defined( 'ABSPATH' ) || die();

trait Button_Helper {

	protected function register_button_content_controls( $args = [] ): void {
		$args = wp_parse_args( $args, [
			'conditions'    => [],
			'default_text'  => esc_html__( 'Sample', 'univet-addons' ),
			'text_label'    => esc_html__( 'Text', 'univet-addons' ),
			'link_control'  => true,
			'align_control' => true,
		] );

		$this->add_control(
			'trait_btn_style',
			[
				'label'     => esc_html__( 'Button Style', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'default',
				'options'   => [
					'default'  => esc_html__( 'Default', 'univet-addons' ),
					'gradient' => esc_html__( 'Gradient', 'univet-addons' ),
				],
				'condition' => $args[ 'conditions' ],
			]
		);

		$this->add_control(
			'trait_btn_text',
			[
				'label'       => $args[ 'text_label' ],
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => [
					'active' => true,
				],
				'default'     => $args[ 'default_text' ],
				'placeholder' => $args[ 'text_label' ],
				'ai'          => false,
				'label_block' => true,
				'condition'   => $args[ 'conditions' ],
			]
		);

		if ( $args[ 'link_control' ] ) {
			$this->add_control(
				'trait_btn_link',
				[
					'label'     => esc_html__( 'Link', 'univet-addons' ),
					'type'      => Controls_Manager::URL,
					'dynamic'   => [
						'active' => true,
					],
					'default'   => [
						'url' => '#',
					],
					'condition' => $args[ 'conditions' ],
				]
			);
		}

		$this->add_control(
			'trait_btn_icon',
			[
				'label'       => esc_html__( 'Icon', 'univet-addons' ),
				'type'        => Controls_Manager::ICONS,
				'default'     => [
					'value'   => 'fas fa-angle-double-right',
					'library' => 'fa-solid',
				],
				'skin'        => 'inline',
				'label_block' => false,
				'condition'   => $args[ 'conditions' ],
			]
		);

		$start = is_rtl() ? 'right' : 'left';
		$end   = is_rtl() ? 'left' : 'right';

		$this->add_control(
			'trait_btn_icon_align',
			[
				'label'                => esc_html__( 'Icon Position', 'univet-addons' ),
				'type'                 => Controls_Manager::CHOOSE,
				'default'              => is_rtl() ? 'row' : 'row-reverse',
				'options'              => [
					'row'         => [
						'title' => esc_html__( 'Start', 'univet-addons' ),
						'icon'  => "eicon-h-align-{$start}",
					],
					'row-reverse' => [
						'title' => esc_html__( 'End', 'univet-addons' ),
						'icon'  => "eicon-h-align-{$end}",
					],
				],
				'selectors_dictionary' => [
					'left'  => is_rtl() ? 'row-reverse' : 'row',
					'right' => is_rtl() ? 'row' : 'row-reverse',
				],
				'selectors'            => [
					'{{WRAPPER}} .rs-button' => 'flex-direction: {{VALUE}};',
				],
				'condition'            => array_merge(
					$args[ 'conditions' ],
					[ 'trait_btn_icon[value]!' => '', ]
				),
				'toggle'               => false,
			]
		);

		if ( $args[ 'align_control' ] ) {
			$this->add_responsive_control(
				'trait_btn_align',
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
						]
					],
					'toggle'    => true,
					'selectors' => [
						'{{WRAPPER}}' => 'text-align: {{VALUE}}'
					],
					'condition' => $args[ 'conditions' ],
				]
			);
		}

		$this->add_control(
			'trait_btn_anim_heading',
			[
				'label'     => esc_html__( 'Animation', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
				'condition' => $args[ 'conditions' ],
			]
		);

		$this->add_control(
			'trait_btn_text_anim',
			[
				'label'       => esc_html__( 'Text Animation', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => false,
				'options'     => [
					'none'        => esc_html__( 'None', 'univet-addons' ),
					'flip-top'    => esc_html__( 'Flip Top', 'univet-addons' ),
					'flip-bottom' => esc_html__( 'Flip Bottom', 'univet-addons' ),
				],
				'default'     => 'none',
				'condition'   => array_merge(
					$args[ 'conditions' ],
					[ 'trait_btn_text!' => '', ]
				)
			]
		);

		$this->add_control(
			'trait_btn_icon_anim',
			[
				'label'       => esc_html__( 'Icon Animation', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => false,
				'options'     => [
					'none'           => esc_html__( 'None', 'univet-addons' ),
					'flip-top'       => esc_html__( 'Flip Top', 'univet-addons' ),
					'flip-right'     => esc_html__( 'Flip Right', 'univet-addons' ),
					'flip-bottom'    => esc_html__( 'Flip Bottom', 'univet-addons' ),
					'flip-left'      => esc_html__( 'Flip Left', 'univet-addons' ),
					'flip-top-right' => esc_html__( 'Flip Angle (Top Right)', 'univet-addons' ),
					'flip-top-left'  => esc_html__( 'Flip Angle (Top Left)', 'univet-addons' ),
					'rotate-90'      => esc_html__( 'Rotate 90', 'univet-addons' ),
				],
				'default'     => 'none',
				'condition'   => array_merge(
					$args[ 'conditions' ],
					[ 'trait_btn_icon[value]!' => '', ]
				)
			]
		);
	}

	protected function register_button_style_controls(): void {
		$this->add_responsive_control(
			'trait_btn_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'trait_btn_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'trait_btn_fixed_size',
			[
				'label'        => esc_html__( 'Fixed Size', 'univet-addons' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'None', 'univet-addons' ),
				'label_on'     => esc_html__( 'Custom', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->start_popover();

		$this->add_responsive_control(
			'trait_btn_width',
			[
				'label'      => esc_html__( 'Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom', 'vw' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-button' => 'width: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'trait_btn_fixed_size' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'trait_btn_height',
			[
				'label'      => esc_html__( 'Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom', 'vh' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-button' => 'height: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'trait_btn_fixed_size' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'trait_btn_content_justify',
			[
				'label'     => esc_html__( 'Justify Content', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'start'         => [
						'title' => esc_html__( 'Start', 'univet-addons' ),
						'icon'  => 'eicon-justify-start-h',
					],
					'center'        => [
						'title' => esc_html__( 'Center', 'univet-addons' ),
						'icon'  => 'eicon-justify-center-h',
					],
					'space-between' => [
						'title' => esc_html__( 'Space Between', 'univet-addons' ),
						'icon'  => 'eicon-justify-space-between-h',
					],
					'end'           => [
						'title' => esc_html__( 'End', 'univet-addons' ),
						'icon'  => 'eicon-justify-end-h',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rs-button' => 'justify-content: {{VALUE}};',
				],
				'condition' => [
					'trait_btn_fixed_size' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'trait_btn_content_align',
			[
				'label'     => esc_html__( 'Align Items', 'univet-addons' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'start'  => [
						'title' => esc_html__( 'Start', 'univet-addons' ),
						'icon'  => 'eicon-justify-start-v',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'univet-addons' ),
						'icon'  => 'eicon-justify-center-v',
					],
					'end'    => [
						'title' => esc_html__( 'End', 'univet-addons' ),
						'icon'  => 'eicon-justify-end-v',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .rs-button' => 'align-items: {{VALUE}};',
				],
				'condition' => [
					'trait_btn_fixed_size' => 'yes'
				]
			]
		);

		$this->end_popover();

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'trait_btn_typo',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .rs-button',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'trait_btn_border',
				'label'    => esc_html__( 'Border', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .rs-button',
			]
		);

		$this->add_responsive_control(
			'trait_btn_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 'trait_btn_style_tabs' );

		$this->start_controls_tab(
			'trait_btn_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);

		$this->add_control(
			'trait_btn_text_color',
			[
				'label'     => esc_html__( 'Text Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-button' => '--text-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'trait_btn_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-button' => 'background-color: {{VALUE}}',
				],
				'condition' => [
					'trait_btn_style' => 'default'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'trait_btn_gradient_bg',
				'types'     => [ 'classic', 'gradient' ],
				'exclude'   => [ 'image' ],
				'selector'  => '{{WRAPPER}} .rs-button::before',
				'condition' => [
					'trait_btn_style' => 'gradient'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'trait_btn_shadow',
				'selector' => '{{WRAPPER}} .rs-button',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'trait_btn_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);

		$this->add_control(
			'trait_btn_text_color_h',
			[
				'label'     => esc_html__( 'Text Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-button:hover' => '--text-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'trait_btn_bg_color_',
			[
				'label'     => esc_html__( 'Background Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-button:hover' => 'background-color: {{VALUE}}',
				],
				'condition' => [
					'trait_btn_style' => 'default'
				]
			]
		);

		$this->add_control(
			'trait_btn_border_color_hover',
			[
				'label'     => esc_html__( 'Border Color', 'fancy-post-grid' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-button:hover' => 'border-color: {{VALUE}}',
				],
				'condition' => [
					'trait_btn_border_border!' => ''
				]
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'trait_btn_gradient_bg_h',
				'types'     => [ 'classic', 'gradient' ],
				'exclude'   => [ 'image' ],
				'selector'  => '{{WRAPPER}} .rs-button::after',
				'condition' => [
					'trait_btn_style' => 'gradient'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'trait_btn_shadow_h',
				'selector' => '{{WRAPPER}} .rs-button:hover',
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'trait_btn_icon_heading',
			[
				'label'     => esc_html__( 'Icon', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'classes'   => 'rs-control-type-heading',
				'condition' => [
					'trait_btn_icon[value]!' => ''
				]
			]
		);

		$this->add_responsive_control(
			'trait_btn_icon_space',
			[
				'label'      => esc_html__( 'Icon Spacing', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-button' => 'gap: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'trait_btn_icon[value]!' => ''
				]
			]
		);

		$this->add_responsive_control(
			'trait_btn_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-button .button-icon' => 'font-size: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'trait_btn_icon[value]!' => ''
				]
			]
		);

		$this->add_responsive_control(
			'trait_btn_icon_v_align',
			[
				'label'      => esc_html__( 'Vertical Align', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-button .button-icon' => 'top: {{SIZE}}{{UNIT}}',
				],
				'condition'  => [
					'trait_btn_icon[value]!' => ''
				]
			]
		);

		$this->start_controls_tabs(
			'trait_btn_icon_style_tabs',
			[
				'condition' => [
					'trait_btn_icon[value]!' => ''
				]
			]
		);

		$this->start_controls_tab(
			'trait_btn_icon_normal_tab',
			[
				'label' => esc_html__( 'Normal', 'univet-addons' ),
			]
		);

		$this->add_control(
			'trait_btn_icon_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-button .button-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'trait_btn_icon_hover_tab',
			[
				'label' => esc_html__( 'Hover', 'univet-addons' ),
			]
		);

		$this->add_control(
			'trait_btn_icon_color_h',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-button:hover .button-icon' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();
	}

	protected function render_button( $args = [] ): void {
		$this->remove_render_attribute( 'rs_button' );
		$this->remove_render_attribute( 'rs_button_text' );

		$settings = $this->get_settings_for_display();
		$args     = wp_parse_args( $args, [
			'dynamic_url' => '',
		] );

		$this->add_render_attribute( 'rs_button', [
			'class' => 'rs-button style-' . $settings[ 'trait_btn_style' ] . ' icon-anim-' . $settings[ 'trait_btn_icon_anim' ] . ' text-anim-' . $settings[ 'trait_btn_text_anim' ],
		] );

		if ( ! empty( $args[ 'dynamic_url' ] ) ) {
			$this->add_render_attribute( 'rs_button', 'href', $args[ 'dynamic_url' ] );
		} else {
			$this->add_link_attributes( 'rs_button', $settings[ 'trait_btn_link' ] );
		}

		$this->add_render_attribute( 'rs_button_text', 'class', 'button-text' );

		if ( 'none' !== $settings[ 'trait_btn_text_anim' ] ) {
			$this->add_render_attribute( 'rs_button_text', 'data-text', $settings[ 'trait_btn_text' ] );
		}

		?>
        <a <?php $this->print_render_attribute_string( 'rs_button' ); ?>>
			<?php if ( ! empty( $settings[ 'trait_btn_icon' ][ 'value' ] ) ) : ?>
                <span class="button-icon">
                    <?php
                    Icons_Manager::render_icon( $settings[ 'trait_btn_icon' ], [ 'aria-hidden' => 'true' ] );

                    if ( 'none' !== $settings[ 'trait_btn_icon_anim' ] && 'rotate-90' !== $settings[ 'trait_btn_icon_anim' ] ) {
	                    Icons_Manager::render_icon( $settings[ 'trait_btn_icon' ], [ 'aria-hidden' => 'true' ] );
                    }
                    ?>
                </span>
			<?php endif; ?>
			<?php if ( ! empty( $settings[ 'trait_btn_text' ] ) ) : ?>
                <span <?php $this->print_render_attribute_string( 'rs_button_text' ); ?>>
                    <?php echo esc_html( $settings[ 'trait_btn_text' ] ); ?>
                </span>
			<?php endif; ?>
        </a>
		<?php
	}
}