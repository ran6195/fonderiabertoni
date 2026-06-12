<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Auth\Driver\Vimeo;

use YOOtheme\Http\Request;
use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\Auth\AuthOAuth;
use ZOOlanders\YOOessentials\Auth\AuthDriver;
use ZOOlanders\YOOessentials\Auth\AuthManager;
use ZOOlanders\YOOessentials\Integrations\Vimeo\Api\VimeoApiInterface;

class VimeoAuthDriverController
{
    /**
     * @var string
     */
    public const PRE_SAVE_ENDPOINT = 'yooessentials/auth/vimeo';

    public function presave(Request $request, Response $response, AuthManager $authManager, VimeoApiInterface $api)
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

            $auth = $authDriver->renewToken($auth);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }

        return $response->withJson($form, 200);
    }
}
