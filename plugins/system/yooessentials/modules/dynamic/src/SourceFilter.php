<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Dynamic;

class SourceFilter
{
    public static function applyTime($value, $format)
    {
        if (!$value) {
            return $value;
        }

        if (is_string($value) && !is_numeric($value)) {
            $value = strtotime($value);
        }

        return date($format ?: 'H:i', intval($value) ?: time());
    }

    public static function applyDatemodify($value, $modifier)
    {
        // Return early if there is no value to modify
        if (!$value) {
            return $value;
        }

        // Validate modifier: strtotime() returns false on failure, 0 can be a valid timestamp
        $modifierTimestamp = strtotime((string) $modifier, 0);

        if ($modifierTimestamp === false) {
            return $value;
        }

        if (is_string($value) && !is_numeric($value)) {
            $value = strtotime($value);
        }

        $date = new \DateTime();
        $date->setTimestamp($value);
        $date->modify($modifier);

        return $date->getTimestamp();
    }

    public static function applyCast($value, $type)
    {
        switch ($type) {
            case 'int':
            case 'integer':
                return intval($value);
            case 'float':
            case 'double':
                return floatval($value);
            case 'string':
                return strval($value);
            case 'bool':
            case 'boolean':
                return boolval($value);
            case 'array':
                return (array) $value;
            case 'object':
                return (object) $value;
            default:
                return $value;
        }
    }
}
