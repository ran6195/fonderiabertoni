<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\JoomlaApi;

return [
    'routes' => [
        ['post', 'yooessentials/source/joomla/save', JoomlaApiSourceController::class . '@presave'],
        ['post', 'yooessentials/source/joomla/articles', JoomlaApiSourceController::class . '@articles'],
        ['post', 'yooessentials/source/joomla/tags', JoomlaApiSourceController::class . '@tags'],
        ['post', 'yooessentials/source/joomla/categories', JoomlaApiSourceController::class . '@categories'],
        ['post', 'yooessentials/source/joomla/users', JoomlaApiSourceController::class . '@users'],
        ['post', 'yooessentials/source/joomla/users/groups', JoomlaApiSourceController::class . '@usersGroups'],
    ],

    'yooessentials-sources' => [
        'joomla-api' => JoomlaApiSource::class,
    ],
];
