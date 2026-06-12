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
    'name' => 'yooessentials_social_sharing_viber',
    'title' => 'Viber',
    'iconSmall' => '${url:~yooessentials_url/modules/element/elements/social_sharing_viber/icon.svg}',
    'width' => 500,
    'templates' => [
        'render' => __DIR__ . '/templates/template.php',
        'content' => __DIR__ . '/templates/content.php'
    ],
    'transforms' => [
        'render' => function ($node, array $params) {
            /** @var Config $config */
            $config = app(Config::class);

            /** @var View $view */
            $view = app(View::class);

            /** @var ElementTransform $transform */
            $transform = new ElementTransform($view);

            /** @var Metadata $metadata */
            $metadata = app(Metadata::class);

            $node->title = $node->props['title'] ?? null;

            if (empty($node->props['icon'])) {
                $iconKey = 'ye--social-sharing-viber';
                $icon = File::getContents(__DIR__ . '/icon.svg');
                $metadata->set(
                    'script:yooessentials-social-sharing-viber',
                    sprintf('UIkit.icon.add(%s)', json_encode([$iconKey => $icon]))
                );

                $node->props['icon'] = $iconKey;
            }

            // set attributes
            $node->attrs += [
                'id' => $node->props['id'] ?? null,
                'class' => !empty($node->props['class']) ? [$node->props['class']] : [],
            ];

            // apply attributes transforms
            $transform->customAttributes($node);

            $url = $node->props['shared_url'] ?? '';
            $text = $node->props['shared_text'] ?? '';

            if (empty($url)) {
                $url = $config->get('req.href');
            }

            if (empty($text)) {
                $text = '{URL}';
            }

            $text = str_replace('{URL}', $url, $text);

            $node->props['shared_text'] = urlencode($text);

            // Don't render element if content fields are empty
            return $node->props['shared_text'] ?? false;
        },
    ],
    'fields' => [
        'shared_url' => [
            'label' => 'Shared URL',
            'description' => 'The URL to share, defaults to the current page.',
            'source' => true
        ],
        'shared_text' => [
            'label' => 'Shared Text',
            'description' => 'An optional text to share alongside the URL. Use <code>{URL}</code> placeholder to reference the sharing url.',
            'source' => true
        ],
        'link_title' => [
            'label' => 'Link Title',
            'description' => 'Optionally set the title for the link.'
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
            'source' => true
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
                    'fields' => ['shared_text', 'link_title', 'link_aria_label', 'icon', 'image']
                ],
                '${builder.advanced}'
            ]
        ]
    ]
];
