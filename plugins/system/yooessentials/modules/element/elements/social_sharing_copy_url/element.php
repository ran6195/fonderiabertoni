<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace YOOtheme;

use YOOtheme\Builder\ElementTransform;

return [
    'name' => 'yooessentials_social_sharing_copy_url',
    'title' => 'Copy URL',
    'iconSmall' => '${url:~yooessentials_url/modules/element/elements/social_sharing_copy_url/icon.svg}',
    'width' => 500,
    'templates' => [
        'render' => __DIR__ . '/templates/template.php',
        'content' => __DIR__ . '/templates/content.php'
    ],
    'transforms' => [
        'render' => function ($node, array $params) {
            /** @var View $view */
            $view = app(View::class);

            /** @var ElementTransform $transform */
            $transform = new ElementTransform($view);

            // set attributes
            $node->attrs += [
                'id' => $node->props['id'] ?? null,
                'class' => !empty($node->props['class']) ? [$node->props['class']] : [],
            ];

            // apply attributes transforms
            $transform->customAttributes($node);

            return true;
        },
    ],
    'fields' => [
        'link_title' => [
            'label' => 'Title',
            'description' => 'A title for the link.',
            'source' => true,
        ],
        'link_url' => [
            'label' => 'URL',
            'description' => 'The URL for the link. Fallbacks to the current page URL if left empty.',
            'source' => true,
        ],
        'link_message' => [
            'label' => 'Message',
            'description' => 'A message to notify after clicking this item. Keep empty to show no message.',
            'source' => true
        ],
        'link_aria_label' => [
            'label' => 'Link ARIA Label',
            'description' => 'Set a different link ARIA label for this item.',
            'source' => true
        ],
        'icon' => [
            'label' => 'Icon',
            'description' => 'Choose an icon from the icon library.',
            'type' => 'icon',
            'source' => true,
            'enable' => '!image'
        ],
        'image' => [
            'label' => 'Image',
            'description' => 'Pick an alternative SVG image from the media manager.',
            'type' => 'image',
            'source' => true,
            'enable' => '!icon'
        ],
        'name' => '${builder.nameItem}',
        'status' => '${builder.status}',
        'id' => '${builder.id}',
        'class' => '${builder.cls}',
        'attributes' => '${builder.attrs}',
        'source' => '${builder.source}'
    ],
    'fieldset' => [
        'default' => [
            'type' => 'tabs',
            'fields' => [
                [
                    'title' => 'Content',
                    'fields' => ['link_title', 'link_url', 'link_message', 'link_aria_label', 'icon', 'image']
                ],
                '${builder.advanced}'
            ]
        ]
    ]
];
