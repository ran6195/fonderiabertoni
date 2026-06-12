<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source;

use ZOOlanders\YOOessentials\Migration;

return [
    'routes' => [
        ['post', SourceController::REBUILD_SCHEMA_URL, SourceController::class . '@rebuildSchema'],
    ],

    'events' => [
        'source.init' => [
            Listener\RegisterSources::class => ['@handle', 60],
            // Listener\PrintSourceSchema::class => ['@handle', -90], // prints all
            // Listener\PrintSourceSchema::class => ['@handle', 60], // prints only essentials
        ],

        'customizer.init' => [
            Listener\LoadCustomizerData::class => ['@handle', 10],
        ],

        'yooessentials.config.load' => [
            Listener\ValidateSources::class => ['@load'],
        ],
    ],

    'loaders' => [
        'yooessentials-sources' => new SourceLoader(),
    ],

    'services' => [
        SourceService::class => '',
    ],

    'yooessentials-migrations' => [
        Migration\Migration160\MigrateSources::class,
        Migration\Migration160\CleanupCorruptedSources::class,
        Migration\Migration180\MigrateSourceProviders::class,
        Migration\Migration210\MigrateDatabaseSourceConnections::class,
        Migration\Migration220\RemoveDuplicatedSources::class,
        Migration\Migration220\RenameInstagramSource::class,
        Migration\Migration230\RemoveSourceFiltersMetadata::class,
        Migration\Migration230\RenameSourceProviders::class,
        Migration\Migration230\RenameSourceQueries::class,
        Migration\Migration300\RenameYouTubeSources::class,
        Migration\Migration300\RenameLinkedInPostField::class,
    ],
];
