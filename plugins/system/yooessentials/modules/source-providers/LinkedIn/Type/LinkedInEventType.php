<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\LinkedIn\Type;

use YOOtheme\GraphQL\Type\Definition\ResolveInfo;
use ZOOlanders\YOOessentials\Source\GraphQL\GenericType;

class LinkedInEventType extends GenericType
{
    public const NAME = 'LinkedInEvent';
    public const LABEL = 'Event';

    public function config(): array
    {
        return [
            'fields' => [
                'name' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Name',
                        'description' => 'Name of the event as provided by the creator',
                        'filters' => ['limit'],
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::multiLocaleString',
                    ],
                ],
                'description' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Description',
                        'description' => 'Description of the event as provided by the creator',
                        'filters' => ['limit'],
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::multiLocaleRichText',
                    ],
                ],
                'startsAt' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Start Time',
                        'description' => 'Start time of the event',
                        'filters' => ['date'],
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::datetime',
                    ],
                ],
                'endsAt' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'End Time',
                        'description' => 'End time of the event',
                        'filters' => ['date'],
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::eventEndTime',
                    ],
                ],
                'eventUrl' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Event URL',
                        'description' => 'URL for external events or in-person event information',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::eventUrl',
                    ],
                ],
                'venueDetails' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Venue Details',
                        'description' => 'Additional details about the event venue (for in-person events)',
                        'filters' => ['limit'],
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::venueDetails',
                    ],
                ],
                'discoveryMode' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Discovery Mode',
                        'description' => 'Modes in which an event can be discovered on LinkedIn',
                    ],
                ],
                'backgroundImage' => [
                    'type' => LinkedInPostMediaType::NAME,
                    'metadata' => [
                        'label' => 'Background Image',
                        'description' => 'Background image used in displaying the event',
                    ],
                ],
                'ugcPost' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Associated Post URN',
                        'description' => 'URN of the post associated with this event',
                    ],
                ],
                'organizer' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Organizer URN',
                        'description' => 'Entity responsible for organizing this event',
                    ],
                ],
                'createdAt' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Created At',
                        'filters' => ['date'],
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::createdAt',
                    ],
                ],
                'lastModifiedAt' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Last Modified At',
                        'filters' => ['date'],
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::lastModifiedAt',
                    ],
                ],
                'id' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'ID',
                        'description' => 'Unique Identifier of the event',
                    ],
                ],
                'vanityName' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Vanity Name',
                        'description' => 'Vanity name (unique across events) for the event',
                    ],
                ],
            ],

            'metadata' => [
                'type' => true,
                'label' => $this->label(),
            ],
        ];
    }

    public static function datetime(array $event, $args = [], $context = '', ?ResolveInfo $info = null): ?string
    {
        $datetime = $event[$info->fieldName] ?? null;

        if ($datetime) {
            return (string) (int) ($datetime / 1000);
        }

        return null;
    }

    public static function createdAt(array $event): ?string
    {
        $created = $event['created']['time'] ?? null;

        if ($created) {
            return (string) (int) ($created / 1000);
        }

        return null;
    }

    public static function lastModifiedAt(array $event): ?string
    {
        $modified = $event['lastModified']['time'] ?? null;

        if ($modified) {
            return (string) (int) ($modified / 1000);
        }

        return null;
    }

    public static function multiLocaleString(array $event, $args = [], $context = '', ?ResolveInfo $info = null): ?string
    {
        $field = $event[$info->fieldName] ?? null;

        if ($field && isset($field['localized'])) {
            return reset($field['localized']) ?: null;
        }

        return null;
    }

    public static function multiLocaleRichText(array $event, $args = [], $context = '', ?ResolveInfo $info = null): ?string
    {
        $field = $event[$info->fieldName] ?? null;

        if ($field && isset($field['localized'])) {
            return reset($field['localized'])['rawText'] ?: null;
        }

        return null;
    }

    public static function eventEndTime(array $event): ?string
    {
        // For online events
        if (isset($event['type']['online']['format'])) {
            $format = $event['type']['online']['format'];

            $endsAt = $format['liveVideo']['endsAt']
                ?? $format['liveAudio']['endsAt']
                ?? $format['external']['endsAt']
                ?? null;

            if ($endsAt) {
                return (string) (int) ($endsAt / 1000);
            }
        }

        // For in-person events
        if (isset($event['type']['inPerson']['endsAt'])) {
            return (string) (int) ($event['type']['inPerson']['endsAt'] / 1000);
        }

        return null;
    }

    public static function eventUrl(array $event): ?string
    {
        // For external online events
        if (isset($event['type']['online']['format']['external']['url'])) {
            return $event['type']['online']['format']['external']['url'];
        }

        // For in-person events
        if (isset($event['type']['inPerson']['url'])) {
            return $event['type']['inPerson']['url'];
        }

        return null;
    }

    public static function venueDetails(array $event): ?string
    {
        $venueDetails = $event['type']['inPerson']['venueDetails'] ?? null;

        if ($venueDetails && isset($venueDetails['localized'])) {
            // Return first available locale
            return reset($venueDetails['localized']) ?: null;
        }

        return null;
    }
}
