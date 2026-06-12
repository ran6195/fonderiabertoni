<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Auth\Listener;

use YOOtheme\Event;
use ZOOlanders\YOOessentials\Config\Config;
use ZOOlanders\YOOessentials\Auth\Auth;
use ZOOlanders\YOOessentials\Auth\AuthManager;

class LoadAuths
{
    public Config $config;

    public function __construct(Config $config, public AuthManager $manager)
    {
        $this->config = $config;
    }

    public function handle(): void
    {
        $key = AuthManager::AUTHS_CONFIG_KEY;

        try {
            $auths = $this->manager->createAuths($this->config->get($key, []));

            $auths = array_map(fn (Auth $auth) => $auth->withDecryptedKeys()->toArray(), $auths);

            $this->config->set($key, $auths);
        } catch (\Throwable $e) {
            Event::emit('yooessentials.error', [
                'addon' => 'auth',
                'task' => 'load-config',
                'error' => $e->getMessage(),
            ]);
        }
    }
}
