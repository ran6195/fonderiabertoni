<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Auth\Driver\Instagram;

use ZOOlanders\YOOessentials\Auth\AuthDriver;
use ZOOlanders\YOOessentials\Auth\AuthOAuth;
use ZOOlanders\YOOessentials\Auth\RenewTokenInterface;
use ZOOlanders\YOOessentials\Integrations\Instagram\Api\InstagramApiInterface;
use function YOOtheme\app;

class InstagramAuthDriver extends AuthDriver implements RenewTokenInterface
{
    public function renewToken(AuthOAuth $auth): AuthOAuth
    {
        /** @var InstagramApiInterface $api */
        $api = app(InstagramApiInterface::class);
        $api->forDriver($auth->driverName());
        $data = $api->renewAccessToken($auth->accessToken());

        return $auth
            ->setAccessToken($data['access_token'] ?? $auth->accessToken())
            ->setRefreshToken($data['access_token'] ?? $auth->refreshToken())
            ->setExpiresIn($data['expires_in'] ?? $auth->expiresIn());
    }

    // Expires in 60 days, let's renew it every 30 days
    public function accessTokenThreshold(): ?int
    {
        return 60 * 60 * 24 * 30;
    }
}
