<?php

namespace RSAddons\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use RSAddons\Abstracts\Widget_Base;


defined( 'ABSPATH' ) || die();

class Divider extends Widget_Base {

	public function get_title(): string {
		return esc_html__( 'RS Divider', 'univet-addons' );
	}

	public function widget_keywords(): array {
		return [ 'divider', 'separator' ];
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'g_setting_section',
			[
				'label' => esc_html__( 'Setting', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT
			]
		);
		$this->add_control(
			'divider_text',
			[
				'label'       => esc_html__( 'Divider Text', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'placeholder' => esc_html__( 'Type your text here', 'univet-addons' ),
			]
		);

		// Scroll Progress Options
		$this->add_control(
			'scroll_progress_opt_heading',
			[
				'label'     => esc_html__( 'Scroll Progress', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before'
			]
		);
		$this->add_control(
			'scroll_progress',
			[
				'label'        => esc_html__( 'Show Progress', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);
		$this->add_control(
			'scroll_progress_dir',
			[
				'label'     => esc_html__( 'Progress Direction', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'horizontal',
				'options'   => [
					'vertical'   => esc_html__( 'Vertical', 'univet-addons' ),
					'horizontal' => esc_html__( 'Horizontal', 'univet-addons' ),
				],
				'condition' => [
					'scroll_progress' => 'yes'
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'scroll_progress_background',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .rs-divider .rs-divider-scroll-progress',
				'condition' => [
					'scroll_progress' => 'yes'
				]
			]
		);

		// Dot Options
		$this->add_control(
			'dot_opt_heading',
			[
				'label'     => esc_html__( 'Dot Options', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before'
			]
		);
		$this->add_control(
			'show_dots',
			[
				'label'        => esc_html__( 'Show Dot', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'univet-addons' ),
				'label_off'    => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);
		$this->add_control(
			'dot_color',
			[
				'label'     => esc_html__( 'Dot Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-divider.dot-enable::before, {{WRAPPER}} .rs-divider.dot-enable::after' => 'background: {{VALUE}};',
				],
				'condition' => [
					'show_dots' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'dot_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-divider.dot-enable::before, {{WRAPPER}} .rs-divider.dot-enable::after' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'  => [
					'show_dots' => 'yes'
				]
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name'     => 'dot_border',
				'selector' => '{{WRAPPER}} .rs-divider.dot-enable::before, {{WRAPPER}} .rs-divider.dot-enable::after',
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'dot_wrapper_box_shadow',
				'selector' => '{{WRAPPER}} .rs-divider.dot-enable::before, {{WRAPPER}} .rs-divider.dot-enable::after',
			]
		);

		$this->add_responsive_control(
			'dot_width',
			[
				'label'      => esc_html__( 'Dot Width', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 8,
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-divider.dot-enable::before, {{WRAPPER}} .rs-divider.dot-enable::after' => 'width: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'show_dots' => 'yes'
				]
			]
		);
		$this->add_responsive_control(
			'dot_height',
			[
				'label'      => esc_html__( 'Dot Height', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'custom' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
					'%'  => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 8,
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-divider.dot-enable::before, {{WRAPPER}} .rs-divider.dot-enable::after' => 'height: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'show_dots' => 'yes'
				]
			]
		);

            // Left Dot Style End
            $this->add_control(
                'left_dot_position_popover_toggle',
                [
                    'type' => Controls_Manager::POPOVER_TOGGLE,
                    'label' => esc_html__( 'Left Dot', 'univet-addons' ),
                    'label_off' => esc_html__( 'Default', 'univet-addons' ),
                    'return_value' => 'yes',
					'separator' => 'before',
					'condition' => [
						'show_dots' => 'yes'
					]
                ]
            );
            
            $this->start_popover();
				$this->add_control(
					'show_left_dot',
					[
						'label' => esc_html__( 'Show/Hide', 'univet-addons' ),
						'type' => Controls_Manager::CHOOSE,
						'options' => [
							'block' => [
								'title' => esc_html__( 'Show', 'univet-addons' ),
								'icon' => 'eicon-check',
							],
							'none' => [
								'title' => esc_html__( 'Hide', 'univet-addons' ),
								'icon' => 'eicon-editor-close',
							],
						],
						'default' => '',
						'toggle' => true,
						'selectors' => [
                            '{{WRAPPER}} .rs-divider.dot-enable::before' => 'display: {{VALUE}} !important;',
                        ],
						'condition' => [
							'show_dots' => 'yes'
						]
					]
				);
                $this->add_responsive_control(
                    'left_dot_p_top',
                    [
                        'label' => esc_html__( 'Top', 'univet-addons' ),
                        'type' => Controls_Manager::SLIDER,
                        'size_units' => [ 'px', '%', 'custom' ],
                        'range' => [
                            'px' => [
                                'min' => -1000,
                                'max' => 1000,
                            ],
                            '%' => [
                                'min' => -100,
                                'max' => 100,
                            ],
                        ],
                        'selectors' => [
                            '{{WRAPPER}} .rs-divider.dot-enable::before' => 'top: {{SIZE}}{{UNIT}};',
                        ],
						'condition' => [
							'show_dots' => 'yes'
						]
                    ]
                );
                $this->add_responsive_control(
                    'left_dot_p_right',
                    [
                        'label' => esc_html__( 'Right', 'univet-addons' ),
                        'type' => Controls_Manager::SLIDER,
                        'size_units' => [ 'px', '%', 'custom' ],
                        'range' => [
                            'px' => [
                                'min' => -1000,
                                'max' => 1000,
                            ],
                            '%' => [
                                'min' => -100,
                                'max' => 100,
                            ],
                        ],
                        'selectors' => [
                            '{{WRAPPER}} .rs-divider.dot-enable::before' => 'right: {{SIZE}}{{UNIT}};',
                        ],
						'condition' => [
							'show_dots' => 'yes'
						]
                    ]
                );
                $this->add_responsive_control(
                    'left_dot_p_bottom',
                    [
                        'label' => esc_html__( 'Bottom', 'univet-addons' ),
                        'type' => Controls_Manager::SLIDER,
                        'size_units' => [ 'px', '%', 'custom' ],
                        'range' => [
                            'px' => [
                                'min' => -1000,
                                'max' => 1000,
                            ],
                            '%' => [
                                'min' => -100,
                                'max' => 100,
                            ],
                        ],
                        'selectors' => [
                            '{{WRAPPER}} .rs-divider.dot-enable::before' => 'bottom: {{SIZE}}{{UNIT}};',
                        ],
						'condition' => [
							'show_dots' => 'yes'
						]
                    ]
                );
                $this->add_responsive_control(
                    'left_dot_p_left',
                    [
                        'label' => esc_html__( 'Left', 'univet-addons' ),
                        'type' => Controls_Manager::SLIDER,
                        'size_units' => [ 'px', '%', 'custom' ],
                        'range' => [
                            'px' => [
                                'min' => -1000,
                                'max' => 1000,
                            ],
                            '%' => [
                                'min' => -100,
                                'max' => 100,
                            ],
                        ],
                        'selectors' => [
                            '{{WRAPPER}} .rs-divider.dot-enable::before' => 'left: {{SIZE}}{{UNIT}};',
                        ],
						'condition' => [
							'show_dots' => 'yes'
						]
                    ]
                );
				$this->add_responsive_control(
					'left_dot_translatex',
					[
						'label'      => esc_html__( 'Translate X', 'univet-addons' ),
						'type'       => Controls_Manager::SLIDER,
						'size_units' => [ 'px', '%', 'custom' ],
						'range'      => [
							'px' => [
								'min' => - 150,
								'max' => 150,
							],
							'%'  => [
								'min' => - 100,
								'max' => 100,
							],
						],
						'selectors'  => [
							'{{WRAPPER}} .rs-divider.dot-enable::before' => 'transform: translateX({{SIZE}}{{UNIT}});',
						],
						'condition'  => [
							'show_dots' => 'yes'
						]
					]
				);
				$this->add_responsive_control(
					'left_dot_translatey',
					[
						'label'      => esc_html__( 'Translate Y', 'univet-addons' ),
						'type'       => Controls_Manager::SLIDER,
						'size_units' => [ 'px', '%', 'custom' ],
						'range'      => [
							'px' => [
								'min' => - 150,
								'max' => 150,
							],
							'%'  => [
								'min' => - 100,
								'max' => 100,
							],
						],
						'selectors'  => [
							'{{WRAPPER}} .rs-divider.dot-enable::before' => 'transform: translateY({{SIZE}}{{UNIT}});',
						],
						'condition'  => [
							'show_dots' => 'yes'
						]
					]
				);
            $this->end_popover();

            // Right Dot Style End
            $this->add_control(
                'right_dot_position_popover_toggle',
                [
                    'type' => Controls_Manager::POPOVER_TOGGLE,
                    'label' => esc_html__( 'Right Dot', 'univet-addons' ),
                    'label_off' => esc_html__( 'Default', 'univet-addons' ),
                    'return_value' => 'yes',
					'separator' => 'before',
					'condition' => [
						'show_dots' => 'yes'
					]
                ]
            );
            
            $this->start_popover();
				$this->add_control(
					'show_right_dot',
					[
						'label' => esc_html__( 'Show/Hide', 'univet-addons' ),
						'type' => Controls_Manager::CHOOSE,
						'options' => [
							'block' => [
								'title' => esc_html__( 'Show', 'univet-addons' ),
								'icon' => 'eicon-check',
							],
							'none' => [
								'title' => esc_html__( 'Hide', 'univet-addons' ),
								'icon' => 'eicon-editor-close',
							],
						],
						'default' => '',
						'toggle' => true,
						'selectors' => [
                            '{{WRAPPER}} .rs-divider.dot-enable::after' => 'display: {{VALUE}} !important;',
                        ],
						'condition' => [
							'show_dots' => 'yes'
						]
					]
				);
                $this->add_responsive_control(
                    'right_dot_p_top',
                    [
                        'label' => esc_html__( 'Top', 'univet-addons' ),
                        'type' => Controls_Manager::SLIDER,
                        'size_units' => [ 'px', '%', 'custom' ],
                        'range' => [
                            'px' => [
                                'min' => -1000,
                                'max' => 1000,
                            ],
                            '%' => [
                                'min' => -100,
                                'max' => 100,
                            ],
                        ],
                        'selectors' => [
                            '{{WRAPPER}} .rs-divider.dot-enable::after' => 'top: {{SIZE}}{{UNIT}};',
                        ],
						'condition' => [
							'show_dots' => 'yes'
						]
                    ]
                );
                $this->add_responsive_control(
                    'right_dot_p_right',
                    [
                        'label' => esc_html__( 'Right', 'univet-addons' ),
                        'type' => Controls_Manager::SLIDER,
                        'size_units' => [ 'px', '%', 'custom' ],
                        'range' => [
                            'px' => [
                                'min' => -1000,
                                'max' => 1000,
                            ],
                            '%' => [
                                'min' => -100,
                                'max' => 100,
                            ],
                        ],
                        'selectors' => [
                            '{{WRAPPER}} .rs-divider.dot-enable::after' => 'right: {{SIZE}}{{UNIT}};',
                        ],
						'condition' => [
							'show_dots' => 'yes'
						]
                    ]
                );
                $this->add_responsive_control(
                    'right_dot_p_bottom',
                    [
                        'label' => esc_html__( 'Bottom', 'univet-addons' ),
                        'type' => Controls_Manager::SLIDER,
                        'size_units' => [ 'px', '%', 'custom' ],
                        'range' => [
                            'px' => [
                                'min' => -1000,
                                'max' => 1000,
                            ],
                            '%' => [
                                'min' => -100,
                                'max' => 100,
                            ],
                        ],
                        'selectors' => [
                            '{{WRAPPER}} .rs-divider.dot-enable::after' => 'bottom: {{SIZE}}{{UNIT}};',
                        ],
						'condition' => [
							'show_dots' => 'yes'
						]
                    ]
                );
                $this->add_responsive_control(
                    'right_dot_p_left',
                    [
                        'label' => esc_html__( 'Left', 'univet-addons' ),
                        'type' => Controls_Manager::SLIDER,
                        'size_units' => [ 'px', '%', 'custom' ],
                        'range' => [
                            'px' => [
                                'min' => -1000,
                                'max' => 1000,
                            ],
                            '%' => [
                                'min' => -100,
                                'max' => 100,
                            ],
                        ],
                        'selectors' => [
                            '{{WRAPPER}} .rs-divider.dot-enable::after' => 'left: {{SIZE}}{{UNIT}};',
                        ],
						'condition' => [
							'show_dots' => 'yes'
						]
                    ]
                );
				$this->add_responsive_control(
					'right_dot_translatex',
					[
						'label'      => esc_html__( 'Translate X', 'univet-addons' ),
						'type'       => Controls_Manager::SLIDER,
						'size_units' => [ 'px', '%', 'custom' ],
						'range'      => [
							'px' => [
								'min' => - 150,
								'max' => 150,
							],
							'%'  => [
								'min' => - 100,
								'max' => 100,
							],
						],
						'selectors'  => [
							'{{WRAPPER}} .rs-divider.dot-enable::after' => 'transform: translateX({{SIZE}}{{UNIT}});',
						],
						'condition'  => [
							'show_dots' => 'yes'
						]
					]
				);
				$this->add_responsive_control(
					'right_dot_translatey',
					[
						'label'      => esc_html__( 'Translate Y', 'univet-addons' ),
						'type'       => Controls_Manager::SLIDER,
						'size_units' => [ 'px', '%', 'custom' ],
						'range'      => [
							'px' => [
								'min' => - 150,
								'max' => 150,
							],
							'%'  => [
								'min' => - 100,
								'max' => 100,
							],
						],
						'selectors'  => [
							'{{WRAPPER}} .rs-divider.dot-enable::after' => 'transform: translateY({{SIZE}}{{UNIT}});',
						],
						'condition'  => [
							'show_dots' => 'yes'
						]
					]
				);
            $this->end_popover();
		$this->end_controls_section();
		// Global Control End

		// Global Style Start
		$this->start_controls_section(
			'g_style_section',
			[
				'label' => esc_html__( 'Global Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE
			]
		);
		$this->add_responsive_control(
			'g_width',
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
					'{{WRAPPER}}.elementor-widget-rs-divider' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'g_height',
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
				'default'    => [
					'unit' => 'px',
					'size' => 50,
				],
				'selectors'  => [
					'{{WRAPPER}}.elementor-widget-rs-divider' => 'height: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .rs-divider' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
		$this->add_responsive_control(
			'g_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-divider' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
		$this->add_responsive_control(
			'g_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-divider' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'g_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-divider',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'g_border',
				'selector' => '{{WRAPPER}} .rs-divider',
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'g_box_shadow',
				'selector' => '{{WRAPPER}} .rs-divider',
			]
		);
		// Position Maker
		$this->add_control(
			'divider_position_maker_options',
			[
				'label'     => esc_html__( 'Position Maker', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'classes'   => 'rs-control-type-heading',
				'separator' => 'before',
			]
		);
		$this->add_control(
			'divider_position_popover_toggle',
			[
				'type'         => Controls_Manager::POPOVER_TOGGLE,
				'label'        => esc_html__( 'Position', 'univet-addons' ),
				'label_off'    => esc_html__( 'Default', 'univet-addons' ),
				'return_value' => 'yes',
			]
		);

		$this->start_popover();
		$this->add_responsive_control(
			'btn_position',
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
					'{{WRAPPER}} .rs-divider' => 'position: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'divider_p_top',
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
					'btn_position' => [ 'relative', 'absolute' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-divider' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'divider_p_right',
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
					'btn_position' => [ 'relative', 'absolute' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-divider' => 'right: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'divider_p_bottom',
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
					'btn_position' => [ 'relative', 'absolute' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-divider' => 'bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'divider_p_left',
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
					'divider' => [ 'relative', 'absolute' ]
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-divider' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->end_popover();
		$this->end_controls_section();
		// Global Style End

		// Text Style Start
		$this->start_controls_section(
			'g_text_style_section',
			[
				'label' => esc_html__( 'Text Style', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE
			]
		);
		$this->add_responsive_control(
			'flex_v_align',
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
					'{{WRAPPER}} .rs-divider' => 'align-items: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'flex_h_align',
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
					'{{WRAPPER}} .rs-divider' => 'justify-content: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'title_writing_mode',
			[
				'label'     => esc_html__( 'Writing Mode', 'univet-addons' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => [
					''            => esc_html__( 'Default', 'univet-addons' ),
					'unset'       => esc_html__( 'Normal', 'univet-addons' ),
					'vertical-rl' => esc_html__( 'Vertical', 'univet-addons' ),
				],
				'selectors' => [
					'{{WRAPPER}} .rs-divider span' => 'writing-mode: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'divider-text_typography',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .rs-divider span',
			]
		);

		$this->add_control(
			'divider_text_color',
			[
				'label'     => esc_html__( 'Text Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-divider span' => 'color: {{VALUE}};',
					'{{WRAPPER}} .rs-divider a'    => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'divider_text_color_hover',
			[
				'label'     => esc_html__( 'Text Link Color (Hover)', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-divider a:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'divider_text_p_top',
			[
				'label'      => esc_html__( 'Top', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 300,
						'max' => 300,
					],
					'%'  => [
						'min' => - 100,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-divider span' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'divider_text_p_left',
			[
				'label'      => esc_html__( 'Left', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 300,
						'max' => 300,
					],
					'%'  => [
						'min' => - 100,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-divider span' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'divider_text_p_bottom',
			[
				'label'      => esc_html__( 'Bottom', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'range'      => [
					'px' => [
						'min' => - 300,
						'max' => 300,
					],
					'%'  => [
						'min' => - 100,
						'max' => 100,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .rs-divider span' => 'bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'divider_text_padding',
			[
				'label'      => esc_html__( 'Padding', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-divider span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'divider_text_margin',
			[
				'label'      => esc_html__( 'Margin', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-divider span' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'divider_text_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'univet-addons' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-divider span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'divider_background',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rs-divider span',
			]
		);
		$this->end_controls_section();
		// Text Style End
	}

	protected function render(): void {
		$settings       = $this->get_settings_for_display();
		$txt            = ! empty( $settings[ 'divider_text' ] ) ? $settings[ 'divider_text' ] : ' ';
		$dotCls         = ( 'yes' === $settings[ 'show_dots' ] ) ? 'dot-enable' : '';
		$scrollProgress = $settings[ 'scroll_progress' ] === 'yes';
		?>
        <div class="rs-divider <?php echo esc_attr( $dotCls ); ?>">
            <span><?php echo wp_kses_post( $txt ); ?></span>
			<?php if ( $scrollProgress ) { ?>
                <div class="rs-divider-scroll-progress" data-dir="<?php echo esc_attr( $settings[ 'scroll_progress_dir' ] ); ?>"></div>
			<?php } ?>
        </div>
		<?php
	}
}
