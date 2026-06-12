<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\GooglePlaces\Type;

use ZOOlanders\YOOessentials\Source\GraphQL\GenericType;

class GooglePlaceOpeningHours extends GenericType
{
    public const NAME = 'GooglePlaceOpeningHours';
    public const LABEL = 'Opening Hours';

    public function config(): array
    {
        return [
            'metadata' => [
                'type' => true,
                'label' => $this->label(),
            ],
            'fields' => [
                'weekdayDescriptions' => [
                    'type' => ['listOf' => 'String'],
                    'metadata' => [
                        'label' => 'Weekday Descriptions',
                    ],
                ],
                'nextCloseTime' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => 'Closes At',
                        'filters' => ['date'],
                    ],
                ],
                'openNow' => [
                    'type' => 'Boolean',
                    'metadata' => [
                        'label' => 'Is Open'
                    ],
                ],
            ]
        ];
    }
}
