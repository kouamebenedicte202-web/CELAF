<?php

namespace RSAddons\Extensions;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || die();

class Link_Anything {

	public function __construct() {
		add_action( 'elementor/element/container/section_layout/after_section_end', [ $this, 'register_controls' ], 1 );
		add_action( 'elementor/element/section/section_structure/after_section_end', [ $this, 'register_controls' ], 1 );
		add_action( 'elementor/element/column/section_advanced/after_section_end', [ $this, 'register_controls' ], 1 );
		add_action( 'elementor/element/common/_section_style/after_section_end', [ $this, 'register_controls' ], 1 );

		add_action( 'elementor/frontend/before_render', [ $this, 'before_render' ], 1 );
		add_action( 'elementor/frontend/after_enqueue_scripts', [ $this, 'enqueue_scripts' ] );
	}

	public function register_controls( $element ): void {
		$tabs = Controls_Manager::TAB_CONTENT;

		if ( 'section' === $element->get_name() || 'column' === $element->get_name() || 'container' === $element->get_name() ) {
			$tabs = Controls_Manager::TAB_LAYOUT;
		}

		$element->start_controls_section(
			'rs_section_link_anything',
			[
				'label' => __( 'RS Link Anything', 'univet-addons' ),
				'tab'   => $tabs,
			]
		);

		$element->add_control(
			'rs_exten_container_link',
			[
				'label'       => __( 'Link', 'univet-addons' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://rstheme.com',
				'dynamic'     => [
					'active' => true,
				],
			]
		);

		$element->end_controls_section();
	}

	public function before_render( $element ): void {
		$element_link          = $element->get_settings_for_display( 'rs_exten_container_link' );
		$element_link[ 'url' ] = esc_url( $element_link[ 'url' ] ?? '' );
		unset( $element_link[ 'custom_attributes' ] );

		if ( $element_link && ! empty( $element_link[ 'url' ] ) ) {
			$element->add_render_attribute(
				'_wrapper',
				[
					'data-rs-link-anything' => json_encode( $element_link ),
				]
			);
		}
	}

	public function enqueue_scripts(): void {
		wp_enqueue_script(
			'rs-link-anything',
			RSADDONS_ASSETS . 'js/link-anything.min.js',
			[ 'jquery' ],
			RSADDONS_VERSION,
			true
		);
	}
}