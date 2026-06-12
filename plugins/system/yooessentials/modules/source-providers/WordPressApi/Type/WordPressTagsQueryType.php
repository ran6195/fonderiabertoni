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

class WordPressTagsQueryType extends WordPressTagQueryType
{
    public const RECORDS_OFFSET = 0;
    public const RECORDS_LIMIT = 20;

    public const NAME = 'tags';
    public const LABEL = 'Tags';
    public const DESCRIPTION = 'List of tags';

    public static function getCacheKey(): string
    {
        return 'wordpress-tags-query';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => ['listOf' => $this->source->tagType->name()],
                    'args' => [
                        'context' => [
                            'type' => 'String',
                        ],
                        'page' => [
                            'type' => 'Int',
                        ],
                        'per_page' => [
                            'type' => 'Int',
                        ],
                        'search' => [
                            'type' => 'String',
                        ],
                        'exclude' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'include' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'offset' => [
                            'type' => 'Int',
                        ],
                        'order' => [
                            'type' => 'String',
                            'default' => 'asc',
                        ],
                        'orderby' => [
                            'type' => 'String',
                            'default' => 'name',
                        ],
                        'hide_empty' => [
                            'type' => 'Boolean',
                        ],
                        'post' => [
                            'type' => 'Int',
                        ],
                        'slug' => [
                            'type' => ['listOf' => 'String'],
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
                            'context' => [
                                'label' => trans('Context'),
                                'description' => 'Scope under which the request is made; determines fields present in response.',
                                'type' => 'yooessentials-select-dropdown',
                                'source' => true,
                                'default' => 'view',
                                'options' => [
                                    trans('View') => 'view',
                                    trans('Embed') => 'embed',
                                    trans('Edit') => 'edit',
                                ],
                            ],
                            'slug' => [
                                'label' => trans('Filter by Slug'),
                                'description' => 'Filter tags by slug.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/tags-slugs',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ]
                            ],
                            'post' => [
                                'label' => trans('Filter by Post'),
                                'description' => 'Filter tags assigned to a specific post.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/posts',
                                'source' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'hide_empty' => [
                                'type' => 'checkbox',
                                'text' => 'Exclude tags assigned to no post',
                            ],
                            'search' => [
                                'label' => trans('Filter by Term'),
                                'description' => 'Filter by a custom string term. Matches partial terms from tag name and slug columns.',
                                'source' => true,
                            ],
                            'include' => [
                                'label' => trans('Filter by ID'),
                                'description' => 'Include only these tags in the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/tags',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'exclude' => [
                                'label' => trans('Filter out by ID'),
                                'description' => 'Exclude these tags from the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/tags',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            '_offset_limit' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Specify the starting tag and the maximum number of tags to display per page.',
                                'fields' => [
                                    'offset' => [
                                        'label' => trans('Start'),
                                        'type' => 'yooessentials-number',
                                        'source' => true,
                                        'modifier' => 1,
                                        'default' => self::RECORDS_OFFSET,
                                        'attrs' => [
                                            'min' => 0,
                                            'placeholder' => self::RECORDS_OFFSET,
                                        ],
                                    ],
                                    'per_page' => [
                                        'label' => trans('Quantity'),
                                        'type' => 'yooessentials-number',
                                        'source' => true,
                                        'default' => self::RECORDS_LIMIT,
                                        'attrs' => [
                                            'min' => 1,
                                            'placeholder' => self::RECORDS_LIMIT,
                                        ],
                                    ],
                                ],
                            ],
                            'page' => [
                                'label' => trans('Page'),
                                'type' => 'yooessentials-number',
                                'description' => 'Specify the page number to display.',
                                'source' => true,
                                'default' => 1,
                                'attrs' => [
                                    'min' => 1,
                                    'placeholder' => 1,
                                ],
                            ],
                            '_order' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Specify the field to sort by and the direction, ascending or descending.',
                                'fields' => [
                                    'orderby' => [
                                        'label' => trans('Order By'),
                                        'type' => 'select',
                                        'default' => 'name',
                                        'options' => [
                                            trans('Name') => 'name',
                                            trans('Slug') => 'slug',
                                            trans('Description') => 'description',
                                            trans('Include') => 'include',
                                            trans('Include Slugs') => 'include_slugs',
                                            trans('Term Group') => 'term_group',
                                            trans('Count') => 'count',
                                            trans('ID') => 'id',
                                        ],
                                    ],
                                    'order' => [
                                        'label' => trans('Direction'),
                                        'type' => 'select',
                                        'default' => 'asc',
                                        'options' => [
                                            trans('Ascending') => 'asc',
                                            trans('Descending') => 'desc',
                                        ],
                                    ],
                                ],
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

        if (!$source) {
            return [];
        }

        $result = self::resolveFromCache($source, $args, function () use ($source, $args) {
            return $source->api()->list('tags', $args);
        });

        return $result;
    }
}
