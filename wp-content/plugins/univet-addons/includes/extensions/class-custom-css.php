<?php

namespace RSAddons\Extensions;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || die();

class Custom_CSS {

	public function __construct() {
		add_action( 'elementor/element/container/section_effects/after_section_end', [ $this, 'register_controls' ], 2 );
		add_action( 'elementor/element/section/section_effects/after_section_end', [ $this, 'register_controls' ], 2 );
		add_action( 'elementor/element/column/section_effects/after_section_end', [ $this, 'register_controls' ], 2 );
		add_action( 'elementor/element/common/section_effects/after_section_end', [ $this, 'register_controls' ], 2 );

		add_action( 'elementor/editor/after_enqueue_scripts', [ $this, 'editor_scripts' ] );
		add_action( 'elementor/element/parse_css', [ $this, 'parse_custom_css' ], 10, 2 );
	}

	public function register_controls( $element ): void {

		$element->start_controls_section(
			'rs_section_custom_css',
			[
				'label' => __( 'RS Custom CSS', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);

		$element->add_control(
			'rs_exten_custom_css',
			[
				'label'       => __( 'Custom CSS', 'univet-addons' ),
				'type'        => Controls_Manager::CODE,
				'render_type' => 'ui',
				'language'    => 'css',
				'rows'        => 20,
				'description' => sprintf(
				/* translators: 1: Link opening tag, 2: Link opening tag, 3: Link closing tag. */
					esc_html__( 'Use %1$scustom CSS%3$s to style your content or add %2$sthe "selector" prefix%3$s to target specific elements.', 'univet-addons' ),
					'<a href="https://go.elementor.com/learn-more-panel-custom-css/" target="_blank">',
					'<a href="https://go.elementor.com/learn-more-panel-custom-css-selectors/" target="_blank">',
					'</a>'
				),
			]
		);

		$element->end_controls_section();
	}

	public function editor_scripts(): void {
		wp_enqueue_script(
			'rs-custom-css',
			RSADDONS_ASSETS . 'admin/js/custom-css.min.js',
			[],
			RSADDONS_VERSION,
			true
		);
	}

	public function parse_custom_css( $post_css, $element ): void {
		$element_settings = $element->get_settings();

		if ( empty( $element_settings[ 'rs_exten_custom_css' ] ) ) {
			return;
		}

		$css = trim( $element_settings[ 'rs_exten_custom_css' ] );

		if ( empty( $css ) ) {
			return;
		}

		$css = str_replace( 'selector', $post_css->get_element_unique_selector( $element ), $css );

		$valid_css = self::validate_css( $css );

		if ( ! $valid_css ) {
			return;
		}

		$final_css = sprintf(
			'/* Start RSAddons Custom CSS for %s. Unique ID: %s*/',
			$element->get_title(),
			$element->get_id(),
		);
		$final_css .= $valid_css;
		$final_css .= '/* End RSAddons Custom CSS */';

		$post_css->get_stylesheet()->add_raw_css( $final_css );
	}

	private static function validate_css( $css ) {
		$css = trim( $css );

		if ( preg_match( '/<\?(php)?|<script|<\/script>/i', $css ) ) {
			return false;
		}

		$is_valid = preg_match( '/^[\s\S]*?[a-zA-Z0-9_\-\#\.\:\[\]\(\)\s>~="\'%]+{[^{}]+}[\s\S]*?$/m', $css );

		if ( $is_valid ) {
			return wp_strip_all_tags( $css );
		}

		return false;
	}
}
