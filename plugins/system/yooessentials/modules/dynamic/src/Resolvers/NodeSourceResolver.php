<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Dynamic\Resolvers;

use YOOtheme\Arr;
use ZOOlanders\YOOessentials\Dynamic\SourceResolverAbstract;

class NodeSourceResolver extends SourceResolverAbstract
{
    public const NODE = '#node';

    public function preload(object $source, object $node, array $params): void
    {
        if (self::isNodeInheriting($source, $node) && isset($params['source']->source)) {
            $this->addChildQuery($params['source'], $source, false);

            // remove #node query as this is Essentials specific
            unset($source->query->name);
        }
    }

    public function resolve(object $source, object $node, array $params): mixed
    {
        if (self::isExpanding($source)) {
            return Arr::get($params['data'] ?? [], $source->query->field->name);
        }

        if (self::isNodeInheriting($source, $node)) {
            return $params['data'] ?? [];
        }

        return null;
    }

    protected static function isNodeInheriting(object $source, object $node): bool
    {
        if (($source->query->name ?? self::NODE) === self::NODE && isset($source->name)) {
            return true;
        }

        return !isset($source->query->name) && isset($source->name) && self::hasQuery($node);
    }

    protected static function isExpanding(object $source): bool
    {
        return ($source->query->name ?? self::NODE) === self::NODE && isset($source->query->field->name);
    }

    protected static function hasQuery(object $node): bool
    {
        return isset($node->source->data) || isset($node->source->query->name);
    }
}
