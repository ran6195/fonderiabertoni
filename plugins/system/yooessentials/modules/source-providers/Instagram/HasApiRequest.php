<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\Instagram;

use function YOOtheme\app;
use YOOtheme\Event;
use ZOOlanders\YOOessentials\Auth\AuthOAuth;
use ZOOlanders\YOOessentials\Auth\AuthManager;
use ZOOlanders\YOOessentials\Integrations\Instagram\Api\InstagramApi;
use ZOOlanders\YOOessentials\Integrations\Instagram\Api\InstagramApiInterface;

trait HasApiRequest
{
    public static function api(string $authId): ?InstagramApiInterface
    {
        try {
            /** @var AuthOAuth $auth */
            $auth = app(AuthManager::class)->auth($authId);

            return app(InstagramApi::class)->withAccessToken($auth->accessToken())->forDriver($auth->driverName());
        } catch (\Throwable $e) {
            Event::emit('yooessentials.error', [
                'addon' => 'source-instagram',
                'error' => $e->getMessage(),
                'exception' => $e,
            ]);

            return null;
        }
    }
}
