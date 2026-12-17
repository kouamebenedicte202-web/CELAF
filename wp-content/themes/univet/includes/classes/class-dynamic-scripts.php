<?php

namespace Univet\Classes;

defined( 'ABSPATH' ) || exit;

class Dynamic_Scripts {

	public function __construct() {
		add_action( 'wp_head', [ $this, 'enqueue_custom_header_scripts' ] );
		add_action( 'wp_footer', [ $this, 'enqueue_custom_footer_scripts' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'dynamic_style' ], 20 );
		add_action( 'wp_enqueue_scripts', [ $this, 'render_google_fonts' ] );
	}

	public function enqueue_custom_header_scripts(): void {
		if ( ! Theme_Helper::has_license() ) {
			return;
		}

		$custom_header_scripts = Theme_Helper::get_option( 'custom_js_code_head' );

		if ( ! empty( $custom_header_scripts ) ) {
			echo '<script>' . wp_kses( $custom_header_scripts, [] ) . '</script>';
		}
	}

	public function enqueue_custom_footer_scripts(): void {
		if ( ! Theme_Helper::has_license() ) {
			return;
		}

		$custom_footer_scripts = Theme_Helper::get_option( 'custom_js_code_footer' );

		if ( ! empty( $custom_footer_scripts ) ) {
			echo '<script>' . wp_kses( $custom_footer_scripts, [] ) . '</script>';
		}
	}

	public function render_google_fonts(): void {
		$fonts_url = $this->get_fonts_url();
		if ( $fonts_url ) {
			wp_enqueue_style( 'univet-google-fonts', $fonts_url, [], null );
		}
	}

	public function get_fonts_url(): string {
		$default_body_font    = 'Inter';
		$default_heading_font = 'Bitter';

		$font_families = [];

		$body_font = Theme_Helper::get_option( 'body_font' );
		$body_font = ! empty( $body_font ) ? $body_font : $default_body_font;
		$body_font = trim( explode( ',', (string) $body_font )[ 0 ], '"\' ' );

		if ( ! empty( $body_font ) && ! in_array( $body_font, $font_families, true ) ) {
			$font_families[] = $body_font;
		}

		$all_heading_font = Theme_Helper::get_option( 'all_heading_font' );
		$all_heading_font = ! empty( $all_heading_font ) ? $all_heading_font : $default_heading_font;
		$all_heading_font = trim( explode( ',', (string) $all_heading_font )[ 0 ], '"\' ' );

		for ( $i = 1; $i <= 6; $i ++ ) {
			$key          = "h{$i}_heading_font";
			$heading_font = Theme_Helper::get_option( $key );

			$font_to_use = ! empty( $heading_font ) ? $heading_font : $all_heading_font;
			$font_to_use = trim( explode( ',', (string) $font_to_use )[ 0 ], '"\' ' );

			if ( ! empty( $font_to_use ) && ! in_array( $font_to_use, $font_families, true ) ) {
				$font_families[] = $font_to_use;
			}
		}

		$query_args = [
			'family'  => implode( '|', array_map(
				fn( $font ) => rawurlencode( $font ) . ':400,500,600,700,800,900',
				$font_families
			) ),
			'display' => 'swap',
		];

		return add_query_arg( $query_args, 'https://fonts.googleapis.com/css' );
	}


	public final function dynamic_style(): void {
		if ( ! Theme_Helper::has_license() ) {
			return;
		}

		$final_css       = '';
		$css_map         = $this->get_css_map();
		$selector_styles = [];

		foreach ( $css_map as $setting_key => $rule ) {
			if ( ! empty( $rule[ 'depends_on' ] ) ) {
				$parent_value = Theme_Helper::get_option( $rule[ 'depends_on' ] );
				if ( empty( $parent_value ) ) {
					continue;
				}
			}

			$value = Theme_Helper::get_option( $setting_key );
			if ( empty( $value ) ) {
				continue;
			}

			$sanitized = $this->sanitize_value( $value, $rule[ 'type' ] ?? 'text' );
			if ( empty( $sanitized ) ) {
				continue;
			}

			$selector = $rule[ 'selector' ];
			$property = $rule[ 'property' ];
			$prefix   = $rule[ 'prefix' ] ?? '';
			$suffix   = $rule[ 'suffix' ] ?? '';
			$unit     = $rule[ 'unit' ] ?? '';

			$full_value = "{$prefix}{$sanitized}{$unit}{$suffix}";

			$selector_styles[ $selector ][ $property ] = $full_value;
		}


		foreach ( $selector_styles as $selector => $properties ) {
			$final_css .= "{$selector}{";
			foreach ( $properties as $property => $value ) {
				$final_css .= "{$property}:{$value};";
			}
			$final_css .= "}";
		}

		$final_css = apply_filters( 'univet_dynamic_style', $final_css );

		if ( $final_css ) {
			wp_add_inline_style( 'univet', $final_css );
		}
	}

	private function get_css_map(): array {
		return [
			// Colors
			'primary_color'           => [
				'selector' => ':root',
				'property' => '--primaryColor',
				'type'     => 'color',
			],
			'primary_fg_color'        => [
				'selector' => ':root',
				'property' => '--primaryFgColor',
				'type'     => 'color',
			],
			'secondary_color'         => [
				'selector' => ':root',
				'property' => '--secondaryColor',
				'type'     => 'color',
			],
			'secondary_fg_color'      => [
				'selector' => ':root',
				'property' => '--secondaryFgColor',
				'type'     => 'color',
			],
			'body_color'              => [
				'selector' => ':root',
				'property' => '--bodyColor',
				'type'     => 'color',
			],
			'heading_color'           => [
				'selector' => ':root',
				'property' => '--titleColor',
				'type'     => 'color',
			],
			'border_color'            => [
				'selector' => ':root',
				'property' => '--borderColor',
				'type'     => 'color',
			],
			'shade_color'             => [
				'selector' => ':root',
				'property' => '--shadeColor',
				'type'     => 'color',
			],

			// Typography
			'body_font'               => [
				'selector' => ':root',
				'property' => '--bodyFont',
				'type'     => 'text',
				'prefix'   => '"',
				'suffix'   => '", sans-serif',
			],
			'body_font_weight'        => [
				'selector' => 'body',
				'property' => 'font-weight',
				'type'     => 'int',
			],
			'body_font_size'          => [
				'selector' => 'body',
				'property' => 'font-size',
				'type'     => 'int',
				'unit'     => 'px',
			],
			'body_font_lh'            => [
				'selector' => 'body',
				'property' => 'line-height',
				'type'     => 'int',
				'unit'     => 'em',
			],
			// All Heading
			'all_heading_font'        => [
				'selector' => ':root',
				'property' => '--titleFont',
				'type'     => 'text',
				'prefix'   => '"',
				'suffix'   => '", sans-serif',
			],
			'all_heading_font_weight' => [
				'selector' => 'h1, h2, h3, h4, h5, h6',
				'property' => 'font-weight',
				'type'     => 'int',
			],
			// H1
			'h1_heading_font'         => [
				'selector' => 'h1',
				'property' => 'font-family',
				'type'     => 'text',
				'prefix'   => '"',
				'suffix'   => '", sans-serif',
			],
			'h1_heading_font_weight'  => [
				'selector' => 'h1',
				'property' => 'font-weight',
				'type'     => 'int',
			],
			'h1_heading_font_size'    => [
				'selector' => 'h1',
				'property' => 'font-size',
				'type'     => 'int',
				'unit'     => 'px',
			],
			'h1_heading_font_lh'      => [
				'selector' => 'h1',
				'property' => 'line-height',
				'type'     => 'int',
				'unit'     => 'em',
			],
			// H2
			'h2_heading_font'         => [
				'selector' => 'h2',
				'property' => 'font-family',
				'type'     => 'text',
				'prefix'   => '"',
				'suffix'   => '", sans-serif',
			],
			'h2_heading_font_weight'  => [
				'selector' => 'h2',
				'property' => 'font-weight',
				'type'     => 'int',
			],
			'h2_heading_font_size'    => [
				'selector' => 'h2',
				'property' => 'font-size',
				'type'     => 'int',
				'unit'     => 'px',
			],
			'h2_heading_font_lh'      => [
				'selector' => 'h2',
				'property' => 'line-height',
				'type'     => 'int',
				'unit'     => 'em',
			],
			// H3
			'h3_heading_font'         => [
				'selector' => 'h3',
				'property' => 'font-family',
				'type'     => 'text',
				'prefix'   => '"',
				'suffix'   => '", sans-serif',
			],
			'h3_heading_font_weight'  => [
				'selector' => 'h3',
				'property' => 'font-weight',
				'type'     => 'int',
			],
			'h3_heading_font_size'    => [
				'selector' => 'h3',
				'property' => 'font-size',
				'type'     => 'int',
				'unit'     => 'px',
			],
			'h3_heading_font_lh'      => [
				'selector' => 'h3',
				'property' => 'line-height',
				'type'     => 'int',
				'unit'     => 'em',
			],
			// H4
			'h4_heading_font'         => [
				'selector' => 'h4',
				'property' => 'font-family',
				'type'     => 'text',
				'prefix'   => '"',
				'suffix'   => '", sans-serif',
			],
			'h4_heading_font_weight'  => [
				'selector' => 'h4',
				'property' => 'font-weight',
				'type'     => 'int',
			],
			'h4_heading_font_size'    => [
				'selector' => 'h4',
				'property' => 'font-size',
				'type'     => 'int',
				'unit'     => 'px',
			],
			'h4_heading_font_lh'      => [
				'selector' => 'h4',
				'property' => 'line-height',
				'type'     => 'int',
				'unit'     => 'em',
			],
			// H5
			'h5_heading_font'         => [
				'selector' => 'h5',
				'property' => 'font-family',
				'type'     => 'text',
				'prefix'   => '"',
				'suffix'   => '", sans-serif',
			],
			'h5_heading_font_weight'  => [
				'selector' => 'h5',
				'property' => 'font-weight',
				'type'     => 'int',
			],
			'h5_heading_font_size'    => [
				'selector' => 'h5',
				'property' => 'font-size',
				'type'     => 'int',
				'unit'     => 'px',
			],
			'h5_heading_font_lh'      => [
				'selector' => 'h5',
				'property' => 'line-height',
				'type'     => 'int',
				'unit'     => 'em',
			],
			// H6
			'h6_heading_font'         => [
				'selector' => 'h6',
				'property' => 'font-family',
				'type'     => 'text',
				'prefix'   => '"',
				'suffix'   => '", sans-serif',
			],
			'h6_heading_font_weight'  => [
				'selector' => 'h6',
				'property' => 'font-weight',
				'type'     => 'int',
			],
			'h6_heading_font_size'    => [
				'selector' => 'h6',
				'property' => 'font-size',
				'type'     => 'int',
				'unit'     => 'px',
			],
			'h6_heading_font_lh'      => [
				'selector' => 'h6',
				'property' => 'line-height',
				'type'     => 'int',
				'unit'     => 'em',
			],

			// Container Width
			'container_width'         => [
				'selector' => ':root',
				'property' => '--rs-container-width',
				'type'     => 'int',
				'unit'     => 'px',
			],

			// Body Style
			'body_bg_color'           => [
				'selector' => 'body',
				'property' => 'background-color',
				'type'     => 'color',
			],
			'body_bg_img'             => [
				'selector' => 'body',
				'property' => 'background-image',
				'type'     => 'url',
				'prefix'   => 'url(',
				'suffix'   => ')',
			],
			'body_bg_img_position'    => [
				'selector'   => 'body',
				'property'   => 'background-position',
				'type'       => 'text',
				'depends_on' => 'body_bg_img',
			],
			'body_bg_img_size'        => [
				'selector'   => 'body',
				'property'   => 'background-size',
				'type'       => 'text',
				'depends_on' => 'body_bg_img',
			],
			'body_bg_img_repeat'      => [
				'selector'   => 'body',
				'property'   => 'background-repeat',
				'type'       => 'text',
				'depends_on' => 'body_bg_img',
			],

			// Preloader Style
			'preloader_circle_color'  => [
				'selector' => 'body .univet-preloader .loader-container:before',
				'property' => 'border-top-color',
				'type'     => 'color',
			],
			'preloader_border_color'  => [
				'selector' => 'body .univet-preloader .loader-container',
				'property' => 'border-color',
				'type'     => 'color',
			],
			'preloader_bg_color'      => [
				'selector' => 'body .univet-preloader',
				'property' => 'background-color',
				'type'     => 'color',
			],

			// Back To Top
			'btt_bg_color'            => [
				'selector' => 'body #rs-scroll-to-top',
				'property' => 'background',
				'type'     => 'color',
			],
			'btt_bg_hover_color'      => [
				'selector' => 'body #rs-scroll-to-top:hover',
				'property' => 'background',
				'type'     => 'color',
			],
			'btt_icon_color'          => [
				'selector' => 'body #rs-scroll-to-top .arrowup',
				'property' => 'color',
				'type'     => 'color',
			],
			'btt_icon_hover_color'    => [
				'selector' => 'body #rs-scroll-to-top:hover .arrowup',
				'property' => 'color',
				'type'     => 'color',
			],
			'btt_circle_b_c'          => [
				'selector' => 'body #rs-scroll-to-top .scrollprogress .progress-circle',
				'property' => 'stroke',
				'type'     => 'color',
			],
			'btt_circle_hover_b_c'    => [
				'selector' => 'body #rs-scroll-to-top:hover .scrollprogress .progress-circle',
				'property' => 'stroke',
				'type'     => 'color',
			],
			'footer_text_color'       => [
				'selector' => '.univet-site-footer .copyright-text',
				'property' => 'color',
				'type'     => 'color',
			],
			'footer_bg_color'         => [
				'selector' => '.univet-site-footer',
				'property' => 'background-color',
				'type'     => 'color',
			],
			'page_title_bg_color'     => [
				'selector' => '.univet-page-title',
				'property' => 'background-color',
				'type'     => 'color',
			],
			'page_title_bg_img'       => [
				'selector' => '.univet-page-title',
				'property' => 'background-image',
				'type'     => 'url',
				'prefix'   => 'url(',
				'suffix'   => ')',
			],
			'pt_bg_img_position'      => [
				'selector'   => '.univet-page-title',
				'property'   => 'background-position',
				'type'       => 'text',
				'depends_on' => 'page_title_bg_img',
			],
			'pt_bg_img_size'          => [
				'selector'   => '.univet-page-title',
				'property'   => 'background-size',
				'type'       => 'text',
				'depends_on' => 'page_title_bg_img',
			],
			'pt_bg_img_repeat'        => [
				'selector'   => '.univet-page-title',
				'property'   => 'background-repeat',
				'type'       => 'text',
				'depends_on' => 'page_title_bg_img',
			],
			'header_btn_color'        => [
				'selector' => '.univet-site-header .univet-button',
				'property' => 'color',
				'type'     => 'color',
			],
			'header_btn_bg'           => [
				'selector' => '.univet-site-header .univet-button',
				'property' => 'background-color',
				'type'     => 'color',
			],
			'header_btn_hover_color'  => [
				'selector' => '.univet-site-header .univet-button:hover',
				'property' => 'color',
				'type'     => 'color',
			],
			'header_btn_hover_bg'     => [
				'selector' => '.univet-site-header .univet-button:hover',
				'property' => 'background-color',
				'type'     => 'color',
			]
		];
	}

	private function sanitize_value( $value, string $type ): string {
		switch ( $type ) {
			case 'int':
				return intval( $value );

			case 'float':
				return floatval( $value );

			case 'color':
				return sanitize_hex_color( $value );

			case 'url':
				return esc_url( $value );

			case 'text':
				return esc_html( $value );

			default:
				return sanitize_text_field( $value );
		}
	}
}


new Dynamic_Scripts();