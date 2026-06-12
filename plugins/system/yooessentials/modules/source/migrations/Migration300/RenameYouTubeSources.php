<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Migration\Migration300;

use function YOOtheme\app;
use YOOtheme\Str;
use YOOtheme\Arr;
use ZOOlanders\YOOessentials\Config\Config;
use ZOOlanders\YOOessentials\Migration\Migration230Helper;
use ZOOlanders\YOOessentials\Migration\AbstractMigration;
use ZOOlanders\YOOessentials\Migration\MigrationInterface;
use ZOOlanders\YOOessentials\Util;

class RenameYouTubeSources extends AbstractMigration implements MigrationInterface
{
    public const VERSION = '3.0.0-beta.1';

    public function migrateConfig(array $config): array
    {
        $sources = Arr::get($config, 'source.sources', []);

        Util\Config::iterateGlobalQueries($config, function (&$query) use ($sources) {
            self::migrateQuery($query, $sources);
        });

        Util\Config::iterate($config, 'source.sources', function (&$source) {
            $provider = $source['provider'] ?? '';

            if ($provider === 'youtube-channel') {
                $source['provider'] = 'youtube-my-channel';
            }

            if ($provider === 'youtube-playlist') {
                $source['provider'] = 'youtube-my-playlist';
            }
        });

        return $config;
    }

    public function migrateNode(object $node, array $params): void
    {
        $sources = app(Config::class)->get('source.sources', []);

        Migration230Helper::iterateNodeSources($node, function ($source) use ($sources) {
            if (isset($source->query)) {
                self::migrateQuery($source->query, $sources);
            }
        });
    }

    protected static function migrateQuery(object $query, array $sources)
    {
        if (!isset($query->name) || !Str::startsWith($query->name, 'youtube')) {
            return;
        }

        $query->name = str_replace('youtubeChannel', 'youtubeMyChannel', $query->name);
        $query->name = str_replace('youtubePlaylist', 'youtubeMyPlaylist', $query->name);
    }
}
