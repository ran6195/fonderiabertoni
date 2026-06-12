<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\MailerLite\Api;

interface MailerLiteApiInterface
{
    public function upsertSubscriber(array $subscriber): array;

    public function deleteSubscriber(string $email): array;

    public function forgetSubscriber(string $email): array;

    public function listGroups(array $args = []): array;

    public function listFields(array $args = []): array;
}
