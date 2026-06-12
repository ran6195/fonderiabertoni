<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\Laposta;

use function YOOtheme\app;
use ZOOlanders\YOOessentials\Auth\AuthAuth;
use ZOOlanders\YOOessentials\Auth\AuthManager;
use ZOOlanders\YOOessentials\Integrations\Laposta\Api\LapostaApiInterface;

trait InteractsWithApi
{
    private ?LapostaApiInterface $api = null;

    public function getApiInstance(string $authId): ?LapostaApiInterface
    {
        if ($this->api) {
            return $this->api;
        }

        /** @var AuthAuth $auth */
        $auth = app(AuthManager::class)->auth($authId);

        /** @var LapostaApiInterface $api */
        $api = app(LapostaApiInterface::class)->withApiKey($auth->key);

        return $this->api = $api;
    }
}
