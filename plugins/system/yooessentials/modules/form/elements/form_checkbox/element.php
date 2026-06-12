<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form;

use function YOOtheme\App;
use YOOtheme\Arr;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionRequest;
use ZOOlanders\YOOessentials\Vendor\Respect\Validation\Validator;
use ZOOlanders\YOOessentials\Util;

return [
    'name' => 'yooessentials_form_checkbox',
    'title' => 'Checkbox',
    'group' => 'Essentials - Form',
    'icon' => '${url:~yooessentials_url/modules/form/elements/form_checkbox/icon.svg}',
    'iconSmall' => '${url:~yooessentials_url/modules/form/elements/form_checkbox/icon.svg}',
    'element' => true,
    'container' => true,
    'width' => 500,
    'submittable' => true,
    'defaults' => [
        'margin_top' => 'default',
        'margin_bottom' => 'default',
        'control_layout' => 'vertical',
        'control_id_inherit' => true
    ],
    'placeholder' => [
        'children' => [
            [
                'type' => 'yooessentials_form_option',
                'props' => [
                    'text' => 'Option 1',
                    'value' => 'option-1'
                ]
            ],
            [
                'type' => 'yooessentials_form_option',
                'props' => [
                    'text' => 'Option 2',
                    'value' => 'option-2'
                ]
            ],
            [
                'type' => 'yooessentials_form_option',
                'props' => [
                    'text' => 'Option 3',
                    'value' => 'option-3'
                ]
            ]
        ]
    ],
    'templates' => [
        'render' => __DIR__ . '/templates/template.php'
    ],
    'transforms' => [
        'render' => function (object $node, array $params) {
            /** @var FormSubmissionRequest $submission */
            $submission = app(FormSubmissionRequest::class);

            $controlName = $node->controls->checkbox['name'];
            $controlProps = $node->controls->checkbox['props'];
            $defaultValue = $controlProps['value'] ?? '';

            $id = $controlProps['id'] ?? null;
            $inheritId = $controlProps->props['id_inherit'] ?? false;

            $fieldset = Util\Node::findClosestType($params, 'yooessentials_form_fieldset');

            if ($fieldset && !$fieldset->props['fields_show_label']) {
                $controlProps['label'] = '';
            }

            if ($inheritId && empty($id)) {
                $id = $controlName;
            }

            $node->control = (object) [
                'id' => $id,
                'name' => $controlName,
                'errors' => $submission->validator()->errors($controlName) ?? [],
                'value' => Arr::wrap($submission->data($controlName) ?? $defaultValue),
                'props' => $controlProps,
            ];
        },
    ],
    'controls' => [
        'checkbox' => function ($node) {
            $props = Util\Prop::filterByPrefix($node->props, 'control_');
            $options = array_map(fn ($child) => [
                'value' => $child->props['value'] ?? '',
                'text' => $child->props['text'] ?? ''
            ], $node->children);

            return ['props' => $props, 'options' => $options];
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

        $min = (int) ($props['min'] ?? null);
        $max = (int) ($props['max'] ?? null);

        if ($min) {
            $validator->length($min);
        }

        if ($max) {
            $validator->length(null, $max);
        }

        return $validator;
    },
    'fields' => [
        'control_layout' => [
            'label' => 'Layout',
            'description' => 'The output layout.',
            'type' => 'select',
            'options' => [
                'Vertical' => 'vertical',
                'Horizontal' => 'horizontal'
            ]
        ],
        'control_name' => '${yooessentials.form.fields.control_name}',
        'control_label' => '${yooessentials.form.fields.control_label}',
        'control_id' => '${yooessentials.form.fields.control_id}',
        'control_id_inherit' => '${yooessentials.form.fields.control_id_inherit}',
        'control_required' => '${yooessentials.form.fields.control_required}',
        'control_value' => '${yooessentials.form.fields.control_value}',
        'control_options' => '${yooessentials.form.fields.control_options}',
        'control_min' => '${yooessentials.form.fields.control_mincount}',
        'control_max' => '${yooessentials.form.fields.control_maxcount}',
        'control_error_message' => '${yooessentials.form.fields.control_error_message}',
        'position' => '${builder.position}',
        'position_left' => '${builder.position_left}',
        'position_right' => '${builder.position_right}',
        'position_top' => '${builder.position_top}',
        'position_bottom' => '${builder.position_bottom}',
        'position_z_index' => '${builder.position_z_index}',
        'blend' => '${builder.blend}',
        'margin_top' => '${builder.margin_top}',
        'margin_bottom' => '${builder.margin_bottom}',
        'maxwidth' => '${builder.maxwidth}',
        'maxwidth_breakpoint' => '${builder.maxwidth_breakpoint}',
        'block_align' => '${builder.block_align}',
        'block_align_breakpoint' => '${builder.block_align_breakpoint}',
        'block_align_fallback' => '${builder.block_align_fallback}',
        'text_align' => '${builder.text_align}',
        'text_align_breakpoint' => '${builder.text_align_breakpoint}',
        'text_align_fallback' => '${builder.text_align_fallback}',
        'animation' => '${builder.animation}',
        '_parallax_button' => '${builder._parallax_button}',
        'visibility' => '${builder.visibility}',
        'name' => '${builder.name}',
        'status' => '${builder.status}',
        'id' => '${builder.id}',
        'class' => '${builder.cls}',
        'attributes' => '${builder.attrs}',
        'source' => '${builder.source}',
        'transform' => '${builder.transform}',
        'css' => [
            'label' => 'CSS',
            'description' => 'Enter your own custom CSS. The following selectors will be prefixed automatically for this element: <code>.el-element</code>.',
            'type' => 'editor',
            'editor' => 'code',
            'mode' => 'css',
            'attrs' => [
                'debounce' => 500,
                'hints' => ['.el-element']
            ]
        ]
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
                        'control_min',
                        'control_max',
                        'control_error_message',
                        'control_options'
                    ]
                ],
                [
                    'title' => 'Field',
                    'fields' => [
                        'control_label',
                        'control_layout',
                        'control_id',
                        'control_id_inherit'
                    ]
                ],
                [
                    'title' => 'Settings',
                    'fields' => [
                        [
                            'label' => 'General',
                            'type' => 'group',
                            'fields' => [
                                'position',
                                'position_left',
                                'position_right',
                                'position_top',
                                'position_bottom',
                                'position_z_index',
                                'blend',
                                'margin_top',
                                'margin_bottom',
                                'maxwidth',
                                'maxwidth_breakpoint',
                                'block_align',
                                'block_align_breakpoint',
                                'block_align_fallback',
                                'text_align',
                                'text_align_breakpoint',
                                'text_align_fallback',
                                'animation',
                                '_parallax_button',
                                'visibility'
                            ]
                        ]
                    ]
                ],
                '${builder.advanced}'
            ]
        ]
    ]
];
