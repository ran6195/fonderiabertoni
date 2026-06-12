<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form;

use ZOOlanders\YOOessentials\Util\Date;
use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Validator;

$input = require __DIR__ . '/../form_input_text/element.php';

return array_merge($input, [
    'name' => 'yooessentials_form_input_date',
    'title' => 'Date',
    'group' => 'Essentials - Form',
    'icon' => '${url:~yooessentials_url/modules/form/elements/form_input/icon.svg}',
    'iconSmall' => '${url:~yooessentials_url/modules/form/elements/form_input/icon.svg}',
    'width' => 500,
    'submittable' => true,
    'defaults' => [
        'control_id_inherit' => true
    ],
    'transforms' => [
        'render' => function (object $node, array $params) use ($input) {
            $input['transforms']['render']($node, $params);

            $rawValue = $node->control->value ?? null;
            $value = Date::fromFormat($rawValue, 'Y-m-d');
            if ($value !== null) {
                $node->control->value = $value->format('Y-m-d');
            } elseif (is_string($rawValue) && $rawValue !== '') {
                $node->control->value = null;
            }

            $value = Date::fromFormat($node->control->props['mindate'] ?? null, 'Y-m-d');
            if ($value !== null) {
                $node->control->props['mindate'] = $value->format('Y-m-d');
            } else {
                unset($node->control->props['mindate']);
            }

            $value = Date::fromFormat($node->control->props['maxdate'] ?? null, 'Y-m-d');
            if ($value !== null) {
                $node->control->props['maxdate'] = $value->format('Y-m-d');
            } else {
                unset($node->control->props['maxdate']);
            }
        },
    ],
    'validation' => function ($control, Validator $validator) {
        $props = $control['props'] ?? [];
        $value = $control['value'] ?? '';
        $required = $props['required'] ?? false;

        if ($required) {
            $validator->notOptional();
        }

        if ($value === '') {
            return $validator;
        }

        $mindate = $props['mindate'] ?? null;
        $maxdate = $props['maxdate'] ?? null;

        $min = Date::fromFormat($mindate, 'Y-m-d');
        $max = Date::fromFormat($maxdate, 'Y-m-d');

        if ($min === null && !empty($mindate)) {
            throw new FormConfigurationException(
                "The mindate \"$mindate\" is not a valid date. Expected format: Y-m-d (e.g. 2026-03-13).",
                'Date Field Configuration Error',
            );
        }

        if ($max === null && !empty($maxdate)) {
            throw new FormConfigurationException(
                "The maxdate \"$maxdate\" is not a valid date. Expected format: Y-m-d (e.g. 2026-03-13).",
                'Date Field Configuration Error',
            );
        }

        $validator->dateTime();

        if ($min !== null) {
            $validator->min($min);
        }

        if ($max !== null) {
            $validator->max($max);
        }

        return $validator;
    },
    'fields' => [
        'control_value' => [
            'label' => '${yooessentials.form.fields.control_value.label}',
            'description' => '${yooessentials.form.fields.control_value.description}',
            'source' => '${yooessentials.form.fields.control_value.source}',
            'attrs' => [
                'type' => 'date'
            ]
        ],
        'control_attrs' => '${yooessentials.form.fields.control_attrs}',
        'control_name' => '${yooessentials.form.fields.control_name}',
        'control_label' => '${yooessentials.form.fields.control_label}',
        'control_id' => '${yooessentials.form.fields.control_id}',
        'control_id_inherit' => '${yooessentials.form.fields.control_id_inherit}',
        'control_autofocus' => '${yooessentials.form.fields.control_autofocus}',
        'control_required' => '${yooessentials.form.fields.control_required}',
        'control_icon' => '${yooessentials.form.fields.control_icon}',
        'control_icon_align' => '${yooessentials.form.fields.control_icon_align}',
        'control_readonly' => '${yooessentials.form.fields.control_readonly}',
        'control_mindate' => '${yooessentials.form.fields.control_mindate}',
        'control_maxdate' => '${yooessentials.form.fields.control_maxdate}',
        'control_step' => '${yooessentials.form.fields.control_step}',
        'control_error_message' => '${yooessentials.form.fields.control_error_message}',
        'name' => '${builder.nameItem}',
        'source' => '${builder.source}'
    ],
    'fieldset' => [
        'default' => [
            'type' => 'tabs',
            'fields' => [
                [
                    'title' => 'Content',
                    'fields' => [
                        'control_name',
                        'control_value',
                        'control_required',
                        'control_mindate',
                        'control_maxdate',
                        'control_step',
                        'control_error_message'
                    ]
                ],
                [
                    'title' => 'Field',
                    'fields' => [
                        'control_label',
                        'control_id',
                        'control_id_inherit',
                        'control_attrs'
                    ]
                ],
                [
                    'title' => 'Settings',
                    'fields' => [
                        [
                            'label' => 'Field',
                            'type' => 'group',
                            'fields' => [
                                'control_readonly',
                                'control_autofocus',
                                'control_icon',
                                'control_icon_align'
                            ]
                        ]
                    ]
                ],
                '${builder.advanced}'
            ]
        ]
    ],
]);
