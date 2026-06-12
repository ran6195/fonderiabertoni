<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\Twitter;

return [
    'routes' => [
        ['post', TwitterSourceController::PRESAVE_ENDPOINT, TwitterSourceController::class . '@presave']
    ],

    'yooessentials-sources' => [
        'twitter' => TwitterSource::class,
    ],
];
