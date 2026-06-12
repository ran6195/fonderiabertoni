<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Migration\Migration300;

use ZOOlanders\YOOessentials\Migration\AbstractMigration;
use ZOOlanders\YOOessentials\Migration\MigrationInterface;

class MigrateFormButton extends AbstractMigration implements MigrationInterface
{
    public const VERSION = '3.0.0-beta.6';

    public function migrateNode(object $node, array $params): void
    {
        if ($node->type === 'yooessentials_form_button') {
            foreach ((array) ($node->children ?? []) as $child) {
                if ($child->type === 'yooessentials_form_button_item') {
                    $child->type = 'yooessentials_form_button_submit';
                }
            }
        }
    }
}
