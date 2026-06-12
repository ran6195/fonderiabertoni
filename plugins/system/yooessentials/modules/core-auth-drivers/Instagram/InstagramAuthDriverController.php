<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Auth\Driver\Instagram;

use YOOtheme\Http\Request;
use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\Auth\AuthOAuth;
use ZOOlanders\YOOessentials\Auth\AuthDriver;
use ZOOlanders\YOOessentials\Auth\AuthManager;
use ZOOlanders\YOOessentials\Integrations\Instagram\Api\InstagramApiInterface;

class InstagramAuthDriverController
{
    /**
     * @var string
     */
    public const PRE_SAVE_ENDPOINT = 'yooessentials/auth/instagram';

    const CLIENT_ID = '827190311385289';
    const CLIENT_SECRET = 'a00bc303fa2988fb0b4f417bfaa6e13c';

    public function presave(Request $request, Response $response, AuthManager $authManager, InstagramApiInterface $api)
    {
        $form = $request->getParam('auth', []);

        $driver = $form['driver'] ?? null;
        $scopes = $form['scopes'] ?? [];
        $token = $form['accessToken'] ?? null;

        if (empty($scopes)) {
            $scopes = $request->getParam('requiredScopes', []);
        }

        try {
            if (!$driver) {
                throw new \RuntimeException('Driver not provided.', 400);
            }

            if (!$token) {
                throw new \RuntimeException('Access Token not provided.', 400);
            }

            if (!$scopes) {
                throw new \RuntimeException('Scopes must be specified.', 400);
            }

            /** @var AuthDriver $authDriver */
            $authDriver = $authManager->driver($driver);

            /** @var AuthOAuth $auth */
            $auth = $authManager
                ->initAuth($form)
                ->forDriver($authDriver)
                ->setScopes($scopes);

            $api = $api
                ->forDriver($driver)
                ->withAccessToken($auth->accessToken);

            if ($driver === 'facebook') {
                $tokenInfo = $api->debugToken($token, self::CLIENT_ID, self::CLIENT_SECRET);

                if ($tokenInfo['is_valid'] !== true) {
                    throw new \RuntimeException('Access Token is not valid.', 400);
                }

                $form['scopes'] = $tokenInfo['scopes'] ?? [];
                $form['userId'] = $tokenInfo['user_id'] ?? 'me';
                $form['expiresAt'] = $tokenInfo['data_access_expires_at'] ?? null;
            } else {
                $tokenInfo = $api->me();
                $form['userId'] = $tokenInfo['user_id'] ?? $tokenInfo['id'] ?? $form['id'] ?? null;
            }
        } catch (\Throwable) {
            return $response->withJson('Invalid or expired Access Token, please re-authenticate.', 400);
        }

        return $response->withJson($form, 200);
    }
}
