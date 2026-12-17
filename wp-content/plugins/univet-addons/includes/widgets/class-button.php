<?php

namespace RSAddons\Widgets;

use Elementor\Controls_Manager;
use RSAddons\Abstracts\Widget_Base;
use RSAddons\Traits\Button_Helper;

defined( 'ABSPATH' ) || die();

class Button extends Widget_Base {

	use Button_Helper;

	public function get_title(): string {
		return esc_html__( 'RS Button', 'univet-addons' );
	}

	public function widget_keywords(): array {
		return [ 'button', 'btn' ];
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_general_content',
			[
				'label' => esc_html__( 'Content', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->register_button_content_controls();

		$this->end_controls_section();

		$this->start_controls_section(
			'section_button_style',
			[
				'label' => esc_html__( 'Button', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->register_button_style_controls();

		$this->end_controls_section();
	}

	protected function render(): void {
		$this->render_button();
	}
}

