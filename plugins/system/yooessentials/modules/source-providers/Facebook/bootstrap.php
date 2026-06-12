<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\Facebook;

return [
    'routes' => [
        ['post', FacebookController::PRESAVE_ENDPOINT, FacebookController::class . '@presave'],
        ['post', FacebookController::PAGES_ENDPOINT, FacebookController::class . '@pages', ['allowed' => true]],
    ],

    'yooessentials-sources' => [
        'facebook' => FacebookSource::class,
    ],
];
