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

class WordPressPageQueryType extends WordPressPostQueryType
{
    public const NAME = 'page';
    public const LABEL = 'Page';
    public const DESCRIPTION = 'Single page';

    public static function getCacheKey(): string
    {
        return 'wordpress-page-query';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => $this->source->pageType->name(),
                    'args' => [
                        'id' => [
                            'type' => 'String',
                        ],
                        'password' => [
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
                                'description' => 'Unique identifier for the page.',
                                'endpoint' => 'yooessentials/source/wordpress/pages',
                                'source' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'password' => [
                                'label' => trans('Password'),
                                'description' => 'The password for the page if it is password protected.',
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
            $page = $source->api()->retrieve('pages', $id, $args);

            if ($page) {
                $page = self::resolvePageRelations($page, $source);
            }

            return $page;
        });

        return $result;
    }

    protected static function resolvePageRelations(array $page, WordPressApiSource $source): array
    {
        if (isset($page['author'])) {
            $page['author'] = $source->api()->retrieve('users', $page['author']);
        }

        if (isset($page['parent']) && $page['parent'] > 0) {
            $page['parent'] = $source->api()->retrieve('pages', $page['parent']);
        }

        return $page;
    }
}
