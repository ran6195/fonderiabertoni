<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Dynamic\Resolvers;

use YOOtheme\Str;
use ZOOlanders\YOOessentials\Config\Config;
use ZOOlanders\YOOessentials\Dynamic\SourceResolverAbstract;
use ZOOlanders\YOOessentials\Util;

class GlobalSourceQueryResolver extends SourceResolverAbstract
{
    public const GLOBAL = '~global';

    public const GLOBAL_QUERIES_CONFIG_KEY = 'dynamic.queries';

    public function __construct(protected Config $config)
    {
    }

    public function preload(object $source, object $node, array $params): void
    {
        if (self::isGlobal($source)) {
            $queries = $this->config->get(self::GLOBAL_QUERIES_CONFIG_KEY, []);
            $source->query = self::resolveGlobalQuery($source->query->name, $queries);
        }
    }

    protected static function isGlobal(object $source): bool
    {
        return Str::startsWith($source->query->name ?? '', self::GLOBAL);
    }

    protected static function resolveGlobalQuery(string $query, $queries = []): ?object
    {
        $id = str_replace(self::GLOBAL . ':', '', $query);
        $key = array_search($id, array_column($queries, 'id'), true);

        if ($key !== false && isset($queries[$key])) {
            return Util\Misc::arrayToObject($queries[$key]['source']['query'] ?? []);
        }

        return null;
    }
}
