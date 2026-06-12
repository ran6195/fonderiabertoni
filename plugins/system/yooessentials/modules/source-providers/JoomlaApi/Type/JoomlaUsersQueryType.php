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

class JoomlaUsersQueryType extends JoomlaUserQueryType
{
    public const RECORDS_OFFSET = 0;
    public const RECORDS_LIMIT = 20;

    public const NAME = 'users';
    public const LABEL = 'Users';
    public const DESCRIPTION = 'List of users';

    public static function getCacheKey(): string
    {
        return 'joomla-users-query';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => ['listOf' => $this->source->userType->name()],
                    'args' => [
                        'filter_state' => [
                            'type' => 'Int',
                        ],
                        'filter_active' => [
                            'type' => 'Int',
                        ],
                        'filter_groupid' => [
                            'type' => ['listOf' => 'String'],
                        ],
                        'filter_search' => [
                            'type' => 'String',
                        ],
                        'filter_registrationDateStart' => [
                            'type' => 'String',
                        ],
                        'filter_registrationDateEnd' => [
                            'type' => 'String',
                        ],
                        'filter_lastVisitDateStart' => [
                            'type' => 'String',
                        ],
                        'filter_lastVisitDateEnd' => [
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
                                'description' => 'Filter users by their account state.',
                                'type' => 'yooessentials-select-dropdown',
                                'source' => true,
                                'clearable' => true,
                                'options' => [
                                    trans('Enabled') => 1,
                                    trans('Disabled') => 0,
                                    trans('Trashed') => -2,
                                ],
                            ],
                            'filter_active' => [
                                'label' => trans('Filter by Activation'),
                                'description' => 'Filter users by their activation status.',
                                'type' => 'yooessentials-select-dropdown',
                                'source' => true,
                                'clearable' => true,
                                'options' => [
                                    trans('Activated') => 0,
                                    trans('Unactivated') => 1,
                                ],
                            ],
                            'filter_groupid' => [
                                'label' => trans('Filter by Group'),
                                'description' => 'Filter users assigned a specific group.',
                                'type' => 'yooessentials-select-dropdown-async',
                                'endpoint' => 'yooessentials/source/joomla/users/groups',
                                'source' => true,
                                'multi' => true,
                                'clearable' => true,
                                'params' => [
                                    'source_id' => $this->source->id(),
                                ],
                            ],
                            'filter_search' => [
                                'label' => trans('Filter by Term'),
                                'description' => 'Filter users by a search term (name, username, or email).',
                                'source' => true,
                            ],
                            '_filter_registration' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Filter users registered within a date range. Use RFC3339 format, eg <code>2024-01-01T00:00:00+00:00</code>.',
                                'fields' => [
                                    'filter_registrationDateStart' => [
                                        'label' => trans('Registered After'),
                                        'source' => true,
                                    ],
                                    'filter_registrationDateEnd' => [
                                        'label' => trans('Registered Before'),
                                        'source' => true,
                                    ],
                                ],
                            ],
                            '_filter_lastvisit' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Filter users who last visited within a date range. Use RFC3339 format, eg <code>2024-01-01T00:00:00+00:00</code>.',
                                'fields' => [
                                    'filter_lastVisitDateStart' => [
                                        'label' => trans('Last Visit After'),
                                        'source' => true,
                                    ],
                                    'filter_lastVisitDateEnd' => [
                                        'label' => trans('Last Visit Before'),
                                        'source' => true,
                                    ],
                                ],
                            ],
                            '_page' => [
                                'type' => 'grid',
                                'width' => '1-2',
                                'description' => 'Specify the starting user and the maximum number of users to display per page.',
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
            $users = $source->api()->users($args);

            foreach ($users as &$user) {
                $user = self::resolveUser($user, $source);
            }

            return $users;
        });

        return $result;
    }
}
