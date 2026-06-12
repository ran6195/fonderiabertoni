<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Util;

use YOOtheme\Builder;

abstract class Misc
{
    /**
     * Compiles a parsable string representation of a value.
     *
     * @param mixed    $value
     * @param callable $callback
     * @param int      $indent
     *
     * @return string
     */
    public static function compileValue(mixed $value, ?callable $callback = null, int $indent = 0): string
    {
        if (is_array($value)) {
            $array = [];
            $assoc = array_values($value) !== $value;
            $indention = str_repeat('  ', $indent);
            $indentlast = $assoc ? "\n" . $indention : '';

            foreach ($value as $key => $val) {
                $array[] =
                    ($assoc ? "\n  " . $indention . var_export($key, true) . ' => ' : '') .
                    self::compileValue($val, $callback, $indent + 1);
            }

            return '[' . join(', ', $array) . $indentlast . ']';
        }

        return $callback ? $callback($value) : var_export($value, true);
    }

    /**
     * Resolve a callable and get its class name
     *
     * @param callable $callable
     * @return string|null
     */
    public static function getCallableClassName(callable $callable): ?string
    {
        if (is_array($callable)) {
            return is_object($callable[0]) ? $callable[0]::class : $callable[0];
        }

        if ($callable instanceof \Closure) {
            $reflection = new \ReflectionFunction($callable);
            $class = $reflection->getClosureScopeClass();

            return $class ? $class->getName() : null;
        }

        return null;
    }

    /**
     * Get the builder transforms
     *
     * @param Builder $builder
     * @param string|null $type
     * @return array
     */
    public static function getBuilderTransforms(Builder $builder, ?string $type = null): array
    {
        // the $builder->transforms is not public, so we need to use reflection
        $reflection = new \ReflectionClass($builder);
        $property = $reflection->getProperty('transforms');
        $transforms = $property->getValue($builder);

        if ($type) {
            return $transforms[$type] ?? [];
        }

        return $transforms;
    }

    /**
     * Deep-clone a plain object/stdClass tree using recursive clone.
     * Suitable for builder node objects built from JSON (stdClass trees with scalar, array, or object values).
     */
    public static function deepClone(object $obj): object
    {
        $clone = clone $obj;

        foreach (get_object_vars($clone) as $key => $value) {
            if (is_object($value)) {
                $clone->$key = static::deepClone($value);
            } elseif (is_array($value)) {
                $clone->$key = static::deepCloneArray($value);
            }
        }

        return $clone;
    }

    private static function deepCloneArray(array $arr): array
    {
        foreach ($arr as $key => $value) {
            if (is_object($value)) {
                $arr[$key] = static::deepClone($value);
            } elseif (is_array($value)) {
                $arr[$key] = static::deepCloneArray($value);
            }
        }

        return $arr;
    }

    /**
     * Recursively convert a nested PHP array into a stdClass tree.
     * Requires all values to be JSON-serializable (no closures, resources, or non-UTF-8 strings).
     * Empty arrays return an empty stdClass (PHP cannot distinguish [] from {} in JSON context).
     */
    public static function arrayToObject(array $arr): object
    {
        // Decode as objects (default) so associative arrays become stdClass trees
        $result = json_decode(json_encode($arr), false);

        if (is_object($result)) {
            return $result;
        }

        // Preserve data for non-empty list arrays by casting to object (0,1,2,... properties)
        if (is_array($result) && !empty($result)) {
            return (object) $result;
        }

        // For empty arrays or decode failures, normalise to an empty stdClass
        return new \stdClass();
    }
}
