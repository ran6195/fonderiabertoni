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

class WordPressUsersQueryType extends WordPressUserQueryType
{
    public const RECORDS_OFFSET = 0;
    public const RECORDS_LIMIT = 20;

    public const NAME = 'users';
    public const LABEL = 'Users';
    public const DESCRIPTION = 'List of users';

    public static function getCacheKey(): string
    {
        return 'wordpress-users-query';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => ['listOf' => $this->source->userType->name()],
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
                        ],
                        'orderby' => [
                            'type' => 'String',
                        ],
                        'slug' => [
                            'type' => ['listOf' => 'String'],
                        ],
                        // 'roles' => [
                        //     'type' => ['listOf' => 'String'],
                        // ],
                        // 'capabilities' => [
                        //     'type' => ['listOf' => 'String'],
                        // ],
                        'is_author' => [
                            'type' => 'Boolean',
                        ],
                        'has_published_posts' => [
                            'type' => 'Boolean',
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
                            'slug' => [
                                'label' => trans('Filter by Slug'),
                                'description' => 'Filter users by slug. Enter one or multiple values separated by commas.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/users-slugs',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ]
                            ],
                            'is_author' => [
                                'type' => 'checkbox',
                                'value' => 'authors',
                                'text' => 'Filter users considered authors',
                            ],
                            'has_published_posts' => [
                                'type' => 'checkbox',
                                'text' => 'Filter users with published posts',
                            ],
                            'include' => [
                                'label' => trans('Filter by ID'),
                                'description' => 'Include only these users in the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/users',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'exclude' => [
                                'label' => trans('Filter out by ID'),
                                'description' => 'Exclude these users from the results.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/wordpress/users',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            // 'roles' => [
                            //     'label' => trans('Filter by Role'),
                            //     'description' => 'Filter users by their role(s). Enter one or multiple values separated by commas.',
                            //     'type' => 'yooessentials-select-dropdown-async',
                            //     'source' => true,
                            //     'multi' => true,
                            // ],
                            // 'capabilities' => [
                            //     'label' => trans('Filter by Capability'),
                            //     'description' => 'Filter users by their capability/ies. Enter one or multiple values separated by commas.',
                            //     'type' => 'yooessentials-select-dropdown-async',
                            //     'source' => true,
                            //     'multi' => true,
                            // ],
                            'search' => [
                                'label' => trans('Filter by Term'),
                                'description' => 'Filter by a custom string term. Matches partial terms from user name, email and display name columns.',
                                'source' => true,
                            ],
                            '_offset_limit' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Specify the starting user and the maximum number of users to display per page.',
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
                                            trans('URL') => 'url',
                                            trans('Email') => 'email',
                                            trans('Registered Date') => 'registered_date',
                                            trans('Include') => 'include',
                                            trans('Include Slugs') => 'include_slugs',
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

        // workaround
        if (!empty($args['is_author'])) {
            $args['who'] = 'authors';
            unset($args['is_author']);
        }

        $result = self::resolveFromCache($source, $args, function () use ($source, $args) {
            $users = $source->api()->list('users', $args);

            // foreach ($users as &$user) {
            //     $user = self::resolveUserRelations($user, $source);
            // }

            return $users;
        });

        return $result;
    }

    // protected static function resolveUserRelations(array $user): array
    // {
    //     return $user;
    // }
}
