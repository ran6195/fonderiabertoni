<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\GooglePlaces\Type;

use ZOOlanders\YOOessentials\Source\GraphQL\GenericType;

class GooglePlacePhotoType extends GenericType
{
    public const NAME = 'GooglePlacePhoto';
    public const LABEL = 'Photo';

    public function config(): array
    {
        return [
            'metadata' => [
                'type' => true,
                'label' => $this->label(),
            ],
            'fields' => [
                'googleMapsUri' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Link',
                        'filters' => ['limit'],
                    ],
                ],
                'authorAttributions' => [
                    'type' => ['listOf' => GooglePlaceAuthorType::NAME],
                    'metadata' => [
                        'label' => 'Authors',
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
