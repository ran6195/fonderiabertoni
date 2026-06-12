<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\WordPressApi;

return [
    'routes' => [
        ['post', 'yooessentials/source/wordpress/save', WordPressApiSourceController::class . '@presave'],
        ['post', 'yooessentials/source/wordpress/tags', WordPressApiSourceController::class . '@tags'],
        ['post', 'yooessentials/source/wordpress/tags-slugs', WordPressApiSourceController::class . '@tagsSlugs'],
        ['post', 'yooessentials/source/wordpress/posts', WordPressApiSourceController::class . '@posts'],
        ['post', 'yooessentials/source/wordpress/posts-slugs', WordPressApiSourceController::class . '@postsSlugs'],
        ['post', 'yooessentials/source/wordpress/pages', WordPressApiSourceController::class . '@pages'],
        ['post', 'yooessentials/source/wordpress/pages-slugs', WordPressApiSourceController::class . '@pagesSlugs'],
        ['post', 'yooessentials/source/wordpress/users', WordPressApiSourceController::class . '@users'],
        ['post', 'yooessentials/source/wordpress/users-slugs', WordPressApiSourceController::class . '@usersSlugs'],
        ['post', 'yooessentials/source/wordpress/widgets', WordPressApiSourceController::class . '@widgets'],
        ['post', 'yooessentials/source/wordpress/comments', WordPressApiSourceController::class . '@comments'],
        ['post', 'yooessentials/source/wordpress/statuses', WordPressApiSourceController::class . '@statuses'],
        ['post', 'yooessentials/source/wordpress/categories', WordPressApiSourceController::class . '@categories'],
        ['post', 'yooessentials/source/wordpress/categories-slugs', WordPressApiSourceController::class . '@categoriesSlugs'],
    ],

    'yooessentials-sources' => [
        'wordpress-api' => WordPressApiSource::class,
    ],
];
