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
use ZOOlanders\YOOessentials\Util;

class SourceQueryConditionsResolver extends SourceResolverAbstract
{
    public function __construct(private readonly string $queryMatch, private readonly array $args = ['filters', 'ordering'])
    {
    }

    public function preload(object $source, object $node, array $params): void
    {
        if (!$this->isConditioned($source)) {
            return;
        }

        if (!isset($node->essentials)) {
            $node->essentials = new \stdClass();
        }

        if (isset($node->source->query)) {
            $node->essentials->source_query = Util\Misc::deepClone($node->source->query);
        }

        foreach ($this->args as $arg) {
            foreach ((array) ($source->query->arguments->{$arg} ?? []) as &$condition) {
                $this->manager->preloadAdjacentProps((object) $condition, $node, $params);
            }
        }
    }

    public function prerender(object $source, object $node, array $params): void
    {
        if (!$this->isConditioned($source)) {
            return;
        }

        if (isset($node->essentials->source_query)) {
            $node->source->query = Util\Misc::deepClone($node->essentials->source_query);
        }

        $this->resolve($node->source, $node, $params);
    }

    public function resolve(object $source, object $node, array $params): mixed
    {
        if (!$this->isConditioned($source)) {
            return null;
        }

        foreach ($this->args as $arg) {
            foreach ((array) ($source->query->arguments->{$arg} ?? []) as &$condition) {
                $this->manager->resolveAdjacentProps((object) $condition, $node, $params);

                // remove source as is not part of the gql schema and will error
                unset($condition->source);
                unset($condition->source_extended);

                // expected as obj, not sure why
                $condition->props = (object) ($condition->props ?? []);
            }
        }

        return null;
    }

    protected function isConditioned(object $source): bool
    {
        if (!isset($source->query->arguments)) {
            return false;
        }

        if (Arr::every($this->args, fn ($arg) => empty($source->query->arguments->{$arg} ?? []))) {
            return false;
        }

        return preg_match($this->queryMatch, $source->query->name ?? '');
    }
}
