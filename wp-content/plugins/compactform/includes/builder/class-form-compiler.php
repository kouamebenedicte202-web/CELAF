<?php

namespace CompactForm\Builder;

defined( 'ABSPATH' ) || die();

class Form_Compiler {

	public static function compile( array $schema ): string {
		if ( empty( $schema['fields'] ) || ! is_array( $schema['fields'] ) ) {
			return '';
		}

		$out = [];

		foreach ( $schema['fields'] as $data ) {
			if ( ! is_array( $data ) || ! empty( $data['parentId'] ) ) {
				continue; 
			}

			$data['__siblings'] = $schema['fields'];
			$out[]              = self::compile_field( $data );
		}

		return implode( "\n", array_filter( $out ) );
	}

	public static function compile_field( array $data ): string {
		$field = Fields_Manager::instance()->get( (string) ( $data['type'] ?? '' ) );
		if ( ! $field ) {
			return '';
		}

		$inner = $field->compile( $data );

		return $field->has_wrapper() ? self::field_wrap( $data, $inner, $field->wrapper_attrs( $data ) ) : $inner;
	}

	/** The `.fcf7b-field-wrap` div every field gets, wherever it sits. */
	private static function field_wrap( array $data, string $inner, array $attrs = [] ): string {
		$cond = '';
		if ( ! empty( $data['conditions'] ) && is_array( $data['conditions'] ) && ! empty( $data['conditions']['enabled'] ) ) {
			$cond = ' data-fcf7-cond="' . esc_attr( wp_json_encode( $data['conditions'] ) ) . '"';
		}

		foreach ( $attrs as $name => $value ) {
			$name = (string) $name;
			if ( 0 === strpos( $name, 'data-' ) && preg_match( '/^[a-z0-9-]+$/', $name ) ) {
				$cond .= ' ' . $name . '="' . esc_attr( (string) $value ) . '"';
			}
		}

		return '<div class="fcf7b-field-wrap ' . self::field_class( $data ) . "\"{$cond}>\n{$inner}\n</div>";
	}

	private static function field_id( array $data ): string {
		return preg_replace( '/[^A-Za-z0-9_-]/', '', (string) ( $data['id'] ?? '' ) );
	}

	private static function field_class( array $data ): string {
		$id = self::field_id( $data );
		return 'fcf7b-field-' . ( $id ? $id : 'field' );
	}

}
