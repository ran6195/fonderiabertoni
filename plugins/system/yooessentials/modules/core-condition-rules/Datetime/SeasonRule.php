<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Condition\Rule\Datetime;

class SeasonRule extends DayRule
{
    public function resolveProps(object $props, object $node): object
    {
        if (!isset($props->seasons)) {
            throw new \RuntimeException('Not Valid Evaluation Arguments');
        }

        if (empty($props->hemisphere)) {
            $props->hemisphere = '';
        }

        return $props;
    }

    public function resolve($props, $node): bool
    {
        $now = $this->now();
        $season = self::getSeason($now, $props->hemisphere ?? '');

        return in_array($season, (array) $props->seasons, strict: true);
    }

    public function logArgs(object $props): array
    {
        $now = $this->now();

        return [
            'Now' => $now->format('r') . ' (' . $this->tz->getName() . ')',
            'Season' => self::getSeason($now, $props->hemisphere ?? ''),
            'Northern Season' => self::getSeason($now),
            'Southern Season' => self::getSeason($now, 'southern'),
            'Australia Season' => self::getSeason($now, 'australia'),
        ];
    }

    /**
     * Code extracted from Regular Labs Library version 20.9.11663
     *
     * @author          Peter van Westen
     * @copyright       Copyright © 2020 Regular Labs All Rights Reserved
     * @license         http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
     */
    private static function getSeason(\DateTimeImmutable $d, string $hemisphere = ''): string
    {
        $year = $d->format('Y');
        $season_names = ['winter', 'spring', 'summer', 'fall'];

        // Create boundary dates in the same timezone as $d so date comparisons are local-aware.
        $tz = $d->getTimezone();

        switch (strtolower($hemisphere)) {
            case 'southern':
                $date_mar21 = \DateTimeImmutable::createFromFormat('!Y-m-d', $year . '-03-21', $tz);
                $date_jun21 = \DateTimeImmutable::createFromFormat('!Y-m-d', $year . '-06-21', $tz);
                $date_sep23 = \DateTimeImmutable::createFromFormat('!Y-m-d', $year . '-09-23', $tz);
                $date_dec21 = \DateTimeImmutable::createFromFormat('!Y-m-d', $year . '-12-21', $tz);

                if ($d < $date_mar21 || $d >= $date_dec21) {
                    return $season_names[2]; // summer
                }

                if ($d >= $date_sep23) {
                    return $season_names[1]; // spring
                }

                if ($d >= $date_jun21) {
                    return $season_names[0]; // winter
                }

                return $season_names[3]; // fall

            case 'australia':
                $date_mar01 = \DateTimeImmutable::createFromFormat('!Y-m-d', $year . '-03-01', $tz);
                $date_jun01 = \DateTimeImmutable::createFromFormat('!Y-m-d', $year . '-06-01', $tz);
                $date_sep01 = \DateTimeImmutable::createFromFormat('!Y-m-d', $year . '-09-01', $tz);
                $date_dec01 = \DateTimeImmutable::createFromFormat('!Y-m-d', $year . '-12-01', $tz);

                if ($d < $date_mar01 || $d >= $date_dec01) {
                    return $season_names[2]; // summer
                }

                if ($d >= $date_sep01) {
                    return $season_names[1]; // spring
                }

                if ($d >= $date_jun01) {
                    return $season_names[0]; // winter
                }

                return $season_names[3]; // fall

            default:
                // northern
                $date_mar21 = \DateTimeImmutable::createFromFormat('!Y-m-d', $year . '-03-21', $tz);
                $date_jun21 = \DateTimeImmutable::createFromFormat('!Y-m-d', $year . '-06-21', $tz);
                $date_sep23 = \DateTimeImmutable::createFromFormat('!Y-m-d', $year . '-09-23', $tz);
                $date_dec21 = \DateTimeImmutable::createFromFormat('!Y-m-d', $year . '-12-21', $tz);

                if ($d < $date_mar21 || $d >= $date_dec21) {
                    return $season_names[0]; // winter
                }

                if ($d >= $date_sep23) {
                    return $season_names[3]; // fall
                }

                if ($d >= $date_jun21) {
                    return $season_names[2]; // summer
                }

                return $season_names[1]; // spring
        }
    }
}
