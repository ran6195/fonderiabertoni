<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Storage\Listener;

use YOOtheme\Arr;
use YOOtheme\Event;
use ZOOlanders\YOOessentials\Storage\StorageService;
use ZOOlanders\YOOessentials\Util;

class RegisterStorages
{
    public const CONFIG_KEY = 'storages';

    public function __construct(public StorageService $storageService)
    {
    }

    public function handle(array $config): array
    {
        $storages = Arr::get($config, self::CONFIG_KEY, []);

        if (empty($storages)) {
            return $config;
        }

        $storages = $this->validate($storages);

        Arr::set($config, self::CONFIG_KEY, $storages);

        $this->storageService->setConfigs($storages);

        return $config;
    }

    protected function validate(array $storages): array
    {
        $valid = Util\Arr::removeDuplicates($storages);

        if (count($valid) !== count($storages)) {
            Event::emit('yooessentials.error', [
                'addon' => 'source',
                'task' => 'load-config',
                'error' => 'Duplicate storage entries found in Essentials config.',
            ]);
        }

        return $valid;
    }
}
