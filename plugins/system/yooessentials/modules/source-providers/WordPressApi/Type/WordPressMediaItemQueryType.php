<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\WordPressApi\Type;

use function YOOtheme\trans;
use ZOOlanders\YOOessentials\Source\Provider\WordPressApi\WordPressApiSource;

class WordPressMediaItemQueryType extends WordPressPostQueryType
{
    public const NAME = 'mediaItem';
    public const LABEL = 'Media Item';
    public const DESCRIPTION = 'Single media';

    public static function getCacheKey(): string
    {
        return 'wordpress-media-item-query';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => $this->source->mediaType->name(),
                    'args' => [
                        'id' => [
                            'type' => 'String',
                        ],
                        'slug' => [
                            'type' => 'String',
                        ],
                        'cache' => [
                            'type' => 'Int',
                        ],
                    ],
                    'metadata' => [
                        'group' => 'Essentials',
                        'label' => $this->label(),
                        'description' => $this->description(),
                        'fields' => [
                            'id' => [
                                'label' => trans('ID'),
                                'type' => 'yooessentials-select-dropdown-async',
                                'description' => 'Unique identifier for the media item.',
                                'endpoint' => 'yooessentials/source/wordpress/media',
                                'source' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'slug' => [
                                'label' => trans('Slug'),
                                'description' => 'An alphanumeric identifier for the media item unique to its type.',
                                'source' => true,
                            ],
                            'cache' => $this->cacheField(),
                        ],
                    ],
                    'extensions' => [
                        'call' => [
                            'func' => __CLASS__ . '::resolve',
                            'args' => [
                                'source_id' => $this->source->id(),
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    public static function resolve($root, array $args)
    {
        /** @var WordPressApiSource */
        $source = self::loadSource($args, WordPressApiSource::class);

        $id = $args['id'] ?? null;

        if (!$source || !$id) {
            return [];
        }

        $result = self::resolveFromCache($source, $args, function () use ($source, $id, $args) {
            $media = $source->api()->retrieve('media', $id, $args);

            if ($media) {
                $media = self::resolveMediaRelations($media, $source);
            }

            return $media;
        });

        return $result;
    }

    protected static function resolveMediaRelations(array $media, WordPressApiSource $source): array
    {
        if (isset($media['author'])) {
            $media['author'] = $source->api()->retrieve('users', $media['author']);
        }

        if (isset($media['post']) && $media['post']) {
            $media['post'] = $source->api()->retrieve('posts', $media['post']);
        }

        return $media;
    }
}
