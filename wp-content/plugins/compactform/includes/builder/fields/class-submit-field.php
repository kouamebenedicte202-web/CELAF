<?php

namespace CompactForm\Builder\Fields;

use CompactForm\Builder\Controls_Manager;
use CompactForm\Builder\Abstracts\Base_Field;
use CompactForm\Builder\Abstracts\Traits\Width_Control;
use CompactForm\Builder\Abstracts\Traits\Flex_Item_Control;
use CompactForm\Builder\Abstracts\Traits\Conditional_Control;
use CompactForm\Builder\Abstracts\Traits\Conditional_Redirect_Control;
use CompactForm\Builder\Field_Helpers;

defined('ABSPATH') || die();

class Submit_Field extends Base_Field
{
    use Width_Control;
    use Flex_Item_Control;
    use Conditional_Control;
    use Conditional_Redirect_Control;

    public function get_type(): string
    {
        return 'submit';
    }
    public function get_title(): string
    {
        return __('Submit', 'compactform');
    }
    public function get_icon(): string
    {
        return 'ri-send-plane-2-line';
    }
    public function get_category(): string
    {
        return 'basic';
    }
    public function get_preview(): string
    {
        return 'submit';
    }

    protected function register_controls(): void
    {
        $this->start_section('general', [
            'label' => __('Button', 'compactform'),
            'tab'   => Controls_Manager::TAB_SETTINGS,
        ]);
        $this->add_control('label', [
            'type' => Controls_Manager::TEXT,
            'label' => __('Button Text', 'compactform'),
        ]);
        $this->add_control('button_icon', [
            'type'  => Controls_Manager::ICON,
            'label' => __('Icon', 'compactform'),
        ]);
        $this->add_control('button_icon_position', [
            'type'        => Controls_Manager::SELECT,
            'label'       => __('Icon Position', 'compactform'),
            'label_block' => false,
            'options'     => [
                'before' => __('Before Text', 'compactform'),
                'after'  => __('After Text', 'compactform'),
            ],
            'default'     => 'before',
            'condition'   => [ 'button_icon!' => '' ],
        ]);
        $this->add_control('width', self::width_control_args());
        $this->register_flex_item_controls();
        $this->end_section();

        $button = '{{WRAPPER}} .wpcf7-form-control';
        $icon   = $button . ' .fcf7-btn-icon';

        $this->start_section('style', [
            'label' => __('Style', 'compactform'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);
        $this->add_control('typography', [
            'type' => Controls_Manager::TYPOGRAPHY,
            'label'    => __('Typography', 'compactform'),
            'selector'   => $button,
            'responsive' => true,
        ]);
        $this->add_control('align', [
            'type' => Controls_Manager::CHOOSE,
            'label'       => __('Alignment', 'compactform'),
            'label_block' => false,
            'toggle'      => true,
            'options'     => [
                'left'   => [
                    'title' => __('Left', 'compactform'),
                    'icon' => 'ri-align-left'
                ],
                'center' => [
                    'title' => __('Center', 'compactform'),
                    'icon' => 'ri-align-center'
                ],
                'right'  => [
                    'title' => __('Right', 'compactform'),
                    'icon' => 'ri-align-right'
                ],
            ],
            'responsive' => true,
            'selectors'  => [ '{{WRAPPER}}' => 'text-align: {{VALUE}};' ],
        ]);
        $this->add_control('button_width', [
            'type' => Controls_Manager::SLIDER,
            'label'      => __('Width', 'compactform'),
            'units'      => [ 'px', '%', 'custom' ],
            'ranges'     => [
                'px' => [ 'min' => 0, 'max' => 600, 'step' => 1 ],
                '%'  => [ 'min' => 0, 'max' => 100, 'step' => 1 ],
            ],
            'responsive' => true,
            'selectors'  => [
                $button => 'width: {{SIZE}}{{UNIT}}; display: inline-block;',
                $button.'.fcf7-btn-with-icon' => 'display: inline-flex;'
            ],
        ]);
        $this->add_control('button_height', [
            'type' => Controls_Manager::SLIDER,
            'label'      => __('Height', 'compactform'),
            'units'      => [ 'px', '%', 'em', 'rem', 'custom' ],
            'ranges'     => [
                'px' => [ 'min' => 0, 'max' => 300, 'step' => 1 ],
                '%'  => [ 'min' => 0, 'max' => 100, 'step' => 1 ],
            ],
            'responsive' => true,
            'selectors'  => [ $button => 'height: {{SIZE}}{{UNIT}};' ],
        ]);
        $this->add_control('border_radius', [
            'type' => Controls_Manager::DIMENSIONS,
            'label'     => __('Border Radius', 'compactform'),
            'selectors'  => [ $button => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
            'responsive' => true,
        ]);
        $this->add_control('padding', [
            'type' => Controls_Manager::DIMENSIONS,
            'label'     => __('Padding', 'compactform'),
            'selectors'  => [ $button => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
            'responsive' => true,
        ]);
        $this->add_control('margin', [
            'type' => Controls_Manager::DIMENSIONS,
            'label'     => __('Margin', 'compactform'),
            'selectors'  => [ '{{WRAPPER}}' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
            'responsive' => true,
        ]);
        // Positioning lands on the field wrapper, not the button: an absolute/fixed button
        // alone would leave its wrapper behind as an empty box in the form's flow.
        $this->start_popover('button_position_popover', [
            'label' => __('Position', 'compactform'),
        ]);
        $this->add_control('button_position', [
            'type'        => Controls_Manager::SELECT,
            'label'       => __('Position', 'compactform'),
            'label_block' => false,
            'options'     => [
                ''         => __('Default', 'compactform'),
                'relative' => __('Relative', 'compactform'),
                'absolute' => __('Absolute', 'compactform'),
                'fixed'    => __('Fixed', 'compactform'),
                'sticky'   => __('Sticky', 'compactform'),
                'static'   => __('Static', 'compactform'),
            ],
            'default'     => 'relative',
            'responsive'  => true,
            'selectors'   => [ '{{WRAPPER}}' => 'position: {{VALUE}};' ],
        ]);
        $this->add_control('button_offset_left', [
            'type'       => Controls_Manager::SLIDER,
            'label'      => __('Left', 'compactform'),
            'units'      => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
            'min'        => -1000,
            'max'        => 1000,
            'responsive' => true,
            'condition'  => [ 'button_position' => [ 'relative', 'absolute', 'fixed', 'sticky' ] ],
            'selectors'  => [ '{{WRAPPER}}' => 'inset-inline-start: {{SIZE}}{{UNIT}};' ],
        ]);
        $this->add_control('button_offset_right', [
            'type'       => Controls_Manager::SLIDER,
            'label'      => __('Right', 'compactform'),
            'units'      => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
            'min'        => -1000,
            'max'        => 1000,
            'responsive' => true,
            'condition'  => [ 'button_position' => [ 'relative', 'absolute', 'fixed', 'sticky' ] ],
            'selectors'  => [ '{{WRAPPER}}' => 'inset-inline-end: {{SIZE}}{{UNIT}};' ],
        ]);
        $this->add_control('button_offset_top', [
            'type'       => Controls_Manager::SLIDER,
            'label'      => __('Top', 'compactform'),
            'units'      => [ 'px', '%', 'em', 'rem', 'vh', 'custom' ],
            'min'        => -1000,
            'max'        => 1000,
            'responsive' => true,
            'condition'  => [ 'button_position' => [ 'relative', 'absolute', 'fixed', 'sticky' ] ],
            'selectors'  => [ '{{WRAPPER}}' => 'inset-block-start: {{SIZE}}{{UNIT}};' ],
        ]);
        $this->add_control('button_offset_bottom', [
            'type'       => Controls_Manager::SLIDER,
            'label'      => __('Bottom', 'compactform'),
            'units'      => [ 'px', '%', 'em', 'rem', 'vh', 'custom' ],
            'min'        => -1000,
            'max'        => 1000,
            'responsive' => true,
            'condition'  => [ 'button_position' => [ 'relative', 'absolute', 'fixed', 'sticky' ] ],
            'selectors'  => [ '{{WRAPPER}}' => 'inset-block-end: {{SIZE}}{{UNIT}};' ],
        ]);
        $this->add_control('button_z_index', [
            'type'       => Controls_Manager::NUMBER,
            'label'      => __('Z-Index', 'compactform'),
            'min'        => -999,
            'max'        => 9999,
            'responsive' => true,
            'condition'  => [ 'button_position!' => '' ],
            'selectors'  => [ '{{WRAPPER}}' => 'z-index: {{VALUE}};' ],
        ]);
        $this->end_popover();

        $this->add_control('transition_duration', [
            'type' => Controls_Manager::SLIDER,
            'label'     => __('Transition Duration', 'compactform'),
            'units'     => [ 's' ],
            'min'       => 0,
            'max'       => 3,
            'step'      => 0.1,
            'selectors' => [ $button => 'transition: all {{SIZE}}{{UNIT}} ease;' ],
        ]);

        $this->start_controls_tabs('button_style_tabs', [ 'separator' => 'before' ]);

            $this->start_controls_tab('button_tab_normal', [
                'label' => __('Normal', 'compactform'),
            ]);
                $this->add_control('text_color', [
                    'type' => Controls_Manager::COLOR,
                    'label'     => __('Text Color', 'compactform'),
                    'selectors' => [ $button => 'color: {{VALUE}};' ],
                ]);
                $this->add_control('background_color', [
                    'type' => Controls_Manager::COLOR,
                    'label'     => __('Background Color', 'compactform'),
                    'selectors' => [ $button => 'background-color: {{VALUE}};' ],
                ]);
                $this->add_control('border', [
                    'type' => Controls_Manager::BORDER,
                    'label'      => __('Border', 'compactform'),
                    'selector'   => $button,
                ]);
                $this->add_control('box_shadow', [
                    'type' => Controls_Manager::BOX_SHADOW,
                    'label'    => __('Box Shadow', 'compactform'),
                    'selector' => $button,
                ]);
            $this->end_controls_tab();

            $this->start_controls_tab('button_tab_hover', [
                'label' => __('Hover', 'compactform'),
            ]);
                $this->add_control('text_color_hover', [
                    'type' => Controls_Manager::COLOR,
                    'label'     => __('Text Color', 'compactform'),
                    'selectors' => [ $button . ':hover' => 'color: {{VALUE}};' ],
                ]);
                $this->add_control('background_color_hover', [
                    'type' => Controls_Manager::COLOR,
                    'label'     => __('Background Color', 'compactform'),
                    'selectors' => [ $button . ':hover' => 'background-color: {{VALUE}};' ],
                ]);
                $this->add_control('border_color_hover', [
                    'type' => Controls_Manager::COLOR,
                    'label'     => __('Border Color', 'compactform'),
                    'selectors' => [ $button . ':hover' => 'border-color: {{VALUE}} !important;' ],
                    'condition' => [ 'border[style]!' => '' ],
                ]);
                $this->add_control('box_shadow_hover', [
                    'type' => Controls_Manager::BOX_SHADOW,
                    'label'    => __('Box Shadow', 'compactform'),
                    'selector' => $button . ':hover',
                ]);
            $this->end_controls_tab();

        $this->end_controls_tabs();
        $this->end_section();

 
        $this->start_section(
            'button_icon_style',
            [
                'label'     => __('Icon', 'compactform'),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'button_icon!' => ''
                ],
            ]
        );
        $this->add_control(
            'button_icon_size',
            [
                'type'       => Controls_Manager::SLIDER,
                'label'      => __('Size', 'compactform'),
                'units'      => [ 'px', 'em', 'rem', 'custom' ],
                'min'        => 0,
                'max'        => 100,
                'responsive' => true,
                'selectors'  => [
                    $icon => 'font-size: {{SIZE}}{{UNIT}};'
                ],
            ]
        );
        $this->add_control(
            'button_icon_gap',
            [
                'type'       => Controls_Manager::SLIDER,
                'label'      => __('Spacing', 'compactform'),
                'units'      => [ 'px', 'em', 'rem', 'custom' ],
                'min'        => 0,
                'max'        => 60,
                'responsive' => true,
                'selectors'  => [ $icon => 'gap: {{SIZE}}{{UNIT}};' ],
            ]
        );

        $this->start_controls_tabs('button_icon_color_tabs', [ 'separator' => 'before' ]);

            $this->start_controls_tab('button_icon_tab_normal', [
                'label' => __('Normal', 'compactform'),
            ]);
                $this->add_control('button_icon_color', [
                    'type'      => Controls_Manager::COLOR,
                    'label'     => __('Color', 'compactform'),
                    'selectors' => [ $icon => 'color: {{VALUE}};' ],
                ]);
            $this->end_controls_tab();

            $this->start_controls_tab('button_icon_tab_hover', [
                'label' => __('Hover', 'compactform'),
            ]);
                // Hover lives on the button, not the icon — the pointer is over the button.
                $this->add_control('button_icon_color_hover', [
                    'type'      => Controls_Manager::COLOR,
                    'label'     => __('Color', 'compactform'),
                    'selectors' => [ $button . ':hover .fcf7-btn-icon' => 'color: {{VALUE}};' ],
                ]);
            $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->start_popover('button_icon_position_popover', [
            'label' => __('Position', 'compactform'),
        ]);
        $this->add_control('button_icon_css_position', [
            'type'        => Controls_Manager::SELECT,
            'label'       => __('Position', 'compactform'),
            'label_block' => false,
            'options'     => [
                ''         => __('Default', 'compactform'),
                'relative' => __('Relative', 'compactform'),
                'absolute' => __('Absolute', 'compactform'),
                'unset'    => __('Unset', 'compactform'),
            ],
            'default'     => 'relative',
            'responsive'  => true,
            'selectors'   => [ $icon => 'position: {{VALUE}};' ],
        ]);
        $this->add_control('button_icon_p_left', [
            'type'       => Controls_Manager::SLIDER,
            'label'      => __('Left', 'compactform'),
            'units'      => [ 'px', 'em', 'rem', 'custom' ],
            'min'        => -100,
            'max'        => 100,
            'responsive' => true,
            'condition'  => [ 'button_icon_css_position' => [ 'relative', 'absolute' ] ],
            'selectors'  => [ $icon => 'inset-inline-start: {{SIZE}}{{UNIT}};' ],
        ]);
        $this->add_control('button_icon_p_top', [
            'type'       => Controls_Manager::SLIDER,
            'label'      => __('Top', 'compactform'),
            'units'      => [ 'px', 'em', 'rem', 'custom' ],
            'min'        => -100,
            'max'        => 100,
            'responsive' => true,
            'condition'  => [ 'button_icon_css_position' => [ 'relative', 'absolute' ] ],
            'selectors'  => [ $icon => 'inset-block-start: {{SIZE}}{{UNIT}};' ],
        ]);
        $this->add_control('button_icon_p_right', [
            'type'       => Controls_Manager::SLIDER,
            'label'      => __('Right', 'compactform'),
            'units'      => [ 'px', 'em', 'rem', 'custom' ],
            'min'        => -100,
            'max'        => 100,
            'responsive' => true,
            'condition'  => [ 'button_icon_css_position' => [ 'relative', 'absolute' ] ],
            'selectors'  => [ $icon => 'inset-inline-end: {{SIZE}}{{UNIT}};' ],
        ]);
        $this->add_control('button_icon_p_bottom', [
            'type'       => Controls_Manager::SLIDER,
            'label'      => __('Bottom', 'compactform'),
            'units'      => [ 'px', 'em', 'rem', 'custom' ],
            'min'        => -100,
            'max'        => 100,
            'responsive' => true,
            'condition'  => [ 'button_icon_css_position' => [ 'relative', 'absolute' ] ],
            'selectors'  => [ $icon => 'inset-block-end: {{SIZE}}{{UNIT}};' ],
        ]);
        $this->end_popover();
        $this->end_section();

        $this->start_section('advanced', [
            'label' => __('Advanced', 'compactform'),
            'tab'   => Controls_Manager::TAB_ADVANCED,
        ]);
        $this->add_control('cssClass', [
            'type' => Controls_Manager::TEXT,
            'label' => __('CSS Class', 'compactform'),
        ]);
        $this->end_section();

        $this->start_section('custom_action', [
            'label' => __('Custom Action', 'compactform'),
            'tab'   => Controls_Manager::TAB_ADVANCED,
        ]);
        $this->add_control('action_url', [
            'type'        => Controls_Manager::TEXT,
            'label'       => __('Action URL', 'compactform'),
            'placeholder' => 'https://example.com/endpoint',
            'description' => __('The form will be submitted to this URL instead of the default.', 'compactform'),
        ]);
        $this->add_control('validate_before_submit', [
            'type'        => Controls_Manager::SWITCHER,
            'label'       => __('Validate Before Submit', 'compactform'),
            'default'     => true,
            'description' => __('Check the form for errors before it is submitted.', 'compactform'),
        ]);
        $this->end_section();

        $this->register_conditional_controls();
        $this->register_conditional_redirect_controls();
    }

    /**
     * Custom Action: hand the URL (and whether to validate first) to
     * assets/js/custom-action.min.js, which submits the form there instead of
     * through CF7. Nothing is emitted without a usable URL, so an empty control
     * leaves the default flow untouched.
     */
    public function wrapper_attrs(array $data): array
    {
        $url = esc_url_raw(trim((string) ($data['action_url'] ?? '')), [ 'http', 'https' ]);
        if ('' === $url) {
            return [];
        }

        // A bracket in the URL would be read by CF7 as the start of a form tag.
        $url = str_replace([ '[', ']' ], [ '%5B', '%5D' ], $url);

        return [
            'data-fcf7-action'   => $url,
            'data-fcf7-validate' => ($data['validate_before_submit'] ?? true) ? '1' : '0',
        ];
    }

    /**
     * CF7's [submit] tag renders an <input>, which cannot hold an icon element, so a button
     * carrying one is emitted as markup instead. CF7 needs nothing from the tag itself: the
     * form's own submit listener drives the request, `has-spinner` still gets its spinner
     * appended, and `wpcf7-submit` is what the acceptance check disables.
     */
    public function compile(array $data): string
    {
        $text = ! empty($data['label']) ? $data['label'] : 'Send';
        $icon = trim(preg_replace('/[^a-z0-9\- ]/i', '', (string) ($data['button_icon'] ?? '')));

        if ('' === $icon) {
            return '[submit "' . Field_Helpers::q($text) . '"]';
        }

        $classes = [ 'wpcf7-form-control', 'wpcf7-submit', 'has-spinner', 'fcf7-btn-with-icon' ];
        foreach (preg_split('/\s+/', trim((string) ($data['cssClass'] ?? ''))) as $class) {
            $class = preg_replace('/[^A-Za-z0-9_\-]/', '', $class);
            if ('' !== $class) {
                $classes[] = $class;
            }
        }

        $mark  = '<i class="fcf7-btn-icon ' . esc_attr($icon) . '"></i>';
        $label = '<span class="fcf7-btn-text">' . Field_Helpers::esc($text) . '</span>';

        return '<button type="submit" class="' . esc_attr(implode(' ', $classes)) . '">'
            . ('after' === ($data['button_icon_position'] ?? 'before') ? $label . $mark : $mark . $label)
            . '</button>';
    }
}
