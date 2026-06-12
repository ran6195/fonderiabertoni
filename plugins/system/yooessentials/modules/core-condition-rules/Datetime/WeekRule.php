<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Condition\Rule\Datetime;

use YOOtheme\Arr;

class WeekRule extends DayRule
{
    public function resolveProps(object $props, object $node): object
    {
        if (!isset($props->weeks)) {
            throw new \RuntimeException('Not Valid Evaluation Arguments');
        }

        $props->weeks = static::parseWeeks($props->weeks);

        return $props;
    }

    public function resolve($props, $node): bool
    {
        $currentWeek = (int) $this->now()->format('W');

        return in_array($currentWeek, $props->weeks, true);
    }

    public function logArgs(object $props): array
    {
        $now = $this->now();

        return [
            'Now' => $now->format('r') . ' (' . $this->tz->getName() . ')',
            'Week' => $now->format('W'),
        ];
    }

    protected static function parseWeeks($weeks): array
    {
        if (is_string($weeks)) {
            $weeks = self::parseTextareaList($weeks);
        }

        // expand ranges
        foreach ($weeks as $i => $value) {
            if (str_contains((string) $value, '-')) {
                $parts = explode('-', (string) $value);

                if (count($parts) !== 2) {
                    throw new \RuntimeException('Invalid week range: ' . $value);
                }

                if (!is_numeric($parts[0]) || !is_numeric($parts[1])) {
                    throw new \RuntimeException('Invalid week range: ' . $value);
                }

                $weeks[$i] = range((int) $parts[0], (int) $parts[1]);
            }
        }

        // flatten and map to integer
        $weeks = array_map('intval', Arr::flatten($weeks));

        return $weeks;
    }
}
