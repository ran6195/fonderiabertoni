<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Util;

abstract class Date
{
    public static function fromFormat(mixed $date, string $format, bool $resetUnspecifiedFields = true): ?\DateTimeImmutable
    {
        if (!is_string($date)) {
            return null;
        }

        $date = trim($date);

        if ($date === '') {
            return null;
        }

        $prefix = $resetUnspecifiedFields ? '!' : '';
        $parsed = \DateTimeImmutable::createFromFormat($prefix . $format, $date);
        $errors = \DateTimeImmutable::getLastErrors();

        if ($parsed === false) {
            return null;
        }

        if (is_array($errors) && (($errors['warning_count'] ?? 0) > 0 || ($errors['error_count'] ?? 0) > 0)) {
            return null;
        }

        return $parsed;
    }

    public static function humanize(int $duration): string
    {
        $parsed = [
            's' => $duration % 60,
            'm' => floor(($duration % 3600) / 60),
            'h' => floor(($duration % 86400) / 3600),
            'd' => floor(($duration % 2592000) / 86400),
            'M' => floor($duration / 2592000),
        ];

        $result = array_filter($parsed);

        $result = array_map(
            fn ($key, $v) => "$v$key",
            array_keys($result),
            $result
        );

        return implode(' ', array_reverse($result));
    }
}
