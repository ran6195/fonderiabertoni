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

// Remove duplicated queries
class RemoveDuplicatedDynamicQueries extends AbstractMigration implements MigrationInterface
{
    public const VERSION = '2.2.20';

    public function migrateConfig(array $config): array
    {
        $entries = Arr::get($config, 'dynamic.queries', []);

        if (empty($entries)) {
            return $config;
        }

        $entries = Util\Arr::removeDuplicates($entries);

        Arr::set($config, 'dynamic.queries', $entries);

        return $config;
    }
}
