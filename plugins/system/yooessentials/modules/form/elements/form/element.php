<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form;

use function YOOtheme\App;
use YOOtheme\Metadata;

return [
    'name' => 'yooessentials_form',
    'title' => 'Form',
    'group' => 'Essentials',
    'icon' => '${url:~yooessentials_url/modules/form/elements/form/icon.svg}',
    'iconSmall' => '${url:~yooessentials_url/modules/form/elements/form/icon.svg}',
    'element' => true,
    'container' => true,
    'fragment' => true,
    'width' => 500,
    'defaults' => [
        'margin_top' => 'default',
        'margin_bottom' => 'default',
    ],
    'templates' => [
        'render' => __DIR__ . '/templates/template.php'
    ],
    'transforms' => [
        'render' => function ($node) {
            if (!isset($node->formid)) {
                return false;
            }

            /** @var Metadata $metadata */
            $metadata = app(Metadata::class);

            $metadata->set('script:yooessentials-form', [
                'src' => '~yooessentials_url/modules/form/form.min.js',
                'defer' => true,
            ]);
        },
    ],
    'fields' => [
        'content' => [
            'type' => 'builder-fragment',
        ],
        'form_hooks' => [
            'label' => 'Hooks',
            'type' => 'button-panel',
            'text' => 'Edit Form Hooks',
            'description' => 'Execute custom JavaScript on specific form events.',
            'panel' => 'form-hooks',
        ],
        'form_settings_html5validation' => [
            'label' => 'HTML 5',
            'text' => 'Enable HTML 5 validation',
            'description' => 'Enable client side HTML5 validation. Server side validation is always executed.',
            'type' => 'checkbox',
            'default' => true,
        ],
        'form_settings_errors_display_modal' => [
            'label' => 'Errors',
            'text' => 'Display Errors in a Modal',
            'description' => 'Display server side errors in a Modal instead of the bottom block.',
            'type' => 'checkbox',
        ],
        '_form_settings_errors_display_modal_button' => [
            'type' => 'button-panel',
            'text' => 'Edit Errors Modal',
            'panel' => 'form-errors-modal',
            'enable' => 'form_settings_errors_display_modal',
        ],
        'form_settings_honeypot_enable' => [
            'label' => 'Honeypot',
            'text' => 'Enable honeypot anti-spam',
            'description' => 'Protect the form from spam submissions with a honeypot field and time-based validation.',
            'type' => 'checkbox',
            'default' => false,
        ],
        'form_settings_honeypot_min_seconds' => [
            'label' => 'Min Seconds',
            'description' => 'A submission done in less than the specified seconds will be considered invalid.',
            'type' => 'number',
            'default' => 5,
            'attrs' => [
                'min' => 1
            ],
            'enable' => 'form_settings_honeypot_enable',
        ],
        'form_settings_honeypot_error_message' => [
            'label' => 'Error Message',
            'description' => 'Override the honeypot validation error message.',
            'enable' => 'form_settings_honeypot_enable',
        ],
        'form_settings_reset_after_submit' => [
            'label' => 'Reset',
            'text' => 'Reset form after submission',
            'description' => 'Reset form to initial state after successful submission.',
            'type' => 'checkbox',
            'default' => true,
        ],
        'form_settings_override_action_url' => [
            'label' => 'Custom Action',
            'text' => 'Override submission action',
            'type' => 'checkbox',
            'description' => 'Submit the form to a custom URL and method, useful for 3rd party form integrations.',
            'default' => false,
        ],
        'form_settings_action_url' => [
            'label' => 'Action URL',
            'enable' => 'form_settings_override_action_url',
        ],
        'form_settings_action_method' => [
            'label' => 'Action Method',
            'type' => 'select',
            'options' => [
                'GET' => 'GET',
                'POST' => 'POST',
            ],
            'default' => 'POST',
            'enable' => 'form_settings_override_action_url',
        ],
        'form_actions' => [
            'label' => 'After Submit Actions',
            'description' => 'Set actions to be executed after a form has been successfully submitted. The established order is respected when possible.',
            'type' => 'yooessentials-form-actions',
            'txtAdd' => 'Add Action',
            'txtEmpty' => 'No actions yet.',
        ],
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
        'animation' => '${builder.animation}',
        '_parallax_button' => '${builder._parallax_button}',
        'visibility' => '${builder.visibility}',
        'name' => '${builder.name}',
        'status' => '${builder.status}',
        'source' => '${builder.source}',
        'id' => '${builder.id}',
        'class' => '${builder.cls}',
        'attributes' => '${builder.attrs}',
        'css' => [
            'label' => 'CSS',
            'description' => 'Enter your own custom CSS. The following selectors will be prefixed automatically for this element: <code>.el-element</code>.',
            'type' => 'editor',
            'editor' => 'code',
            'mode' => 'css',
            'attrs' => [
                'debounce' => 500,
                'hints' => ['.el-element'],
            ],
        ],
    ],
    'fieldset' => [
        'default' => [
            'type' => 'tabs',
            'fields' => [
                [
                    'title' => 'Content',
                    'fields' => ['content'],
                ],
                [
                    'title' => 'Actions',
                    'fields' => ['form_actions']
                ],
                [
                    'title' => 'Settings',
                    'fields' => [
                        [
                            'label' => ' ',
                            'type' => 'group',
                            'fields' => [
                                'form_settings_reset_after_submit',
                                'form_settings_override_action_url',
                                'form_settings_action_url',
                                'form_settings_action_method',
                                'form_hooks',
                            ]
                        ],
                        [
                            'label' => 'Validation',
                            'type' => 'group',
                            'fields' => [
                                'form_settings_html5validation',
                                'form_settings_errors_display_modal',
                                '_form_settings_errors_display_modal_button'
                            ]
                        ],
                        [
                            'label' => 'Anti-Spam',
                            'type' => 'group',
                            'fields' => [
                                'form_settings_honeypot_enable',
                                'form_settings_honeypot_min_seconds',
                                'form_settings_honeypot_error_message'
                            ]
                        ],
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
                                'animation',
                                '_parallax_button',
                                'visibility',
                            ],
                        ],
                    ],
                ],
                '${builder.advanced}',
            ],
        ],
    ],
    'panels' => [
        'form-hooks' => [
            'title' => 'Form Hooks',
            'width' => 500,
            'fields' => [
                [
                    'name' => 'info',
                    'type' => 'yooessentials-info',
                    'content' => 'Execute custom JavaScript on specific form events. The <code>&lt;script&gt;</code> tag is not needed.'
                ],
                'form_hooks_onsubmit' => [
                    'label' => 'Before Submission',
                    'description' => 'Executes before the submission is sent. Available <code>event</code>, <code>data</code>, and <code>form</code> variables. Return <code>false</code> to prevent submission.',
                    'type' => 'editor',
                    'editor' => 'code',
                    'mode' => 'javascript',
                ],
                'form_hooks_onsubmitted' => [
                    'label' => 'After Submission',
                    'description' => 'Executes after the submission is sent successfully. Available <code>event</code>, <code>form</code>, <code>data</code>, and <code>response</code> variables.',
                    'type' => 'editor',
                    'editor' => 'code',
                    'mode' => 'javascript',
                ],
                'form_hooks_onvalidationerror' => [
                    'label' => 'On Validation Error',
                    'description' => 'Executes when the validation errors. Available <code>event</code>, <code>form</code>, and <code>data</code> variables.',
                    'type' => 'editor',
                    'editor' => 'code',
                    'mode' => 'javascript',
                ],
                'form_hooks_onsubmissionerror' => [
                    'label' => 'On Submission Error',
                    'description' => 'Executes when the submission errors. Available <code>event</code>, <code>form</code>, <code>data</code>, <code>errors</code>, and <code>validation</code> variables.',
                    'type' => 'editor',
                    'editor' => 'code',
                    'mode' => 'javascript',
                ],
                'form_hooks_onfieldchange' => [
                    'label' => 'On Field Change',
                    'description' => 'Executes when any field value has changed. Available <code>event</code>, <code>form</code>, <code>data</code>, and <code>field</code> variables.',
                    'type' => 'editor',
                    'editor' => 'code',
                    'mode' => 'javascript',
                ],
            ]
        ],
        'form-errors-modal' => [
            'title' => 'Form Errors Modal',
            'width' => 500,
            'fields' => [
                'form_settings_errors_display_modal_content' => [
                    'type' => 'editor',
                    'mode' => 'text/html',
                    'description' => 'Set a custom modal content or leave empty for default. Use <code>{errors}</code> placeholder to reference the errors list.',
                    'show' => 'form_settings_errors_display_modal',
                ],
                'form_settings_errors_display_modal_center' => [
                    'type' => 'checkbox',
                    'text' => 'Vertically center the modal',
                    'show' => 'form_settings_errors_display_modal',
                ],
            ]
        ],
    ]
];
