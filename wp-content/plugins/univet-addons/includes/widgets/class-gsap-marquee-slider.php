<?php

namespace RSAddons\Widgets;

use Elementor\Group_Control_Css_Filter;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Control_Media;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Text_Stroke;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use RSAddons\Abstracts\Widget_Base;



defined( 'ABSPATH' ) || die();

class GSAP_Marquee_Slider extends Widget_Base {

    public function get_title(): string {
        return esc_html__( 'GSAP Marquee Slider', 'univet-addons');
    }

    public function widget_styles(): array {
		return [ 'rs-gsap-marquee-slider' ];
	}

    public function widget_keywords(): array {
        return [ 'gsap', 'slider', 'marquee' ];
    }

    protected function register_controls(): void {
        $this->start_controls_section(
            '_section_marquee',
            [
                'label' => esc_html__( 'RS Marquee Text', 'univet-addons' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
			'marquee_type',
			[
				'label' => esc_html__( 'Marquee Type', 'univet-addons' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'text',
				'options' => [
					'text' => esc_html__( 'Text', 'univet-addons' ),
					'image' => esc_html__( 'Image', 'univet-addons' ),
				]
			]
		);

        $this->add_control(
			'slide_direction',
			[
				'label' => esc_html__( 'Direction', 'univet-addons' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'right',
				'options' => [
					'right' => esc_html__( 'Right', 'univet-addons' ),
					'left' => esc_html__( 'Left', 'univet-addons' ),
				]
			]
		);
        $this->add_control(
			'slide_duration',
			[
				'label' => esc_html__( 'Animation Duration', 'univet-addons' ),
				'type' => Controls_Manager::NUMBER,
				'step' => 5,
                'default' => 50
			]
		);
        $this->add_control(
			'slide_move_to',
			[
				'label' => esc_html__( 'Slide Move To', 'univet-addons' ),
				'type' => Controls_Manager::NUMBER,
				'step' => 5,
                'default' => 1000,
                'description' => esc_html( 'This control will help you to handle animation loop time based on text length (px).', 'univet-addons' ),
			]
		);

        $this->add_control(
            'marquee_text',
            [
                'label'       => esc_html__( 'Marquee Text', 'univet-addons' ),
                'type'        => Controls_Manager::TEXTAREA,
                'label_block' => true,
                'placeholder' => esc_html__( 'Marquee Text', 'univet-addons' ),
                'default' => esc_html__( 'Strategic guidance for business success. Elevate your operations with our expert consultation.', 'univet-addons' ),
                'condition' => [
                    'marquee_type!' => 'image'
                ],
                'separator' => 'before'
            ]
        );
        $this->add_control(
			'rotate_anim',
			[
				'label' => esc_html__( 'Icon/Image Rotation', 'univet-addons' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'univet-addons' ),
				'label_off' => esc_html__( 'Hide', 'univet-addons' ),
				'return_value' => 'yes',
				'default' => 'no',
                'separator' => 'before'
			]
		);
        $this->add_responsive_control(
			'icon_reverse',
			[
				'label' => esc_html__( 'Icon Direction', 'univet-addons' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'row' => [
						'title' => esc_html__( 'Right', 'univet-addons' ),
						'icon' => 'eicon-nowrap',
					],
					'row-reverse' => [
						'title' => esc_html__( 'Left', 'univet-addons' ),
						'icon' => 'eicon-wrap',
					]
				],
				'toggle' => true,
				'selectors' => [
					'{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item .marquee-item' => 'flex-direction: {{VALUE}};',
				],
				'condition' => [
                    'marquee_type' => 'image'
                ],
                'separator' => 'before'
			]
		);

            $repeater = new Repeater();
            $repeater->add_control(
                'logo_image',
                [
                    'label' => esc_html__( 'Choose Image', 'univet-addons' ),
                    'type' => Controls_Manager::MEDIA,
                    'default' => [
                        'url' => Utils::get_placeholder_image_src(),
                    ],
                ]
            );
            $repeater->add_responsive_control(
                'current_media_width',
                [
                    'label' => esc_html__( 'Media Width', 'univet-addons' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'custom' ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 1000,
                        ],
                        '%' => [
                            'min' => 0,
                            'max' => 100,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-marquee-slider-gsap .marquee-wrapper {{CURRENT_ITEM}} .image-wrapper img' => 'width: {{SIZE}}{{UNIT}} !important; height: auto !important;',
                    ],
                ]
            );
            $repeater->add_responsive_control(
                'current_media_height',
                [
                    'label' => esc_html__( 'Media Height', 'univet-addons' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'custom' ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 1000,
                        ],
                        '%' => [
                            'min' => 0,
                            'max' => 100,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} {{CURRENT_ITEM}} img' => 'height: {{SIZE}}{{UNIT}} !important;',
                    ],
                ]
            );
    
            $repeater->add_control(
                'logo_marquee_text',
                [
                    'label' => esc_html__( 'Text', 'univet-addons' ),
                    'type'        => Controls_Manager::TEXTAREA,
                    'default' => esc_html__( 'Default text', 'univet-addons' ),
                    'placeholder' => esc_html__( 'Type text here', 'univet-addons' ),
                ]
            );
            $repeater->add_control(
                'text_stroke',
                [
                    'label' => esc_html__( 'Stroke Style', 'univet-addons' ),
                    'type' => Controls_Manager::SWITCHER,
                    'label_on' => esc_html__( 'Show', 'univet-addons' ),
                    'label_off' => esc_html__( 'Hide', 'univet-addons' ),
                    'return_value' => 'yes',
                    'default' => 'no',
                ]
            );
            $this->add_control(
                'image_list',
                [
                    'label' => esc_html__( 'Images List', 'univet-addons' ),
                    'type' => Controls_Manager::REPEATER,
                    'condition' => [
                        'marquee_type' => 'image'
                    ],
                    'default' => [
                        [
                            'logo_image' => ['url' => Utils::get_placeholder_image_src()],
                            'logo_marquee_text' => esc_html__( 'Default text', 'univet-addons' ),
                        ],
                        [
                            'logo_image' => ['url' => Utils::get_placeholder_image_src()],
                            'logo_marquee_text' => esc_html__( 'Default text', 'univet-addons' ),
                        ],
                        [
                            'logo_image' => ['url' => Utils::get_placeholder_image_src()],
                            'logo_marquee_text' => esc_html__( 'Default text', 'univet-addons' ),
                        ],
                        [
                            'logo_image' => ['url' => Utils::get_placeholder_image_src()],
                            'logo_marquee_text' => esc_html__( 'Default text', 'univet-addons' ),
                        ],
                    ],
                    'fields' => $repeater->get_controls(),
                    'title_field' => '{{{ logo_marquee_text }}}',
                ]
            );

        $this->end_controls_section();
        

        // General Style Section Start
        $this->start_controls_section(
            '_section_general_style',
            [
                'label' => esc_html__( 'General Style', 'univet-addons' ),
                'tab' => Controls_Manager::TAB_STYLE
            ]
        );
            $this->add_group_control(
                Group_Control_Typography::get_type(),
                [
                    'name' => 'text_typography',
                    'label' => esc_html__( 'Typography', 'univet-addons' ),
                    'selector' => '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.text, {{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.image .marquee-item > p',
                ]
            );
            $this->add_control(
                'color',
                [
                    'label' => esc_html__( 'Color', 'prelements' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.text, {{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.image .marquee-item > p' => 'color: {{VALUE}};',
                    ],                
                ]
            );
            $this->add_group_control(
                Group_Control_Text_Stroke::get_type(),
                [
                    'name' => 'slide_text_stroke',
                    'selector' => '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item',
                    'condition' => [
                        'marquee_type!' => 'image'
                    ]
                ]
            );
            $this->add_responsive_control(
                'text_padding',
                [
                    'label' => esc_html__( 'Padding', 'prelements' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', 'em', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_responsive_control(
                'text_margin',
                [
                    'label' => esc_html__( 'Margin', 'univet-addons' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', 'em', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_responsive_control(
                'text_background_clip',
                [
                    'label' => esc_html__( 'Bg Clip Text', 'univet-addons' ),
                    'type' => Controls_Manager::SELECT,
                    'default' => '',
                    'options' => [
                        '' => esc_html__( 'Default', 'univet-addons' ),
                        'unset' => esc_html__( 'Normal', 'univet-addons' ),
                        'text' => esc_html__( 'Text', 'univet-addons' ),
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.image .marquee-item > p' => 'background-clip: {{VALUE}}; -webkit-background-clip: {{VALUE}}; text-fill-color: transparent; -webkit-text-fill-color: transparent;',
                    ],
                ]
            );
            $this->add_group_control(
                Group_Control_Background::get_type(),
                [
                    'name' => 'background_clip_text_bg',
                    'types' => [ 'classic', 'gradient' ],
                    'selector' => '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.image .marquee-item > p',
                    'condition' => [
                        'text_background_clip' => 'text'
                    ]
                ]
            );
            $this->add_control(
                'stroke_text_options',
                [
                    'label' => esc_html__( 'Text Options', 'univet-addons' ),
                    'type' => Controls_Manager::HEADING,
                    'classes' => 'rs-control-type-heading',
                    'separator' => 'before',
                    'condition' => [
                        'marquee_type' => 'image'
                    ]
                ]
            );
            $this->add_control(
                'text_background_color',
                [
                    'label' => esc_html__( 'Text Background', 'prelements' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.image p.stroke-style' => 'background: {{VALUE}};',
                    ],
                ]
            );
            $this->add_responsive_control(
                'text_background_padding',
                [
                    'label' => esc_html__( 'Padding', 'prelements' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', 'em', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.image p' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_group_control(
                Group_Control_Border::get_type(),
                [
                    'name' => 'text_background_border',
                    'selector' => '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.image p',
                ]
            );
            $this->add_responsive_control(
                'text_background_radius',
                [
                    'label' => esc_html__( 'Border Radius', 'prelements' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', 'em', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.image p' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_control(
                'stroke_color',
                [
                    'label' => esc_html__( 'Color', 'prelements' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.image p.stroke-style' => 'color: {{VALUE}};',
                        '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.image p span' => 'color: {{VALUE}};',
                    ]
                ]
            );
            $this->add_group_control(
                Group_Control_Text_Stroke::get_type(),
                [
                    'name' => 'slide_text_mark_stroke',
                    'selector' => '
                        {{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.image p.stroke-style,
                        {{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.image p span
                    '
                ]
            );


        $this->end_controls_section();
        // General Style Section End

        // Image Style Section Start
        $this->start_controls_section(
            '_section_image_style',
            [
                'label' => esc_html__( 'Image Style', 'univet-addons' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'marquee_type' => 'image'
                ]
            ]
        );

            $this->add_control(
                'logo_background',
                [
                    'label' => esc_html__( 'Background Color', 'prelements' ),
                    'type' => Controls_Manager::COLOR,
                    'selectors' => [
                        '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item .image-wrapper' => 'background: {{VALUE}};',
                    ],                
                ]
            );
            $this->add_responsive_control(
                'logo_width',
                [
                    'label' => esc_html__( 'Width', 'univet-addons' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'custom' ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 1000,
                        ],
                        '%' => [
                            'min' => 0,
                            'max' => 100,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.image img' => 'width: {{SIZE}}{{UNIT}}; height: auto;',
                    ],
                ]
            );
            $this->add_responsive_control(
                'logo_height',
                [
                    'label' => esc_html__( 'Height', 'univet-addons' ),
                    'type' => Controls_Manager::SLIDER,
                    'size_units' => [ 'px', '%', 'custom' ],
                    'range' => [
                        'px' => [
                            'min' => 0,
                            'max' => 1000,
                        ],
                        '%' => [
                            'min' => 0,
                            'max' => 100,
                        ],
                    ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.image img' => 'height: {{SIZE}}{{UNIT}}; width: auto;',
                    ],
                ]
            );
            $this->add_responsive_control(
                'logo_margin',
                [
                    'label' => esc_html__( 'Margin', 'prelements' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', 'em', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item .image-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_responsive_control(
                'logo_padding',
                [
                    'label' => esc_html__( 'Padding', 'prelements' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', 'em', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item .image-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_group_control(
                Group_Control_Border::get_type(),
                [
                    'name' => 'logo_border',
                    'selector' => '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .image-wrapper',
                ]
            );
            $this->add_responsive_control(
                'logo_border_radius',
                [
                    'label' => esc_html__( 'Border Radius', 'prelements' ),
                    'type' => Controls_Manager::DIMENSIONS,
                    'size_units' => [ 'px', 'em', '%' ],
                    'selectors' => [
                        '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item .image-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ],
                ]
            );
            $this->add_group_control(
                Group_Control_Css_Filter::get_type(),
                [
                    'name' => 'logo_css_filters',
                    'selector' => '{{WRAPPER}} .rs-marquee-slider-gsap .gsap-marquee .marquee-wrapper .slider-item.image img',
                ]
            );
        $this->end_controls_section();
        // Image Style Section End
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $unique = wp_rand(2012,35120);
        $marquee_text  = $settings['marquee_text'];
        $rotateAnim = ('yes' === $settings['rotate_anim']) ? 'rotate-anim' : '';
    ?>
    <div class="rs-marquee-slider-gsap <?php echo esc_attr($rotateAnim); ?>">
        <div class="gsap-marquee <?php echo esc_attr($settings['slide_direction']); ?> speed-<?php echo esc_attr($settings['slide_duration']); ?> move-to-<?php echo esc_attr($settings['slide_move_to']); ?>">
            <div class="marquee-wrapper">
                <div class="slider-item <?php echo $settings['marquee_type'] ?>">
                    
                    <?php if ('image' == $settings['marquee_type']) {
                        foreach ($settings['image_list'] as $index => $item) :                            
                            $this->add_render_attribute( 'logo_image', 'alt', Control_Media::get_image_alt( $item['logo_image'] ) );
                            $text = $item['logo_marquee_text'];
                            $textStroke = ('yes' === $item['text_stroke']) ? 'stroke-style' : '';
                            $image = $item['logo_image']['url'];

                            if ( ! $image ) {
                                $image = Utils::get_placeholder_image_src();
                            } ?>
                            
                            <div class="marquee-item elementor-repeater-item-<?php echo esc_attr($item['_id']); ?>">
                                <?php if (!empty($text)) { ?>
                                    <p class="<?php echo esc_attr($textStroke);?>"><?php echo wp_kses_post($text); ?></p>
                                <?php } ?>
                                <div class="image-wrapper">
                                    <?php echo wp_get_attachment_image( $item['logo_image']['id'], ' ' ); ?>
                                </div>
                            </div>
                        <?php endforeach;

                        } else {
                            echo wp_kses_post($marquee_text);
                        }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <?php    
    }
}