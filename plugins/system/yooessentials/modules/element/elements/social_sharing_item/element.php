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
    'name' => 'yooessentials_social_sharing_item',
    'title' => 'Network',
    'iconSmall' => '${url:~yooessentials_url/modules/element/elements/social_sharing/images/iconSmall.svg}',
    'width' => 500,
    'templates' => [
        'render' => __DIR__ . '/templates/template.php',
        'content' => __DIR__ . '/templates/content.php'
    ],
    'defaults' => [
        'link_target' => '_blank',
        'link_target_width' => '',
        'link_target_height' => ''
    ],
    'transforms' => [
        'render' => function ($node, array $params) {
            /** @var Config $config */
            $config = app(Config::class);

            /** @var View $view */
            $view = app(View::class);

            /** @var Metadata $metadata */
            $metadata = app(Metadata::class);

            /** @var ElementTransform $transform */
            $transform = new ElementTransform($view);

            $metadata->set('script:yooessentials-social-sharing-network', [
                'src' => '~yooessentials_url/modules/element/elements/social_sharing_item/assets/asset.js',
                'defer' => true,
            ]);

            $networks = [
                'bluesky' => 'https://bsky.app/intent/compose?text={TEXT}%0A{URL}',
                'facebook' => 'https://www.facebook.com/sharer/sharer.php?u={URL}',
                'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?url={URL}',
                'mastodon' => 'https://mastodon.social/share?url={URL}&text={TEXT}',
                'pinterest' => 'http://pinterest.com/pin/create/button/?url={URL}',
                'telegram' => 'https://t.me/share/url?url={URL}&text={TEXT}',
                'whatsapp' => 'https://api.whatsapp.com/send?text={TEXT}',
                'x' => 'https://x.com/intent/post?url={URL}&text={TEXT}',
                'xing' => 'https://www.xing.com/spi/shares/new?url={URL}',
                'custom' => $node->props['custom_link'] ?? '',
            ];

            $url = $node->props['shared_url'] ?? '';
            $text = $node->props['shared_text'] ?? '';
            $network = $node->props['network'] ?? '';
            $networkUrl = $networks[$network] ?? '';

            if (empty($url)) {
                $url = $config->get('req.href');
            }

            if ($network === 'whatsapp' && empty($text)) {
                $text = '{URL}';
            }

            $text = str_replace('{URL}', $url, $text);
            $networkUrl = str_replace('{URL}', urlencode((string) $url), $networkUrl);
            $networkUrl = str_replace('{TEXT}', urlencode($text), $networkUrl);

            $node->props['link'] = $networkUrl;

            if ($node->props['link_target'] === 'popup') {
                $node->popup = json_encode([
                    'width' => $node->props['link_target_width'] ?: 600,
                    'height' => $node->props['link_target_height'] ?: 600,
                ]);
            }

            // set attributes
            $node->attrs += [
                'id' => $node->props['id'] ?? null,
                'class' => !empty($node->props['class']) ? [$node->props['class']] : [],
            ];

            // apply attributes transforms
            $transform->customAttributes($node);

            // Don't render element if content fields are empty
            return $node->props['link'];
        },
    ],
    'fields' => [
        'network' => [
            'label' => 'Share To',
            'type' => 'select',
            'default' => 'x',
            'options' => [
                'Bluesky' => 'bluesky',
                'Facebook' => 'facebook',
                'LinkedIn' => 'linkedin',
                'Mastodon' => 'mastodon',
                'Pinterest' => 'pinterest',
                'Telegram' => 'telegram',
                'WhatsApp' => 'whatsapp',
                'X' => 'x',
                'Xing' => 'xing',
                'Custom' => 'custom'
            ]
        ],
        'custom_link' => [
            'label' => 'Share To Link',
            'attrs' => [
                'placeholder' => 'http://mysharer.com/?url={URL}&text={TEXT}'
            ],
            'description' => 'Set a custom share link with <code>{URL}</code> and <code>{TEXT}</code> as Shared URL and Text placeholders.',
            'show' => 'network === \'custom\''
        ],
        'shared_url' => [
            'label' => 'Shared URL',
            'description' => 'The URL to share, defaults to the current page.',
            'source' => true
        ],
        'shared_text' => [
            'label' => 'Shared Text',
            'description' => 'An optional text to share alongside the URL. Use <code>{URL}</code> placeholder to reference the sharing url.',
            'show' => 'network.match(/x|telegram|whatsapp|bluesky|custom/)',
            'source' => true
        ],
        'link_title' => [
            'label' => 'Link Title',
            'description' => 'An optional title for the link.',
            'source' => true
        ],
        'link_target' => [
            'label' => 'Link Target',
            'description' => 'Set the target window for the sharing links to open.',
            'type' => 'select',
            'options' => [
                'New Window' => '_blank',
                'Same Window' => '_self',
                'PopUp Window' => 'popup'
            ]
        ],
        'link_target_width' => [
            'label' => 'Width',
            'attrs' => [
                'placeholder' => 600
            ]
        ],
        'link_target_height' => [
            'label' => 'Height',
            'attrs' => [
                'placeholder' => 600
            ]
        ],
        'link_aria_label' => [
            'label' => 'Link ARIA Label',
            'description' => 'Set a different link ARIA label for this item.',
            'source' => true
        ],
        'icon' => [
            'label' => 'Icon',
            'description' => 'Leave empty for the default icon or pick a custom one from the icon library.',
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
        'attributes' => '${builder.attrs}'
    ],
    'fieldset' => [
        'default' => [
            'type' => 'tabs',
            'fields' => [
                [
                    'title' => 'Content',
                    'fields' => [
                        'network',
                        'custom_link',
                        'shared_url',
                        'shared_text',
                        'link_title',
                        'link_target',
                        [
                            'description' => 'The target window specifications.',
                            'name' => '_link_target',
                            'type' => 'grid',
                            'width' => '1-2',
                            'fields' => ['link_target_width', 'link_target_height'],
                            'show' => 'link_target === \'popup\''
                        ],
                        'link_aria_label',
                        'icon',
                        'image'
                    ]
                ],
                '${builder.advanced}'
            ]
        ]
    ]
];
