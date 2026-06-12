<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\Mailchimp;

use function YOOtheme\app;
use ZOOlanders\YOOessentials\Auth\AuthManager;
use ZOOlanders\YOOessentials\Integrations\Mailchimp\Api\MailchimpApiInterface;

trait HasApiRequest
{
    public static function api(string $authId): MailchimpApiInterface
    {
        $api = app(MailchimpApiInterface::class);
        $auth = app(AuthManager::class)->auth($authId);

        if (!$auth) {
            throw new \Exception('Auth not found');
        }

        if ($auth->driver()->type() === 'oauth') {
            return $api->withAccessToken($auth->accessToken())->withDataCenter($auth->dc);
        }

        return $api->withApiKey($auth->key);
    }
}
