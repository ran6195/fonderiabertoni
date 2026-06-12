<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\Joomla;

use function YOOtheme\app;
use YOOtheme\Event;
use ZOOlanders\YOOessentials\Auth\AuthAuth;
use ZOOlanders\YOOessentials\Auth\AuthManager;
use ZOOlanders\YOOessentials\Integrations\Joomla\Api\JoomlaApiInterface;

trait InteractsWithApi
{
    private ?JoomlaApiInterface $api = null;

    public function getApiInstance(?string $siteUrl = null, ?string $authId = null): ?JoomlaApiInterface
    {
        if ($this->api) {
            return $this->api;
        }

        try {
            $api = app(JoomlaApiInterface::class)->withUrl($siteUrl);

            if ($authId) {
                /** @var AuthAuth $auth */
                $auth = app(AuthManager::class)->auth($authId);

                $api = $api->withApiKey($auth->key);
            }

            return $this->api = $api;

        } catch (\Throwable $e) {
            Event::emit('yooessentials.error', [
                'addon' => 'integrations-joomla',
                'error' => $e->getMessage(),
                'exception' => $e,
            ]);

            return null;
        }
    }
}
