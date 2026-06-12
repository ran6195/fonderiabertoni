<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\AcyMailing\Api;

interface AcyMailingApiInterface
{
    public function upsertSubscriber(object $subscriber, array $customFields): object;

    public function getSubscriberByEmail(string $email): ?object;

    public function subscribe(int $subscriberId, array $listIds): void;

    public function unsubscribe(int $subscriberId, array $listIds): void;

    public function getLists(): array;

    public function getCustomFields(): array;
}
