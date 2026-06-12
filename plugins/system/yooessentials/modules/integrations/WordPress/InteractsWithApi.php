<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\WordPress;

use function YOOtheme\app;
use YOOtheme\Event;
use ZOOlanders\YOOessentials\Auth\AuthAuth;
use ZOOlanders\YOOessentials\Auth\AuthManager;
use ZOOlanders\YOOessentials\Integrations\WordPress\Api\WordPressApiInterface;

trait InteractsWithApi
{
    private ?WordPressApiInterface $api = null;

    public function getApiInstance(?string $siteUrl = null, ?string $authId = null): ?WordPressApiInterface
    {
        if ($this->api) {
            return $this->api;
        }

        try {
            $api = app(WordPressApiInterface::class)->withUrl($siteUrl);

            if ($authId) {
                /** @var AuthAuth $auth */
                $auth = app(AuthManager::class)->auth($authId);

                $api = $api->withBasicAuth($auth->username, $auth->password);
            }

            return $this->api = $api;

        } catch (\Throwable $e) {
            Event::emit('yooessentials.error', [
                'addon' => 'integrations-wordpress',
                'error' => $e->getMessage(),
                'exception' => $e,
            ]);

            return null;
        }
    }
}
