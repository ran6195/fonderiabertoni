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
    'name' => 'yooessentials_form_input_time',
    'title' => 'Time',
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
                    $node->control->value = $value->format('H:i');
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

        if (strlen((string) $value) <= 2) {
            $value .= ':00';
        }

        $value = Date::fromFormat($value, 'H:i');

        $validator->time('H:i');

        $min = $props['mintime'] ?? null;
        $max = $props['maxtime'] ?? null;

        if ($min) {
            if (strlen((string) $min) <= 2) {
                $min .= ':00';
            }

            $minParsed = Date::fromFormat($min, 'H:i', false);

            if ($minParsed === null) {
                throw new FormConfigurationException(
                    "The mintime \"$min\" is not a valid time. Expected format: H:i (e.g. 08:00).",
                    'Time Field Configuration Error',
                );
            }

            $validator->min($minParsed);
        }

        if ($max) {
            if (strlen((string) $max) <= 2) {
                $max .= ':00';
            }

            $maxParsed = Date::fromFormat($max, 'H:i', false);

            if ($maxParsed === null) {
                throw new FormConfigurationException(
                    "The maxtime \"$max\" is not a valid time. Expected format: H:i (e.g. 08:00).",
                    'Time Field Configuration Error',
                );
            }

            $validator->max($maxParsed);
        }

        return $validator;
    },
    'fields' => [
        'control_value' => [
            'label' => '${yooessentials.form.fields.control_value.label}',
            'description' => '${yooessentials.form.fields.control_value.description}',
            'source' => '${yooessentials.form.fields.control_value.source}',
            'attrs' => [
                'type' => 'time'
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
        'control_mintime' => '${yooessentials.form.fields.control_mintime}',
        'control_maxtime' => '${yooessentials.form.fields.control_maxtime}',
        'control_icon' => '${yooessentials.form.fields.control_icon}',
        'control_icon_align' => '${yooessentials.form.fields.control_icon_align}',
        'control_pattern' => '${yooessentials.form.fields.control_pattern}',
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
                        'control_mintime',
                        'control_maxtime',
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
