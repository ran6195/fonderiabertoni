<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Config;

use function YOOtheme\app;
use ZOOlanders\YOOessentials\Migration;
use ZOOlanders\YOOessentials\Encryption\Encrypter\FileKeyEncrypter;
use ZOOlanders\YOOessentials\Encryption\Encrypter\MultipleEncrypter;
use ZOOlanders\YOOessentials\Encryption\Encrypter\SiteKeyEncrypter;

return [
    'routes' => [
        ['post', ConfigController::CONFIG_SAVE_URL, ConfigController::class . '@save'],
        ['post', ConfigController::CONFIG_IMPORT_URL, ConfigController::class . '@import'],
        ['post', ConfigController::CONFIG_EXPORT_URL, ConfigController::class . '@export'],
    ],

    'events' => [
        'app.request' => [
            ConfigListener::class => ['loadConfigFromRequest', -10],
        ],

        'customizer.init' => [
            ConfigListener::class => ['initCustomizer', 10],
        ],

        'config.save' => [
            ConfigListener::class => 'cleanYooConfig',
        ],
    ],

    'services' => [
        Config::class => '',
        ConfigEncrypter::class => fn () => new MultipleEncrypter([
            app(FileKeyEncrypter::class),
            app(SiteKeyEncrypter::class),
        ]),
    ],

    'yooessentials-migrations' => [
        Migration\Migration160\ExtractConfigFromYooConfig::class,
    ],
];
