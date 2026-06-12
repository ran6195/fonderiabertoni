<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Condition\Rule\Datetime;

class DayRule extends DateRule
{
    public function resolveProps(object $props, object $node): object
    {
        if (!isset($props->days)) {
            throw new \RuntimeException('Not Valid Evaluation Arguments');
        }

        return $props;
    }

    public function resolve($props, $node): bool
    {
        $currentDay = $this->now()->format('N');

        return in_array($currentDay, (array) $props->days, strict: true);
    }

    public function logArgs(object $props): array
    {
        $now = $this->now();

        return [
            'Now' => $now->format('r') . ' (' . $this->tz->getName() . ')',
            'Day' => $now->format('N') . ' (' . $now->format('l') . ')',
        ];
    }
}
