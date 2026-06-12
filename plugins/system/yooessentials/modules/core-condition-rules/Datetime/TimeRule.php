<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Condition\Rule\Datetime;

use function YOOtheme\app;
use ZOOlanders\YOOessentials\Condition\ConditionRule;

class TimeRule extends ConditionRule
{
    protected \DateTimeZone $tz;

    protected string $format = 'H:i';

    public function __construct(array $data)
    {
        $this->tz = new \DateTimeZone(app()->config->get('yooessentials.timezone') ?? 'UTC');

        parent::__construct($data);
    }

    public function now(): \DateTimeImmutable
    {
        return new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
    }

    public function resolveProps(object $props, object $node): object
    {
        $props->now = $this->now();
        $props->publish_up ??= null;
        $props->publish_down ??= null;

        if ($props->publish_up) {
            $props->publish_up = $this->createDate($props->publish_up);
        }

        if ($props->publish_down) {
            $props->publish_down = $this->createDate($props->publish_down);
        }

        if (!$props->publish_up && !$props->publish_down) {
            throw new \RuntimeException('Not Valid Evaluation Arguments');
        }

        return $props;
    }

    public function createDate($date): ?\DateTimeImmutable
    {
        $parts = explode(':', (string) $date);

        if (count($parts) !== 2) {
            return null;
        }

        [$hour, $min] = $parts;

        if (!is_numeric($hour) || !is_numeric($min)) {
            return null;
        }

        try {
            // Interpret H:i in the configured local timezone, not UTC.
            // The UI stores plain H:i as entered (no UTC conversion).
            $localNow = $this->now()->setTimezone($this->tz);

            return $localNow
                ->setTime((int) $hour, (int) $min)
                ->setDate((int) $localNow->format('Y'), (int) $localNow->format('m'), (int) $localNow->format('d'));
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function logArgs(object $props): array
    {
        $tz = $this->tz->getName();

        return [
            'Now' => $props->now->setTimezone($this->tz)->format('r') . " ($tz)",
            'From' => $props->publish_up ? $props->publish_up->setTimezone($this->tz)->format('r') . " ($tz)" : '',
            'Until' => $props->publish_down ? $props->publish_down->setTimezone($this->tz)->format('r') . " ($tz)" : '',
            'Evaluated From' => $props->publish_up ? $props->publish_up->setTimezone(new \DateTimeZone('UTC'))->format('r') . ' (UTC)' : '',
            'Evaluated Until' => $props->publish_down ? $props->publish_down->setTimezone(new \DateTimeZone('UTC'))->format('r') . ' (UTC)' : '',
            'Evaluated Now' => $props->now->setTimezone(new \DateTimeZone('UTC'))->format('r') . ' (UTC)',
        ];
    }

    public function resolve($props, $node): bool
    {
        // When `from > to`, the range spans midnight (e.g., 22:00 → 02:00).
        // Use OR logic: now >= from OR now <= to
        $now = (int) $props->now->format('U');
        $isMidnightSpanning = $props->publish_up && $props->publish_down &&
            (int) $props->publish_up->format('U') > (int) $props->publish_down->format('U');

        if ($isMidnightSpanning) {
            $isAtOrAfterFrom = $now >= (int) $props->publish_up->format('U');
            $isAtOrBeforeUntil = $now <= (int) $props->publish_down->format('U');

            return $isAtOrAfterFrom || $isAtOrBeforeUntil;
        }

        // Normal range logic: from <= now <= to
        if ($props->publish_up && $now < (int) $props->publish_up->format('U')) {
            return false;
        }

        if ($props->publish_down && $now > (int) $props->publish_down->format('U')) {
            return false;
        }

        return true;
    }
}
