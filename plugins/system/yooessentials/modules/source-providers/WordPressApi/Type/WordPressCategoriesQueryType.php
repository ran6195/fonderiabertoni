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

class WordPressCategoriesQueryType extends WordPressCategoryQueryType
{
    public const RECORDS_OFFSET = 0;
    public const RECORDS_LIMIT = 20;

    public const NAME = 'categories';
    public const LABEL = 'Categories';
    public const DESCRIPTION = 'List of categories';

    public static function getCacheKey(): string
    {
        return 'wordpress-categories-query';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => ['listOf' => $this->source->categoryType->name()],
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
                        'order' => [
                            'type' => 'String',
                        ],
                        'orderby' => [
                            'type' => 'String',
                        ],
                        'hide_empty' => [
                            'type' => 'Boolean',
                        ],
                        'parent' => [
                            'type' => 'Int',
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
                                'description' => 'Filter categories by slug.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/categories-slugs',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ]
                            ],
                            'parent' => [
                                'label' => trans('Filter by Parent'),
                                'description' => 'Filter categories assigned to a specific parent.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/categories',
                                'source' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'post' => [
                                'label' => trans('Filter by Post'),
                                'description' => 'Filter categories assigned to a specific post.',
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
                                'text' => 'Exclude categories assigned to no post',
                            ],
                            'include' => [
                                'label' => trans('Filter by ID'),
                                'description' => 'Include only these categories in the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/categories',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'exclude' => [
                                'label' => trans('Filter out by ID'),
                                'description' => 'Exclude these categories from the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/categories',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'search' => [
                                'label' => trans('Filter by Term'),
                                'description' => 'Filter by a custom string term. Matches partial terms from category name and slug columns.',
                                'source' => true,
                            ],
                            '_offset_limit' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Specify the page number and the maximum number of categories to display per page.',
                                'fields' => [
                                    'page' => [
                                        'label' => trans('Page'),
                                        'type' => 'yooessentials-number',
                                        'source' => true,
                                        'default' => 1,
                                        'attrs' => [
                                            'min' => 1,
                                            'placeholder' => 1,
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
            return $source->api()->list('categories', $args);
        });

        return $result;
    }
}
