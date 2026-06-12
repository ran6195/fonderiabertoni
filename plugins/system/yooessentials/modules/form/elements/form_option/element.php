<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

use function YOOtheme\app;
use YOOtheme\Builder\ElementTransform;

return [
    'name' => 'yooessentials_form_option',
    'title' => 'Option',
    'width' => 500,
    'defaults' => [
        'disabled' => false
    ],
    'templates' => [
        'render' => __DIR__ . '/templates/template.php',
        'content' => __DIR__ . '/templates/content.php'
    ],
    'transforms' => [
        'render' => function ($node) {
            /** @var ElementTransform $transform */
            $transform = app(ElementTransform::class);

            $text = $node->props['text'] ?? '';
            $value = $node->props['value'] ?? '';

            $node->props['value'] = $value;
            $node->props['text'] = empty($text) ? $value : $text;

            $transform->customAttributes($node);

            return true;
        },
    ],
    'fields' => [
        'value' => [
            'label' => 'Value',
            'description' => 'The option value. It must be set and unique among its siblings.',
            'source' => true
        ],
        'text' => [
            'label' => 'Text',
            'description' => 'The option text. Defaults to the option value if omitted.',
            'type' => 'editor',
            'source' => true
        ],
        'id' => [
            'label' => 'ID',
            'description' => 'The option ID attribute, only applicable for Checkbox and Radio. Overrides any ID set in the parent element.',
            'source' => true
        ],
        'disabled' => [
            'label' => 'State',
            'description' => 'The option state. A disabled option is unusable and un-clickable.',
            'type' => 'select',
            'options' => [
                'Enabled' => false,
                'Disabled' => true
            ],
            'source' => true
        ],
        'attributes' => '${yooessentials.form.fields.control_attrs}',
        'name' => '${builder.nameItem}',
        'status' => '${builder.statusItem}',
        'source' => '${builder.source}'
    ],
    'fieldset' => [
        'default' => [
            'type' => 'tabs',
            'fields' => [
                [
                    'title' => 'Content',
                    'fields' => [
                        'value',
                        'text',
                        'disabled',
                        'id',
                        'attributes'
                    ]
                ],
                '${builder.advancedItem}'
            ]
        ]
    ],
];
