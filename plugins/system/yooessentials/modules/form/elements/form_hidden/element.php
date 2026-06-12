<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form;

use ZOOlanders\YOOessentials\Encryption\Encrypter;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionRequest;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;
use ZOOlanders\YOOessentials\Util\Prop;
use function YOOtheme\app;

return [
    'name' => 'yooessentials_form_hidden',
    'title' => 'Hidden',
    'group' => 'Essentials - Form',
    'icon' => '${url:~yooessentials_url/modules/form/elements/form_hidden/icon.svg}',
    'iconSmall' => '${url:~yooessentials_url/modules/form/elements/form_hidden/icon.svg}',
    'element' => true,
    'width' => 500,
    'submittable' => true,
    'defaults' => [
        'control_id_inherit' => true,
        'control_encrypt' => false
    ],
    'templates' => [
        'render' => __DIR__ . '/templates/template.php'
    ],
    'transforms' => [
        'render' => function ($node) {
            $controlName = $node->controls->hidden['name'];
            $controlProps = $node->controls->hidden['props'];

            $controlValue = $controlProps['value'];

            if ($controlProps['encrypt'] ?? false) {
                /** @var Encrypter $encrypter */
                $encrypter = app(Encrypter::class);
                $controlValue = $encrypter->encrypt($controlValue);
            }

            $node->control = (object) [
                'name' => $controlName,
                'id' => $controlProps['id'] ?? null,
                'value' => $controlValue,
                'props' => $controlProps,
            ];
        },
    ],
    'controls' => [
        'hidden' => function ($node) {
            $props = Prop::filterByPrefix($node->props, 'control_');

            return ['props' => $props];
        },
    ],
    'submission' => function ($control, FormSubmissionRequest $submission, FormSubmissionResponse $response) {
        $controlName = $control['name'];
        $controlProps = $control['props'];

        if (!($controlProps['encrypt'] ?? false)) {
            return;
        }

        /** @var Encrypter $encrypter */
        $encrypter = app(Encrypter::class);

        $data = $submission->data();
        $data[$controlName] = $encrypter->decrypt($data[$controlName]) ?: $data[$controlName];
        $submission->setData($data);
    },
    'fields' => [
        'control_value' => [
            'label' => 'Value',
            'description' => 'The field value that will be hidden from the user interface although included in the form submission. For security reasons you might opt to encrypt the value while being exposed in the form.',
            'source' => true
        ],
        'control_encrypt' => [
            'text' => 'Encrypt while exposed',
            'type' => 'checkbox'
        ],
        'control_attrs' => '${yooessentials.form.fields.control_attrs}',
        'control_name' => '${yooessentials.form.fields.control_name}',
        'control_id' => '${yooessentials.form.fields.control_id}',
        'control_id_inherit' => '${yooessentials.form.fields.control_id_inherit}',
        'name' => '${builder.name}',
        'status' => '${builder.status}',
        'source' => '${builder.source}',
        'transform' => '${builder.transform}'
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
                        'control_encrypt'
                    ]
                ],
                [
                    'title' => 'Field',
                    'fields' => [
                        'control_id',
                        'control_id_inherit',
                        'control_attrs'
                    ]
                ],
                '${builder.advanced}'
            ]
        ]
    ],
];
