<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Condition\Rule\Datetime;

class DatetimeRule extends TimeRule
{
    protected string $format = 'Y-m-d H:i';

    public function createDate($date): ?\DateTimeImmutable
    {
        // The UI stores datetimes as UTC (converted from the user's browser timezone).
        // Parse them as UTC — no further conversion needed.
        $datetime = \DateTimeImmutable::createFromFormat($this->format, $date, new \DateTimeZone('UTC'));

        return $datetime ?: null;
    }
}
