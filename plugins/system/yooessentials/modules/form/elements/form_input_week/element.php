<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form;

use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Validator;

$input = require __DIR__ . '/../form_input_text/element.php';

return array_merge($input, [
    'name' => 'yooessentials_form_input_week',
    'title' => 'Week',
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

            try {
                if ($value = $node->control->value ?? null) {
                    $value = new \DateTime($value);
                    $node->control->value = $value->format('Y-\WW');
                }
            } catch (\Throwable) {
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

        $minweek = $props['minweek'] ?? null;
        $maxweek = $props['maxweek'] ?? null;

        if ($minweek !== null && $minweek !== '' && !ctype_digit((string) $minweek)) {
            throw new FormConfigurationException(
                "The minweek \"$minweek\" is not a valid week number. Expected an integer (e.g. 1-53).",
                'Week Field Configuration Error',
            );
        }

        if ($maxweek !== null && $maxweek !== '' && !ctype_digit((string) $maxweek)) {
            throw new FormConfigurationException(
                "The maxweek \"$maxweek\" is not a valid week number. Expected an integer (e.g. 1-53).",
                'Week Field Configuration Error',
            );
        }

        $min = (int) $minweek;
        $max = (int) $maxweek;

        if ($min) {
            $validator->min($min);
        }

        if ($max) {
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
                'type' => 'week'
            ]
        ],
        'control_attrs' => '${yooessentials.form.fields.control_attrs}',
        'control_name' => '${yooessentials.form.fields.control_name}',
        'control_label' => '${yooessentials.form.fields.control_label}',
        'control_id' => '${yooessentials.form.fields.control_id}',
        'control_id_inherit' => '${yooessentials.form.fields.control_id_inherit}',
        'control_autofocus' => '${yooessentials.form.fields.control_autofocus}',
        'control_required' => '${yooessentials.form.fields.control_required}',
        'control_readonly' => '${yooessentials.form.fields.control_readonly}',
        'control_icon' => '${yooessentials.form.fields.control_icon}',
        'control_icon_align' => '${yooessentials.form.fields.control_icon_align}',
        'control_minweek' => '${yooessentials.form.fields.control_minweek}',
        'control_maxweek' => '${yooessentials.form.fields.control_maxweek}',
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
                        'control_minweek',
                        'control_maxweek',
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
