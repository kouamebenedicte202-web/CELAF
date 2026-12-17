<?php

namespace CompactForm\Builder\Fields;

use CompactForm\Builder\Controls_Manager;
use CompactForm\Builder\Abstracts\Base_Field;
use CompactForm\Builder\Abstracts\Traits\Width_Control;
use CompactForm\Builder\Abstracts\Traits\Flex_Item_Control;
use CompactForm\Builder\Abstracts\Traits\Advanced_Control;
use CompactForm\Builder\Abstracts\Traits\Conditional_Control;

defined( 'ABSPATH' ) || die();

/**
 * A standalone Remix Icon, laid out like any other field — unlike the per-field "Field Icon"
 * control, which decorates an input this one stands on its own.
 */
class Icon_Field extends Base_Field {

	use Width_Control;
	use Flex_Item_Control;
	use Advanced_Control;
	use Conditional_Control;

	public function get_type(): string {
		return 'icon';
	}

	public function get_title(): string {
		return __( 'Icon', 'compactform' );
	}

	public function get_icon(): string {
		return 'ri-shapes-line';
	}

	public function get_category(): string {
		return 'layout';
	}

	public function get_preview(): string {
		return 'icon';
	}

	protected function register_controls(): void {
		$wrap = '{{WRAPPER}} .fcf7-icon';
		$glyph = '{{WRAPPER}} .fcf7-icon i';

		$this->start_section( 'general', [
			'label' => __( 'Icon', 'compactform' ),
			'tab'   => Controls_Manager::TAB_SETTINGS,
		] );
			$this->add_control( 'icon', [
				'type'  => Controls_Manager::ICON,
				'label' => __( 'Icon', 'compactform' ),
			] );
			$this->add_control( 'width', self::width_control_args() );
			$this->register_flex_item_controls();
		$this->end_section();

		$this->start_section( 'style', [
			'label' => __( 'Style', 'compactform' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		] );
			$this->add_control( 'icon_size', [
				'type'       => Controls_Manager::SLIDER,
				'label'      => __( 'Size', 'compactform' ),
				'units'      => [ 'px', 'em', 'rem', 'custom' ],
				'min'        => 0,
				'max'        => 300,
				'responsive' => true,
				'selectors'  => [ $glyph => 'font-size: {{SIZE}}{{UNIT}};' ],
			] );
			$this->add_control( 'align', [
				'type'        => Controls_Manager::CHOOSE,
				'label'       => __( 'Alignment', 'compactform' ),
				'label_block' => false,
				'toggle'      => true,
				'options'     => [
					'left'   => [
						'title' => __( 'Left', 'compactform' ),
						'icon'  => 'ri-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'compactform' ),
						'icon'  => 'ri-align-center',
					],
					'right'  => [
						'title' => __( 'Right', 'compactform' ),
						'icon'  => 'ri-align-right',
					],
				],
				'responsive' => true,
				'selectors'  => [ $wrap => 'text-align: {{VALUE}};' ],
			] );
			// Box size, not glyph size: the <i> is centred (see .fcf7-icon > i), so a width and
			// height larger than the glyph make the badge a background/border sits on.
			$this->add_control( 'icon_box_width', [
				'type'       => Controls_Manager::SLIDER,
				'label'      => __( 'Box Width', 'compactform' ),
				'units'      => [ 'px', '%', 'em', 'rem', 'custom' ],
				'ranges'     => [
					'px' => [ 'min' => 0, 'max' => 400, 'step' => 1 ],
					'%'  => [ 'min' => 0, 'max' => 100, 'step' => 1 ],
				],
				'responsive' => true,
				'selectors'  => [ $glyph => 'width: {{SIZE}}{{UNIT}};' ],
			] );
			$this->add_control( 'icon_box_height', [
				'type'       => Controls_Manager::SLIDER,
				'label'      => __( 'Box Height', 'compactform' ),
				'units'      => [ 'px', 'em', 'rem', 'custom' ],
				'ranges'     => [
					'px' => [ 'min' => 0, 'max' => 400, 'step' => 1 ],
				],
				'responsive' => true,
				'selectors'  => [ $glyph => 'height: {{SIZE}}{{UNIT}};' ],
			] );
			$this->add_control( 'padding', [
				'type'       => Controls_Manager::DIMENSIONS,
				'label'      => __( 'Padding', 'compactform' ),
				'selectors'  => [ $glyph => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				'responsive' => true,
			] );
			$this->add_control( 'icon_radius', [
				'type'       => Controls_Manager::DIMENSIONS,
				'label'      => __( 'Border Radius', 'compactform' ),
				'selectors'  => [ $glyph => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				'responsive' => true,
			] );
			$this->add_control( 'icon_rotate', [
				'type'       => Controls_Manager::SLIDER,
				'label'      => __( 'Rotate', 'compactform' ),
				'units'      => [ 'deg' ],
				'min'        => -360,
				'max'        => 360,
				'responsive' => true,
				'selectors'  => [ $glyph => 'transform: rotate({{SIZE}}{{UNIT}});' ],
			] );
			// Wrapper margin comes from the Advanced section (Advanced_Control), same as Divider.

			$this->start_controls_tabs( 'icon_style_tabs', [ 'separator' => 'before' ] );

				$this->start_controls_tab( 'icon_tab_normal', [
					'label' => __( 'Normal', 'compactform' ),
				] );
					$this->add_control( 'icon_color', [
						'type'      => Controls_Manager::COLOR,
						'label'     => __( 'Color', 'compactform' ),
						'selectors' => [ $glyph => 'color: {{VALUE}};' ],
					] );
					$this->add_control( 'icon_bg', [
						'type'      => Controls_Manager::COLOR,
						'label'     => __( 'Background Color', 'compactform' ),
						'selectors' => [ $glyph => 'background-color: {{VALUE}};' ],
					] );
					$this->add_control( 'icon_border', [
						'type'     => Controls_Manager::BORDER,
						'label'    => __( 'Border', 'compactform' ),
						'selector' => $glyph,
					] );
				$this->end_controls_tab();

				$this->start_controls_tab( 'icon_tab_hover', [
					'label' => __( 'Hover', 'compactform' ),
				] );
					$this->add_control( 'icon_color_hover', [
						'type'      => Controls_Manager::COLOR,
						'label'     => __( 'Color', 'compactform' ),
						'selectors' => [ $glyph . ':hover' => 'color: {{VALUE}};' ],
					] );
					$this->add_control( 'icon_bg_hover', [
						'type'      => Controls_Manager::COLOR,
						'label'     => __( 'Background Color', 'compactform' ),
						'selectors' => [ $glyph . ':hover' => 'background-color: {{VALUE}};' ],
					] );
					$this->add_control( 'icon_border_color_hover', [
						'type'      => Controls_Manager::COLOR,
						'label'     => __( 'Border Color', 'compactform' ),
						'condition' => [ 'icon_border[style]!' => '' ],
						'selectors' => [ $glyph . ':hover' => 'border-color: {{VALUE}} !important;' ],
					] );
				$this->end_controls_tab();

			$this->end_controls_tabs();
		$this->end_section();

		$this->register_advanced_controls();
		$this->register_conditional_controls();
	}

	/** The glyph class, stripped to what a Remix Icon class may contain. */
	public static function glyph_class( array $data ): string {
		return trim( preg_replace( '/[^a-z0-9\- ]/i', '', (string) ( $data['icon'] ?? '' ) ) );
	}

	public function compile( array $data ): string {
		$icon = self::glyph_class( $data );

		return '<span class="fcf7-icon">'
			. ( '' !== $icon ? '<i class="' . esc_attr( $icon ) . '"></i>' : '' )
			. '</span>';
	}
}
