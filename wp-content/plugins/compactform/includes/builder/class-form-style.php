<?php

namespace CompactForm\Builder;

use CompactForm\Builder\Abstracts\Controls_Stack;

defined('ABSPATH') || die();

/**
 * Form-wide style controls shown in the builder's Global Settings → Style tab,
 * stored as one flat map under the schema's `formStyle` key.
 *
 * Declared with the same control API fields use, so the panel renders them
 * with the same <Control> components and the same control classes sanitise
 * and compile them. The difference is the selector token: `{{FORM}}` is the
 * whole form (`.wpcf7[data-wpcf7-id="X"]`), not one field's wrapper — these
 * target elements CF7 renders outside every field, like the response message,
 * so they work whichever button (Submit, Stripe Pay, …) submits the form.
 */
class Form_Style extends Controls_Stack {
	private static ?self $instance = null;

	private ?array $config = null;

	public static function instance(): self {
		return self::$instance ??= new self();
	}

	/** Sections, tab groups and controls, as the builder panel consumes them. */
	public function get_config(): array {
		if (null === $this->config) {
			$this->reset_stack();
			$this->register_controls();
			$this->config = $this->get_stack();
		}

		return $this->config;
	}

	/**
	 * Cleans a posted `formStyle` map with each control's own sanitiser. Only
	 * keys the admin actually set are kept — an unset control means "CF7's
	 * default", never a stored default value.
	 */
	public function sanitize(array $values): array {
		$controls = Controls_Manager::instance();
		$devices  = [ 'desktop', 'tablet', 'mobile' ];
		$out      = [];

		foreach ($this->get_config()['controls'] as $ctrl) {
			$key = $ctrl['key'];
			if (! array_key_exists($key, $values)) {
				continue;
			}
			$value = $values[ $key ];

			if (! empty($ctrl['responsive'])) {
				$source = (is_array($value) && array_intersect_key($value, array_flip($devices))) ? $value : [ 'desktop' => $value ];
				$per    = [];
				foreach ($devices as $device) {
					if (array_key_exists($device, $source)) {
						$per[ $device ] = $controls->sanitize($ctrl['type'], $source[ $device ], $ctrl);
					}
				}
				if ($per) {
					$out[ $key ] = $per;
				}
				continue;
			}

			$out[ $key ] = $controls->sanitize($ctrl['type'], $value, $ctrl);
		}

		return $out;
	}

	protected function register_controls(): void {
		$response = '{{FORM}} .wpcf7-response-output';

		$this->start_section('response_message', [
			'label' => __('Response Message', 'compactform'),
			'tab'   => Controls_Manager::TAB_STYLE,
		]);

		$this->add_control('response_typography', [
			'type'       => Controls_Manager::TYPOGRAPHY,
			'label'      => __('Typography', 'compactform'),
			'selector'   => $response,
			'responsive' => true,
		]);
		$this->add_control('response_align', [
			'type'        => Controls_Manager::CHOOSE,
			'label'       => __('Alignment', 'compactform'),
			'label_block' => false,
			'toggle'      => true,
			'options'     => [
				'left'   => [ 'title' => __('Left', 'compactform'), 'icon' => 'ri-align-left' ],
				'center' => [ 'title' => __('Center', 'compactform'), 'icon' => 'ri-align-center' ],
				'right'  => [ 'title' => __('Right', 'compactform'), 'icon' => 'ri-align-right' ],
			],
			'responsive'  => true,
			'selectors'   => [ $response => 'text-align: {{VALUE}};' ],
		]);
		$this->add_control('response_padding', [
			'type'       => Controls_Manager::DIMENSIONS,
			'label'      => __('Padding', 'compactform'),
			'responsive' => true,
			'selectors'  => [ $response => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		]);
		$this->add_control('response_margin', [
			'type'       => Controls_Manager::DIMENSIONS,
			'label'      => __('Margin', 'compactform'),
			'responsive' => true,
			'selectors'  => [ $response => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		]);
		$this->add_control('response_border_width', [
			'type'      => Controls_Manager::SLIDER,
			'label'     => __('Border Width', 'compactform'),
			'units'     => [ 'px' ],
			'ranges'    => [ 'px' => [ 'min' => 0, 'max' => 10, 'step' => 1 ] ],
			'selectors' => [ $response => 'border-width: {{SIZE}}{{UNIT}};' ],
		]);
		$this->add_control('response_radius', [
			'type'      => Controls_Manager::DIMENSIONS,
			'label'     => __('Border Radius', 'compactform'),
			'selectors' => [ $response => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		]);

		// CF7 puts the submission's status on the <form> as a class; each tab
		// colours the message for its group of statuses.
		$statuses = [
			'success'    => [ __('Success', 'compactform'), [ 'sent' ] ],
			'error'      => [ __('Error', 'compactform'), [ 'failed', 'aborted' ] ],
			'validation' => [ __('Validation', 'compactform'), [ 'invalid', 'unaccepted', 'payment-required' ] ],
			'spam'       => [ __('Spam', 'compactform'), [ 'spam' ] ],
		];

		$this->start_controls_tabs('response_status_tabs');
		foreach ($statuses as $id => [ $label, $classes ]) {
			$selector = implode(', ', array_map(
				static fn ($class) => '{{FORM}} form.' . $class . ' .wpcf7-response-output',
				$classes
			));

			$this->start_controls_tab('response_status_' . $id, [ 'label' => $label ]);
			$this->add_control('response_' . $id . '_color', [
				'type'      => Controls_Manager::COLOR,
				'label'     => __('Text Color', 'compactform'),
				'selectors' => [ $selector => 'color: {{VALUE}};' ],
			]);
			$this->add_control('response_' . $id . '_background', [
				'type'      => Controls_Manager::COLOR,
				'label'     => __('Background', 'compactform'),
				'selectors' => [ $selector => 'background-color: {{VALUE}};' ],
			]);
			$this->add_control('response_' . $id . '_border_color', [
				'type'      => Controls_Manager::COLOR,
				'label'     => __('Border Color', 'compactform'),
				'selectors' => [ $selector => 'border-color: {{VALUE}};' ],
			]);
			$this->end_controls_tab();
		}
		$this->end_controls_tabs();

		$this->end_section();

		$tip = '{{FORM}} .wpcf7-not-valid-tip';

		$this->start_section('field_error', [
			'label' => __('Field Error Text', 'compactform'),
			'tab'   => Controls_Manager::TAB_STYLE,
		]);
		$this->add_control('field_error_typography', [
			'type'       => Controls_Manager::TYPOGRAPHY,
			'label'      => __('Typography', 'compactform'),
			'selector'   => $tip,
			'responsive' => true,
		]);
		$this->add_control('field_error_color', [
			'type'      => Controls_Manager::COLOR,
			'label'     => __('Color', 'compactform'),
			'selectors' => [ $tip => 'color: {{VALUE}};' ],
		]);
		$this->end_section();
	}
}
