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

class JoomlaCategoriesQueryType extends JoomlaCategoryQueryType
{
    public const RECORDS_OFFSET = 0;
    public const RECORDS_LIMIT = 20;

    public const NAME = 'categories';
    public const LABEL = 'Categories';
    public const DESCRIPTION = 'List of categories';

    public static function getCacheKey(): string
    {
        return 'joomla-categories-query';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => ['listOf' => $this->source->categoryType->name()],
                    'args' => [
                        'filter_search' => [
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
                            'filter_search' => [
                                'label' => trans('Filter by Term'),
                                'description' => 'Filter categories by a search term.',
                                'source' => true,
                            ],
                            '_page' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Specify the starting category and the maximum number of categories to display per page.',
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

        $filter = Util\Prop::filterByPrefix($args, 'filter_');
        $page = Util\Prop::filterByPrefix($args, 'page_');

        $args = ['filter' => $filter, 'page' => $page] + Arr::filter($args, ['cache']);

        $result = self::resolveFromCache($source, $args, function () use ($source, $args) {
            $categories = $source->api()->categories($args);

            foreach ($categories as &$category) {
                $category = self::resolveCategory($category, $source);
            }

            return $categories;
        });

        return $result;
    }
}
