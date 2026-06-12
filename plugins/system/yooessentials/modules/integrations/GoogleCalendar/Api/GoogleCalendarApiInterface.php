<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\GoogleCalendar\Api;

interface GoogleCalendarApiInterface
{
    public function calendarList(array $args = []): array;

    public function calendar(string $calendarId): array;

    public function events(string $calendarId, array $args = []): array;

    public function event(string $calendarId, string $eventId, array $args = []): array;
}
