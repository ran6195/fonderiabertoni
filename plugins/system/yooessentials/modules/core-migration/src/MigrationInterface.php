<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Migration;

interface MigrationInterface
{
    public function migrateConfig(array $config): array;

    public function migrateNode(object $node, array $params): void;

    public function version(): string;

    public function type(): ?string;
}
