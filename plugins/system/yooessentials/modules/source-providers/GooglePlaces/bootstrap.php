<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\GooglePlaces;

return [
    'routes' => [
        [
            'post',
            GooglePlacesSourceController::PRESAVE_ENDPOINT,
            GooglePlacesSourceController::class . '@presave'
        ],
        [
            'post',
            GooglePlacesSourceController::SEARCH_ENDPOINT,
            GooglePlacesSourceController::class . '@search',
        ],
    ],

    'yooessentials-sources' => [
        'google-places' => GooglePlacesSource::class,
    ],
];
