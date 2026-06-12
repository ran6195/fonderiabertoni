<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\GooglePlaces\Type;

use ZOOlanders\YOOessentials\Source\GraphQL\GenericType;

class GooglePlaceType extends GenericType
{
    public const NAME = 'GooglePlace';
    public const LABEL = 'Place';

    public function config(): array
    {
        return [
            'metadata' => [
                'type' => true,
                'label' => $this->label(),
            ],
            'fields' => [
                'displayName' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Name',
                        'filters' => ['limit'],
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveLocalizedText',
                    ],
                ],
                'shortFormattedAddress' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Short Address (Formatted)',
                    ],
                ],
                'formattedAddress' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Address (Formatted)',
                    ],
                ],
                'coordinates' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Coordinates',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveCoordinates',
                    ],
                ],
                'latitude' => [
                    'type' => 'Float',
                    'metadata' => [
                        'label' => 'Coordinates (Latitude)',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveLatitude',
                    ],
                ],
                'longitude' => [
                    'type' => 'Float',
                    'metadata' => [
                        'label' => 'Coordinates (Longitude)',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveLongitude',
                    ],
                ],
                'nationalPhoneNumber' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Phone Number',
                    ],
                ],
                'internationalPhoneNumber' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'International Phone Number',
                    ],
                ],
                'rating' => [
                    'type' => 'Float',
                    'metadata' => [
                        'label' => 'Rating',
                    ],
                ],
                'websiteUri' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Website (URI)',
                    ],
                ],
                'googleMapsUri' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Google Maps (URI)',
                    ],
                ],
                'regularOpeningHours' => [
                    'type' => GooglePlaceOpeningHours::NAME,
                    'metadata' => [
                        'label' => 'Regular Opening Hours',
                    ],
                ],
                'currentOpeningHours' => [
                    'type' => GooglePlaceOpeningHours::NAME,
                    'metadata' => [
                        'label' => 'Current Opening Hours',
                    ],
                ],
                'reviews' => [
                    'type' => ['listOf' => GooglePlaceReviewType::NAME],
                    'metadata' => [
                        'label' => 'Reviews (5 latest)',
                    ],
                ],
                'photos' => [
                    'type' => ['listOf' => GooglePlacePhotoType::NAME],
                    'metadata' => [
                        'label' => 'Photos',
                    ],
                ],
                'name' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Resource Name',
                    ],
                ],
                'id' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Resource ID',
                    ],
                ],
            ],
        ];
    }

    public static function resolveCoordinates(array $location): string
    {
        return self::resolveLatitude($location) . ',' . self::resolveLongitude($location);
    }

    public static function resolveLatitude(array $location): ?float
    {
        return $location['location']['latitude'] ?? null;
    }

    public static function resolveLongitude(array $location): ?float
    {
        return $location['location']['longitude'] ?? null;
    }

    public static function resolveLocalizedText(array $location, array $args, $root, $info): ?string
    {
        return $location[$info->fieldName]['text'] ?? null;
    }
}
