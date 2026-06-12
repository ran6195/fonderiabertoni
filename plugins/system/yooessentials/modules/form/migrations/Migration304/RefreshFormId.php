<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Migration\Migration304;

use ZOOlanders\YOOessentials\Migration\AbstractMigration;
use ZOOlanders\YOOessentials\Migration\MigrationInterface;

class RefreshFormId extends AbstractMigration implements MigrationInterface
{
    public const VERSION = '3.0.4';

    public function version(): string
    {
        return self::VERSION;
    }

    public function migrateNode(object $node, array $params): void
    {
        if ($node->type !== 'yooessentials_form') {
            return;
        }

        $node->formid = $this->generateFormId();
    }

    private function generateFormId(): string
    {
        $chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
        $id = '';

        for ($i = 0; $i < 8; $i++) {
            $id .= $chars[random_int(0, strlen($chars) - 1)];
        }

        return $id;
    }
}
