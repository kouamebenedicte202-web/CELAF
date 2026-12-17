<?php

namespace RSAddons\Abstracts;

use Elementor\Plugin;
use Elementor\Widget_Base as Elementor_Widget_Base;

defined( 'ABSPATH' ) || die();

abstract class Widget_Base extends Elementor_Widget_Base {

	public function get_name(): string {
		$called = $this->get_class_name();
		$name   = substr( strrchr( $called, '\\' ), 1 );
		$slug   = strtolower(
			preg_replace(
				'/([a-z])([A-Z])/',
				'$1-$2',
				str_replace( '_', '-', $name )
			)
		);

		return 'rs-' . $slug;
	}

	public function get_title(): string {
		return esc_html__( 'univet-addons', 'univet-addons' );
	}

	public function get_icon(): string {
		return 'rs-badge';
	}

	public function get_keywords(): array {
		$default_keywords = [ 'rstheme', 'addons', 'univet' ];
		$child_keywords   = $this->widget_keywords();

		return array_unique( array_merge( $default_keywords, $child_keywords ) );
	}

	public function get_categories(): array {
		return [ 'univet-addons' ];
	}

	protected function is_dynamic_content(): bool {
		return false;
	}

	public function has_widget_inner_wrapper(): bool {
		return ! Plugin::$instance->experiments->is_feature_active( 'e_optimized_markup' );
	}

	public function get_style_depends(): array {
		$default_style = [ 'rs-frontend' ];
		$child_style   = $this->widget_styles();

		return array_unique( array_merge( $default_style, $child_style ) );
	}

	public function get_script_depends(): array {
		$default_script = [ 'rs-frontend' ];
		$child_script   = $this->widget_scripts();

		return array_unique( array_merge( $default_script, $child_script ) );
	}

	public function widget_keywords(): array {
		return [];
	}

	public function widget_styles(): array {
		return [];
	}

	public function widget_scripts(): array {
		return [];
	}
}