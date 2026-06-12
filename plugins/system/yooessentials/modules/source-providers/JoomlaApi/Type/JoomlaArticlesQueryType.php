<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\JoomlaApi\Type;

use function YOOtheme\trans;
use YOOtheme\Arr;
use ZOOlanders\YOOessentials\Source\Provider\JoomlaApi\JoomlaApiSource;
use ZOOlanders\YOOessentials\Util;

class JoomlaArticlesQueryType extends JoomlaArticleQueryType
{
    public const RECORDS_OFFSET = 0;
    public const RECORDS_LIMIT = 20;

    public const NAME = 'articles';
    public const LABEL = 'Articles';
    public const DESCRIPTION = 'List of articles';

    public static function getCacheKey(): string
    {
        return 'joomla-articles-query';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => ['listOf' => $this->source->articleType->name()],
                    'args' => [
                        'filter_state' => [
                            'type' => 'Int',
                        ],
                        'filter_category' => [
                            'type' => ['listOf' => 'String'],
                        ],
                        'filter_tag' => [
                            'type' => ['listOf' => 'String'],
                        ],
                        'filter_author' => [
                            'type' => ['listOf' => 'String'],
                        ],
                        'filter_search' => [
                            'type' => 'String',
                        ],
                        'filter_search_field' => [
                            'type' => 'String',
                        ],
                        'filter_language' => [
                            'type' => 'String',
                        ],
                        'filter_featured' => [
                            'type' => 'Int',
                        ],
                        'filter_modified_start' => [
                            'type' => 'String',
                        ],
                        'filter_modified_end' => [
                            'type' => 'String',
                        ],
                        'list_ordering' => [
                            'type' => 'String',
                        ],
                        'list_direction' => [
                            'type' => 'String',
                        ],
                        'page_offset' => [
                            'type' => 'Int',
                        ],
                        'page_limit' => [
                            'type' => 'Int',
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
                            'filter_state' => [
                                'label' => trans('Filter by State'),
                                'description' => 'Filter articles assigned a specific state.',
                                'type' => 'yooessentials-select-dropdown',
                                'source' => true,
                                'clearable' => true,
                                'options' => [
                                    trans('Published') => 1,
                                    trans('Unpublished') => 0,
                                    trans('Trashed') => -2,
                                    trans('Archived') => 2,
                                ],
                            ],
                            'filter_featured' => [
                                'label' => trans('Filter by Featured'),
                                'description' => 'Filter articles by their featured status.',
                                'type' => 'yooessentials-select-dropdown',
                                'source' => true,
                                'clearable' => true,
                                'options' => [
                                    trans('Featured') => 1,
                                    trans('Not Featured') => 0,
                                ],
                            ],
                            'filter_category' => [
                                'label' => trans('Filter by Category'),
                                'description' => 'Filter articles assigned a specific category.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/joomla/categories',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'filter_tag' => [
                                'label' => trans('Filter by Tag'),
                                'description' => 'Filter articles assigned a specific tag.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/joomla/tags',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'filter_author' => [
                                'label' => trans('Filter by Author'),
                                'description' => 'Filter articles assigned a specific author.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/joomla/users',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'filter_language' => [
                                'label' => trans('Filter by Language'),
                                'description' => 'Filter articles by language, eg <code>en-GB</code>.',
                                'source' => true,
                            ],
                            '_filter_modified' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Filter articles modified within a date range. Use ISO 8601 format, eg <code>2024-01-01</code>.',
                                'fields' => [
                                    'filter_modified_start' => [
                                        'label' => trans('Modified After'),
                                        'source' => true,
                                    ],
                                    'filter_modified_end' => [
                                        'label' => trans('Before'),
                                        'source' => true,
                                    ],
                                ],
                            ],
                            '_filter_search' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Filter by a custom string term. Matches partial terms in the article general fields. Optionally, specify a field to search within.',
                                'fields' => [
                                    'filter_search' => [
                                        'label' => trans('Filter by Term'),
                                        'source' => true,
                                    ],
                                    'filter_search_field' => [
                                        'label' => trans('Field'),
                                    ],
                                ]
                            ],
                            '_page' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Specify the starting article and the maximum number of articles to display per page.',
                                'fields' => [
                                    'page_offset' => [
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
                                    'page_limit' => [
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
                            '_list' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Specify the field to sort by and the direction, ascending or descending.',
                                'fields' => [
                                    'list_ordering' => [
                                        'label' => trans('Order By'),
                                        'type' => 'select',
                                        'default' => 'id',
                                        'options' => [
                                            trans('ID') => 'id',
                                            trans('Title') => 'title',
                                            trans('Alias') => 'alias',
                                            trans('Created') => 'created',
                                            trans('Modified') => 'modified',
                                            trans('Published') => 'published',
                                        ],
                                    ],
                                    'list_direction' => [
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
        /** @var JoomlaApiSource */
        $source = self::loadSource($args, JoomlaApiSource::class);

        if (!$source) {
            return [];
        }

        $list = Util\Prop::filterByPrefix($args, 'list_');
        $filter = Util\Prop::filterByPrefix($args, 'filter_');
        $page = Util\Prop::filterByPrefix($args, 'page_');

        $args = ['list' => $list, 'filter' => $filter, 'page' => $page] + Arr::filter($args, ['cache']);

        $result = self::resolveFromCache($source, $args, function () use ($source, $args) {
            $articles = $source->api()->articles($args);

            foreach ($articles as &$article) {
                $article = self::resolveArticle($article, $source);
            }

            return $articles;
        });

        return $result;
    }
}
