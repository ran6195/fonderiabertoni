<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\GooglePlaces\Type;

use ZOOlanders\YOOessentials\Source\GraphQL\GenericType;

class GooglePlaceReviewType extends GenericType
{
    public const NAME = 'GooglePlaceReview';
    public const LABEL = 'Review';

    public function config(): array
    {
        return [
            'metadata' => [
                'type' => true,
                'label' => $this->label(),
            ],
            'fields' => [

                'text' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Text',
                        'filters' => ['limit'],
                    ],
                    'extensions' => [
                        'call' => GooglePlaceType::class . '::resolveLocalizedText',
                    ],
                ],
                'originalText' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Original Text',
                        'filters' => ['limit'],
                    ],
                    'extensions' => [
                        'call' => GooglePlaceType::class . '::resolveLocalizedText',
                    ],
                ],
                'rating' => [
                    'type' => 'Float',
                    'metadata' => [
                        'label' => 'Rating',
                    ],
                ],
                'publishTime' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Published At',
                        'filters' => ['date'],
                    ],
                ],
                'relativePublishTimeDescription' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Publish Time (relative)',
                        'filters' => ['limit'],
                    ],
                ],
                'googleMapsUri' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Link',
                    ],
                ],
                'authorAttribution' => [
                    'type' => GooglePlaceAuthorType::NAME,
                    'metadata' => [
                        'label' => 'Author',
                    ],
                ],
                'name' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Resource Name',
                    ],
                ],
            ],
        ];
    }
}
