<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Storage;

use ZOOlanders\YOOessentials\Migration;

return [
    'routes' => [['post', StorageAdapterController::PRESAVE_ENDPOINT, StorageAdapterController::class . '@presave']],

    'events' => [
        'customizer.init' => [
            Listener\LoadCustomizerData::class => ['@handle', 10],
        ],

        'yooessentials.config.load' => [
            Listener\RegisterStorages::class => ['@handle'],
        ],
    ],

    'loaders' => [
        'yooessentials-storages' => new StorageAdapterLoader(),
    ],

    'services' => [
        StorageService::class => '',
    ],

    'yooessentials-migrations' => [
        Migration\Migration220\RemoveDuplicatedStorages::class
    ],
];
