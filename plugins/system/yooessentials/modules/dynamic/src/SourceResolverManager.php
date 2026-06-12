<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Dynamic;

use YOOtheme\Arr;
use YOOtheme\Builder\Source;
use YOOtheme\Builder\Source\SourceTransform as YooSourceTransform;

class SourceResolverManager
{
    protected array $resolvers = [];

    public function __construct(public YooSourceTransform $yooTransform)
    {
    }

    public function addResolver(SourceResolverInterface $resolver, ?int $offset = null): self
    {
        $resolver->setManager($this);

        Arr::splice($this->resolvers, $offset, 0, [$resolver]);

        return $this;
    }

    public function preload(object $source, object $node, array $params)
    {
        foreach ($this->resolvers as $resolver) {
            $resolver->preload($source, $node, $params);
        }
    }

    public function prerender(object $source, object $node, array $params): void
    {
        foreach ($this->resolvers as $resolver) {
            $resolver->prerender($source, $node, $params);
        }
    }

    public function resolveProps(object $node, array $params)
    {
        $props = (array) ($node->source_extended->props ?? []);

        foreach ($props as $name => $source) {
            Arr::set($params, 'yooessentials.field', $name);

            $value = $this->resolve((object) $source, $node, $params);

            $node->props[$name] = $value;
        }
    }

    /**
     * Resolves a source field value by iterating registered resolvers in order.
     *
     * Resolver return value contract:
     *  - null   → not handled by this resolver; continue to the next one
     *  - false  → explicitly no data found; stop resolving (e.g. parent node not found)
     *  - scalar → resolved scalar value (string, int, float, bool); stop resolving
     *  - array  → resolved data array; extract field by $source->name, apply filters, stop
     */
    public function resolve(object $source, object $node, array $params, bool $filters = true)
    {
        $data = null;

        foreach ($this->resolvers as $resolver) {
            $data = $resolver->resolve($source, $node, $params);

            if ($data !== null && !is_array($data)) {
                break;
            }

            if (is_array($data)) {
                $data = array_is_list($data)
                    ? array_map(fn ($v) => Arr::get($v, $source->name), $data)
                    : Arr::get($data, $source->name);

                if ($filters) {
                    $data = $this->applyFilters($data, $source, $params);
                }

                break;
            }
        }

        return $data;
    }

    public function preloadAdjacentProps(object $adjacent, object $node, array $params)
    {
        $props = array_merge(
            (array) ($adjacent->source->props ?? []),
            (array) ($adjacent->source_extended->props ?? [])
        );

        foreach ($props as $source) {
            $this->preload((object) $source, $node, $params);
        }
    }

    public function resolveAdjacentProps(object $adjacent, object $node, array $params)
    {
        $props = array_merge(
            (array) ($adjacent->source->props ?? []),
            (array) ($adjacent->source_extended->props ?? [])
        );

        $adjacent->props = (array) ($adjacent->props ?? []);

        foreach ($props as $name => $source) {
            $value = $this->resolve((object) $source, $node, $params);
            $adjacent->props[$name] = $value;
        }
    }

    /**
     * @param array|string $value
     * @return array|string|null
     */
    public function applyFilters($value, object $source, array $params)
    {
        $isMulti = is_array($value);
        $implode = $source->implode->join ?? null;
        $separator = $source->implode->glue ?? '';

        if ($isMulti && $implode === 'before') {
            $value = implode($separator, $value);
            $isMulti = false;
        }

        // apply filters
        $filters = isset($source->filters) ? (array) $source->filters : [];

        if ($isMulti) {
            foreach ($value as $i => $val) {
                $value[$i] = $this->_applyFilters(self::toString($val), $filters, $params);
            }
        } else {
            $value = $this->_applyFilters(self::toString($value), $filters, $params);
        }

        if ($isMulti && $implode === 'after') {
            $value = implode($separator, $value);
        }

        return $value;
    }

    protected function _applyFilters(string $value, array $filters, array $params)
    {
        foreach (array_intersect_key($this->yooTransform->filters, $filters) as $key => $filter) {
            $value = $filter($value, $filters[$key], $filters, $params);
        }

        return $value;
    }

    protected static function toString($str)
    {
        if (is_scalar($str) || is_callable([$str, '__toString'])) {
            return trim((string) $str);
        }

        return '';
    }
}
