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

class WordPressPagesQueryType extends WordPressPageQueryType
{
    public const RECORDS_OFFSET = 0;
    public const RECORDS_LIMIT = 20;

    public const NAME = 'pages';
    public const LABEL = 'Pages';
    public const DESCRIPTION = 'List of pages';

    public static function getCacheKey(): string
    {
        return 'wordpress-pages-query';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => ['listOf' => $this->source->pageType->name()],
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
                        'after' => [
                            'type' => 'String',
                        ],
                        'modified_after' => [
                            'type' => 'String',
                        ],
                        'author' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'author_exclude' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'before' => [
                            'type' => 'String',
                        ],
                        'modified_before' => [
                            'type' => 'String',
                        ],
                        'exclude' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'include' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'menu_order' => [
                            'type' => 'Int',
                        ],
                        'offset' => [
                            'type' => 'Int',
                        ],
                        'order' => [
                            'type' => 'String',
                        ],
                        'orderby' => [
                            'type' => 'String',
                        ],
                        'parent' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'parent_exclude' => [
                            'type' => ['listOf' => 'Int'],
                        ],
                        'search_columns' => [
                            'type' => 'String',
                        ],
                        'slug' => [
                            'type' => ['listOf' => 'String'],
                        ],
                        'status' => [
                            'type' => ['listOf' => 'String'],
                        ],
                        'cache' => [
                            'type' => 'Int',
                        ],
                    ],
                    'metadata' => [
                        'group' => 'Essentials',
                        'label' => trans($this->label()),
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
                            'status' => [
                                'label' => trans('Filter by Status'),
                                'description' => 'Filter pages assigned a specific status.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/statuses',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'slug' => [
                                'label' => trans('Filter by Slug'),
                                'description' => 'Filter pages by slug. Enter one or multiple values separated by commas.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/pages-slugs',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'menu_order' => [
                                'label' => trans('Menu Order'),
                                'description' => 'Filter pages by menu_order value.',
                                'source' => true,
                            ],
                            'include' => [
                                'label' => trans('Filter by ID'),
                                'description' => 'Include only these pages in the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/pages',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'exclude' => [
                                'label' => trans('Filter out by ID'),
                                'description' => 'Exclude these pages from the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/pages',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'parent' => [
                                'label' => trans('Filter by Parent'),
                                'description' => 'Include only pages with these parents in the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/pages',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'parent_exclude' => [
                                'label' => trans('Filter Out by Parent'),
                                'description' => 'Exclude pages with these parents from the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/pages',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'author' => [
                                'label' => trans('Filter by Author'),
                                'description' => 'Include only pages by these authors in the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/users',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'author_exclude' => [
                                'label' => trans('Filter Out by Author'),
                                'description' => 'Exclude pages by these authors from the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/users',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            '_search' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Filter by a custom string term. Matches partial terms in the post title, excerpt, and content columns. Optionally, specify one or more custom columns, separated by commas, to search within.',
                                'fields' => [
                                    'search' => [
                                        'label' => trans('Filter by Term'),
                                        'source' => true,
                                    ],
                                    'search_columns' => [
                                        'label' => trans('Columns'),
                                        'source' => true,
                                    ],
                                ]
                            ],
                            '_published_between' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Filter posts by published date range using ISO8601 formatted dates.',
                                'fields' => [
                                    'after' => [
                                        'label' => trans('Published After'),
                                        'source' => true,
                                    ],
                                    'before' => [
                                        'label' => trans('Before'),
                                        'source' => true,
                                    ],
                                ],
                            ],
                            '_modified_between' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Filter posts by modified date range using ISO8601 formatted dates.',
                                'fields' => [
                                    'modified_after' => [
                                        'label' => trans('Modified After'),
                                        'source' => true,
                                    ],
                                    'modified_before' => [
                                        'label' => trans('Before'),
                                        'source' => true,
                                    ],
                                ],
                            ],
                            '_offset_limit' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Specify the starting page and the maximum number of pages to display per page.',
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
                                        'default' => 'date',
                                        'options' => [
                                            trans('Title') => 'title',
                                            trans('Slug') => 'slug',
                                            trans('Published') => 'date',
                                            trans('Modified') => 'modified',
                                            trans('Author') => 'author',
                                            trans('Include') => 'include',
                                            trans('Include Slugs') => 'include_slugs',
                                            trans('Parent') => 'parent',
                                            trans('Relevance') => 'relevance',
                                            trans('Menu Order') => 'menu_order',
                                            trans('ID') => 'id',
                                        ],
                                    ],
                                    'order' => [
                                        'label' => trans('Direction'),
                                        'type' => 'select',
                                        'default' => 'desc',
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
            $pages = $source->api()->list('pages', $args);

            foreach ($pages as &$page) {
                $page = self::resolvePageRelations($page, $source);
            }

            return $pages;
        });

        return $result;
    }
}
