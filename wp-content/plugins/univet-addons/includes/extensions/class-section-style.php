<?php

namespace RSAddons\Extensions;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || die();

class Section_Style {

	public function __construct() {
		add_action( 'elementor/element/container/section_layout/after_section_end', [ $this, 'register_control' ] );
	}

	public function register_control( $element ): void {
		$element->start_controls_section(
			'section_rs_sec_style_control',
			[
				'label' => __( 'RS Section Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_LAYOUT
			]
		);

		$element->add_control(
			'rs_sec_position_position_maker',
			[
				'label'        => esc_html__( 'Position Maker', 'univet-addons' ),
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label_off'    => esc_html__( 'Default', 'univet-addons' ),
				'label_on'     => esc_html__( 'Custom', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$element->start_popover();

		$element->add_responsive_control(
			'rs_sec_position_position',
			[
				'label'     => esc_html__( 'Position', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''         => esc_html__( 'Default', 'univet-addons' ),
					'unset'    => esc_html__( 'Unset', 'univet-addons' ),
					'absolute' => esc_html__( 'Absolute', 'univet-addons' ),
					'relative' => esc_html__( 'Relative', 'univet-addons' ),
					'sticky'   => esc_html__( 'Sticky', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}}' => 'position: {{VALUE}};',
				],
			]
		);

		$element->add_responsive_control(
			'rs_sec_position_p_top',
			[
				'label'      => esc_html__( 'Top', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [ 'min' => - 1000, 'max' => 1000 ],
					'%'  => [ 'min' => - 100, 'max' => 100 ],
				],
				'condition'  => [
					'rs_sec_position_position' => [ 'absolute', 'relative', 'sticky' ]
				],
				'selectors'  => [
					'{{WRAPPER}}' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$element->add_responsive_control(
			'rs_sec_position_p_right',
			[
				'label'      => esc_html__( 'Right', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [ 'min' => - 1000, 'max' => 1000 ],
					'%'  => [ 'min' => - 100, 'max' => 100 ],
				],
				'condition'  => [
					'rs_sec_position_position' => [ 'absolute', 'relative', 'sticky' ]
				],
				'selectors'  => [
					'{{WRAPPER}}' => 'right: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$element->add_responsive_control(
			'rs_sec_position_p_bottom',
			[
				'label'      => esc_html__( 'Bottom', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [ 'min' => - 1000, 'max' => 1000 ],
					'%'  => [ 'min' => - 100, 'max' => 100 ],
				],
				'condition'  => [
					'rs_sec_position_position' => [ 'absolute', 'relative', 'sticky' ]
				],
				'selectors'  => [
					'{{WRAPPER}}' => 'bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$element->add_responsive_control(
			'rs_sec_position_p_left',
			[
				'label'      => esc_html__( 'Left', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [ 'min' => - 1000, 'max' => 1000 ],
					'%'  => [ 'min' => - 100, 'max' => 100 ],
				],
				'condition'  => [
					'rs_sec_position_position' => [ 'absolute', 'relative', 'sticky' ]
				],
				'selectors'  => [
					'{{WRAPPER}}' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$element->add_responsive_control(
			'rs_z_index_control',
			[
				'label'     => esc_html__( 'Z-Index', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min'  => - 999,
						'max'  => 999,
						'step' => 1,
					],
				],
				'selectors' => [
					'{{WRAPPER}}' => 'z-index: {{SIZE}};',
				],
			]
		);

		$element->end_popover();

		$element->add_responsive_control(
			'rs_sec_blur',
			[
				'label'     => esc_html__( 'Backdrop Blur', 'univet-addons' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [
					'px' => [
						'min' => 0,
						'max' => 120,
					],
				],
				'selectors' => [
					'{{WRAPPER}}' => 'backdrop-filter: blur({{SIZE}}px) !important;',
				],
				'separator' => 'before',
			]
		);

		$element->end_controls_section();
	}
}