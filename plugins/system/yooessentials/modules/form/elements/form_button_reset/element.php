<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

return [
    'name' => 'yooessentials_form_button_reset',
    'title' => 'Reset',
    'icon' => '${url:~yooessentials_url/modules/form/elements/form_button/icon.svg}',
    'iconSmall' => '${url:~yooessentials_url/modules/form/elements/form_button/icon.svg}',
    'width' => 500,
    'defaults' => [
        'button_style' => 'default',
        'icon_align' => 'left'
    ],
    'placeholder' => [
        'props' => [
            'content' => 'Reset',
            'icon' => ''
        ]
    ],
    'templates' => [
        'render' => __DIR__ . '/templates/template.php',
        'content' => __DIR__ . '/templates/content.php'
    ],
    'transforms' => [
        'render' => function ($node) {
            // Don't render element if content fields are empty
            $node->props['content'];
        },
    ],
    'fields' => [
        'content' => [
            'label' => 'Content',
            'source' => true
        ],
        'icon' => [
            'label' => 'Icon',
            'description' => 'Pick an optional icon.',
            'type' => 'icon',
            'source' => true
        ],
        'icon_align' => [
            'label' => 'Icon Alignment',
            'description' => 'Choose the icon position.',
            'type' => 'select',
            'options' => [
                'Left' => 'left',
                'Right' => 'right'
            ],
            'enable' => 'icon'
        ],
        'button_style' => [
            'label' => 'Style',
            'description' => 'Set the button style.',
            'type' => 'select',
            'options' => [
                'Default' => 'default',
                'Primary' => 'primary',
                'Secondary' => 'secondary',
                'Danger' => 'danger',
                'Text' => 'text',
                'Link' => '',
                'Link Muted' => 'link-muted',
                'Link Text' => 'link-text'
            ]
        ],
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
                        'content',
                        'button_style',
                        'icon',
                        'icon_align'
                    ]
                ],
                '${builder.advancedItem}'
            ]
        ]
    ]
];
