<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Layout\Listener;

use YOOtheme\Arr;
use YOOtheme\Event;
use ZOOlanders\YOOessentials\Layout\LayoutManager;
use ZOOlanders\YOOessentials\Util;

class InitLibraries
{
    public const CONFIG_KEY = 'layout.libraries';

    public function __construct(public LayoutManager $layoutManager)
    {
    }

    public function handle(array $config): array
    {
        $libraries = Arr::get($config, self::CONFIG_KEY, []);

        if (empty($libraries)) {
            return $config;
        }

        $libraries = $this->validate($libraries);

        Arr::set($config, self::CONFIG_KEY, $libraries);

        $this->layoutManager->setLibraries($libraries);

        return $config;
    }

    protected function validate(array $libraries): array
    {
        $valid = Util\Arr::removeDuplicates($libraries);

        if (count($valid) !== count($libraries)) {
            Event::emit('yooessentials.error', [
                'addon' => 'layout',
                'task' => 'load-config',
                'error' => 'Duplicate layout libraries found in Essentials config.',
            ]);
        }

        return $valid;
    }
}
