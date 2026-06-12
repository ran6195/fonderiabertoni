<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Condition\Rule\Datetime;

return [
    'yooessentials-condition-rules' => [
        TimeRule::class => __DIR__ . '/config/time.json',
        DateRule::class => __DIR__ . '/config/date.json',
        DatetimeRule::class => __DIR__ . '/config/datetime.json',
        DayRule::class => __DIR__ . '/config/day.json',
        WeekRule::class => __DIR__ . '/config/week.json',
        MonthRule::class => __DIR__ . '/config/month.json',
        SeasonRule::class => __DIR__ . '/config/season.json',
    ],
];
