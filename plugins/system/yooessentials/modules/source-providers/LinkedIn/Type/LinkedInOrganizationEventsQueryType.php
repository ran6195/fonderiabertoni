<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\LinkedIn\Type;

use ZOOlanders\YOOessentials\Source\GraphQL\AbstractQueryType;
use ZOOlanders\YOOessentials\Source\Resolver\CachesResolvedSourceData;
use ZOOlanders\YOOessentials\Source\Resolver\LoadsSourceFromArgs;
use ZOOlanders\YOOessentials\Source\Provider\LinkedIn\LinkedInSource;

class LinkedInOrganizationEventsQueryType extends AbstractQueryType
{
    use LoadsSourceFromArgs, CachesResolvedSourceData;

    public const NAME = 'events';
    public const LABEL = 'Events';
    public const DESCRIPTION = 'List of events belonging to an organization';

    public static function getCacheKey(): string
    {
        return 'linkedin-organization-events';
    }

    public function config(): array
    {
        return [
            'fields' => [
                $this->name() => [
                    'type' => [
                        'listOf' => LinkedInEventType::NAME,
                    ],

                    'args' => [
                        'start' => [
                            'type' => 'Int',
                        ],
                        'count' => [
                            'type' => 'Int',
                        ],
                        'excludeCancelled' => [
                            'type' => 'Boolean',
                        ],
                        'timeBasedFilter' => [
                            'type' => 'String',
                        ],
                        'entryCriteria' => [
                            'type' => 'String',
                        ],
                        'sortOrder' => [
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
                            '_filter' => [
                                'description' => 'Filter events by their visibility and time period.',
                                'type' => 'grid',
                                'width' => '1-2',
                                'fields' => [
                                    'entryCriteria' => [
                                        'label' => 'Filter By Visibility',
                                        'type' => 'select',
                                        'default' => '',
                                        'options' => [
                                            'All' => '',
                                            'Public' => 'PUBLIC',
                                            'Gated' => 'GATED',
                                        ],
                                    ],
                                    'timeBasedFilter' => [
                                        'label' => 'Filter By Time',
                                        'type' => 'select',
                                        'default' => '',
                                        'options' => [
                                            'All' => '',
                                            'Upcoming' => 'UPCOMING',
                                            'Ongoing' => 'ONGOING',
                                            'Past' => 'PAST',
                                        ],
                                    ],
                                ],
                            ],
                            'excludeCancelled' => [
                                'type' => 'checkbox',
                                'text' => 'Exclude cancelled events',
                            ],
                            'sortOrder' => [
                                'label' => 'Sort Order',
                                'type' => 'select',
                                'default' => '',
                                'options' => [
                                    'Default' => '',
                                    'Start Time (Ascending)' => 'START_TIME_ASC',
                                    'End Time (Descending)' => 'END_TIME_DESC',
                                ],
                            ],
                            '_pagination' => [
                                'description' => 'Set the start and the number of events per page.',
                                'type' => 'grid',
                                'width' => '1-2',
                                'fields' => [
                                    'start' => [
                                        'label' => 'Start',
                                        'type' => 'yooessentials-number',
                                        'default' => 0,
                                        'modifier' => 1,
                                        'source' => true,
                                        'attrs' => [
                                            'min' => 0,
                                            'placeholder' => 0,
                                        ],
                                    ],
                                    'count' => [
                                        'label' => 'Count',
                                        'type' => 'yooessentials-number',
                                        'default' => 10,
                                        'source' => true,
                                        'attrs' => [
                                            'min' => 1,
                                            'max' => 100,
                                            'placeholder' => 10,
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
        /** @var LinkedInSource */
        $source = self::loadSource($args, LinkedInSource::class);

        $account = $source->config('account');
        $org = $source->config('organization');

        if (!$source || !$account || !$org) {
            return [];
        }

        $events = self::resolveFromCache($source, $args, function () use ($source, $args, $account, $org) {
            return $source->api($account)->eventsByOrganizer($org, $args);
        });

        return $events;
    }
}
