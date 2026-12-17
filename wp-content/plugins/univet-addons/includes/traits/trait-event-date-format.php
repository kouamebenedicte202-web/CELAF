<?php

namespace RSAddons\Traits;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || die();

trait Event_Date_Format {

	protected function register_event_date_format_controls( array $args = [] ): void {
		$args = wp_parse_args( $args, [
			'prefix'    => '',
			'condition' => [],
			'separator' => '',
		] );

		$prefix = $args[ 'prefix' ];

		$this->add_control(
			$prefix . 'date_format',
			[
				'label'       => esc_html__( 'Date Format', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => true,
				'default'     => 'default',
				'options'     => $this->event_format_options( [
					'F j, Y',
					'M j, Y',
					'j F Y',
					'd M Y',
					'l, F j, Y',
					'm/d/Y',
					'd/m/Y',
					'Y-m-d',
				] ),
				'condition'   => $args[ 'condition' ],
				'separator'   => $args[ 'separator' ],
			]
		);

		$this->add_control(
			$prefix . 'date_format_custom',
			[
				'label'       => esc_html__( 'Custom Date Format', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => 'F j, Y',
				'placeholder' => 'F j, Y',
				'description' => esc_html__( 'Use PHP date format characters, e.g. F j, Y', 'univet-addons' ),
				'condition'   => array_merge( $args[ 'condition' ], [
					$prefix . 'date_format' => 'custom',
				] ),
			]
		);

		$this->add_control(
			$prefix . 'time_format',
			[
				'label'       => esc_html__( 'Time Format', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => true,
				'default'     => 'default',
				'options'     => $this->event_format_options( [
					'g:i a',
					'g:i A',
					'h:i A',
					'H:i',
					'H:i:s',
				], '2026-01-01 09:05:00' ),
				'condition'   => $args[ 'condition' ],
			]
		);

		$this->add_control(
			$prefix . 'time_format_custom',
			[
				'label'       => esc_html__( 'Custom Time Format', 'univet-addons' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => 'g:i a',
				'placeholder' => 'g:i a',
				'description' => esc_html__( 'Use PHP time format characters, e.g. g:i a', 'univet-addons' ),
				'condition'   => array_merge( $args[ 'condition' ], [
					$prefix . 'time_format' => 'custom',
				] ),
			]
		);
	}

	protected function event_format_options( array $formats, string $reference = '' ): array {
		$timestamp = $reference ? strtotime( $reference ) : current_time( 'timestamp' );

		$options = [
			'default' => esc_html__( 'Default (WordPress Settings)', 'univet-addons' ),
		];

		foreach ( $formats as $format ) {
			$options[ $format ] = sprintf( '%s  (%s)', date_i18n( $format, $timestamp ), $format );
		}

		$options[ 'custom' ] = esc_html__( 'Custom', 'univet-addons' );

		return $options;
	}

	protected function get_event_date_format( array $settings, string $prefix = '' ): string {
		$format = $settings[ $prefix . 'date_format' ] ?? 'default';

		if ( 'custom' === $format ) {
			$format = trim( (string) ( $settings[ $prefix . 'date_format_custom' ] ?? '' ) );
		}

		if ( ! $format || 'default' === $format ) {
			$format = get_option( 'date_format' );
		}

		return $format;
	}

	protected function get_event_time_format( array $settings, string $prefix = '' ): string {
		$format = $settings[ $prefix . 'time_format' ] ?? 'default';

		if ( 'custom' === $format ) {
			$format = trim( (string) ( $settings[ $prefix . 'time_format_custom' ] ?? '' ) );
		}

		if ( ! $format || 'default' === $format ) {
			$format = get_option( 'time_format' );
		}

		return $format;
	}

	protected function format_event_date( $timestamp, string $format ): string {
		if ( ! $timestamp || ! is_numeric( $timestamp ) ) {
			return '';
		}

		return (string) wp_date( $format, (int) $timestamp );
	}

	protected function format_event_time( $time, string $format ): string {
		$time = trim( (string) $time );

		if ( '' === $time ) {
			return '';
		}

		$datetime = date_create_immutable( $time, wp_timezone() );

		if ( ! $datetime ) {
			return $time;
		}

		return (string) wp_date( $format, $datetime->getTimestamp() );
	}
}
