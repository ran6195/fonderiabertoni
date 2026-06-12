<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Migration\Migration300;

use YOOtheme\Str;
use ZOOlanders\YOOessentials\Migration\Migration230Helper;
use ZOOlanders\YOOessentials\Migration\AbstractMigration;
use ZOOlanders\YOOessentials\Migration\MigrationInterface;

class RenameLinkedInPostField extends AbstractMigration implements MigrationInterface
{
    public const VERSION = '3.0.0-beta.2';

    public function migrateNode(object $node, array $params): void
    {
        Migration230Helper::iterateNodeSources($node, function ($source) use ($node, $params) {
            // only process LinkedIn post/s queries
            if (!$this->isLinkedInQuery($source, $node, $params)) {
                return;
            }

            // rename field contentMedia to contentImage
            if (isset($source->name) && Str::startsWith($source->name, 'contentMedia')) {
                $source->name = str_replace('contentMedia', 'contentImage', $source->name);
            }
        });
    }

    protected function isLinkedInQuery(object $source, object $node, array $params): bool
    {
        $query = $source->query->name ?? '';

        if ($query === '#node') {
            $query = $node->source->query->name ?? '';
        }

        if ($query === '#parent') {
            $parentNode = self::findClosestInheritableNode($node, $params);
            $query = $parentNode->source->query->name ?? '';
        }

        return preg_match('/^linkedin[A-Z0-9]+\.(posts?)$/', $query);
    }

    protected static function findClosestInheritableNode(object $node, array $params): ?object
    {
        foreach ($params['path'] ?? [] as $ancestor) {
            if ($ancestor !== $node && (isset($ancestor->source->query->name) || isset($ancestor->source->data))) {
                return $ancestor;
            }
        }

        return null;
    }
}
