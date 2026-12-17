<?php

/**
 * Core "Hidden" field: a name/value pair submitted with the form but never shown
 * to the visitor — a campaign tag, a source page, an internal reference.
 *
 * It compiles to CF7's own `[hidden name "value"]` tag, so the value lands in the
 * mail, the webhook and the submissions list like any other field. It has no
 * label, description, width or style: there is nothing on the front end to lay
 * out. That is also why it opts out of the `.fcf7b-field-wrap` div — an empty
 * wrapper would still take a slot (and a gap) in the form's flex layout.
 *
 * The builder canvas still shows a muted placeholder card, otherwise the field
 * would be impossible to select or delete once dropped.
 */

namespace CompactForm\Builder\Fields;

use CompactForm\Builder\Controls_Manager;
use CompactForm\Builder\Field_Helpers;
use CompactForm\Builder\Abstracts\Base_Field;
use CompactForm\Builder\Abstracts\Traits\Name_Control;

defined('ABSPATH') || die();

class Hidden_Field extends Base_Field
{
    use Name_Control;

    public function get_type(): string
    {
        return 'hidden';
    }
    public function get_title(): string
    {
        return __('Hidden', 'compactform');
    }
    public function get_icon(): string
    {
        return 'ri-eye-off-line';
    }
    public function get_preview(): string
    {
        return 'hidden';
    }

    public function has_wrapper(): bool
    {
        return false;
    }

    protected function register_controls(): void
    {
        $this->start_section('general', [
            'label' => __('General', 'compactform'),
            'tab'   => Controls_Manager::TAB_SETTINGS,
        ]);
        $this->register_name_control();
        $this->add_control('value', [
            'type'        => Controls_Manager::TEXT,
            'label'       => __('Value', 'compactform'),
            'description' => __('Sent with the form but never shown to the visitor.', 'compactform'),
        ]);
        $this->end_section();

        // No wrapper to space out, so no margin control — just the input's own
        // class/id, e.g. for scripts that fill the value in on the front end.
        $this->start_section('advanced', [
            'label' => __('Advanced', 'compactform'),
            'tab'   => Controls_Manager::TAB_ADVANCED,
        ]);
        $this->add_control('cssClass', [
            'type'  => Controls_Manager::TEXT,
            'label' => __('CSS Class', 'compactform'),
        ]);
        $this->add_control('fieldId', [
            'type'  => Controls_Manager::TEXT,
            'label' => __('CSS ID', 'compactform'),
        ]);
        $this->end_section();
    }

    public function compile(array $data): string
    {
        $name  = Field_Helpers::name($data);
        $value = (string) ($data['value'] ?? '');

        // CF7 reads the value from between the quotes, so a quote, bracket or
        // line break in it would end the tag early.
        $value = trim(str_replace([ '"', '[', ']', "\r", "\n" ], '', $value));

        // class:/id: are options, so they must precede the quoted value.
        return "[hidden {$name}" . Field_Helpers::att_options($data, false) . " \"{$value}\"]";
    }
}
