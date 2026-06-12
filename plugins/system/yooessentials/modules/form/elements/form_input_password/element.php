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
    'name' => 'yooessentials_form_input_password',
    'title' => 'Password',
    'group' => 'Essentials - Form',
    'icon' => '${url:~yooessentials_url/modules/form/elements/form_input/icon.svg}',
    'iconSmall' => '${url:~yooessentials_url/modules/form/elements/form_input/icon.svg}',
    'width' => 500,
    'submittable' => true,
    'defaults' => [
        'control_id_inherit' => true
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

        $min = $props['minlength'] ?? null;
        $max = $props['maxlength'] ?? null;
        $pattern = $props['pattern'] ?? null;

        if ($min) {
            $validator->length($min);
        }

        if ($max) {
            $validator->length(null, $max);
        }

        if ($pattern) {
            $validator->regex("/$pattern/");
        }

        return $validator;
    },
    'fields' => [
        'control_value' => [
            'label' => '${yooessentials.form.fields.control_value.label}',
            'description' => '${yooessentials.form.fields.control_value.description}',
            'source' => '${yooessentials.form.fields.control_value.source}',
            'attrs' => [
                'type' => 'password'
            ]
        ],
        'control_attrs' => '${yooessentials.form.fields.control_attrs}',
        'control_name' => '${yooessentials.form.fields.control_name}',
        'control_label' => '${yooessentials.form.fields.control_label}',
        'control_id' => '${yooessentials.form.fields.control_id}',
        'control_id_inherit' => '${yooessentials.form.fields.control_id_inherit}',
        'control_placeholder' => '${yooessentials.form.fields.control_placeholder}',
        'control_autofocus' => '${yooessentials.form.fields.control_autofocus}',
        'control_required' => '${yooessentials.form.fields.control_required}',
        'control_readonly' => '${yooessentials.form.fields.control_readonly}',
        'control_icon' => '${yooessentials.form.fields.control_icon}',
        'control_icon_align' => '${yooessentials.form.fields.control_icon_align}',
        'control_minlength' => '${yooessentials.form.fields.control_minlength}',
        'control_maxlength' => '${yooessentials.form.fields.control_maxlength}',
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
                        'control_minlength',
                        'control_maxlength',
                        'control_pattern',
                        'control_error_message'
                    ]
                ],
                [
                    'title' => 'Field',
                    'fields' => [
                        'control_label',
                        'control_placeholder',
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
