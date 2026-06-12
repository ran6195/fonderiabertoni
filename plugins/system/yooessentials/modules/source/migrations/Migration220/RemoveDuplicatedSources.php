<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Migration\Migration220;

use YOOtheme\Arr;
use ZOOlanders\YOOessentials\Migration\AbstractMigration;
use ZOOlanders\YOOessentials\Util;
use ZOOlanders\YOOessentials\Migration\MigrationInterface;

// Remove duplicated sources
class RemoveDuplicatedSources extends AbstractMigration implements MigrationInterface
{
    public const VERSION = '2.2.5';

    public function migrateConfig(array $config): array
    {
        $entries = Arr::get($config, 'source.sources', []);

        if (empty($entries)) {
            return $config;
        }

        $entries = Util\Arr::removeDuplicates($entries);

        Arr::set($config, 'source.sources', $entries);

        return $config;
    }
}
