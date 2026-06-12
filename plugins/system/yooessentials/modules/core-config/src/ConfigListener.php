<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Config;

use function YOOtheme\app;
use YOOtheme\Config as Yooconfig;
use YOOtheme\Event;
use YOOtheme\Http\Response;

class ConfigListener
{
    public static function initCustomizer(Yooconfig $yooconfig, Config $config)
    {
        // expose the config in the customizer, used as initial value
        $yooconfig->add('yooessentials.customizer.config', $config->toArray());
    }

    public static function cleanYooConfig($values)
    {
        unset($values['yooessentials']);

        return $values;
    }

    public static function loadConfigFromRequest($request, callable $next): Response
    {
        /** @var Config $config */
        $config = app(Config::class);

        $requestConfig = app(ConfigRepositoryInterface::class)->fromRequest($request);

        if ($requestConfig !== null) {
            $values = Event::emit('yooessentials.config.load|filter', $requestConfig);
            $config->replace($values);
        }

        return $next($request);
    }
}
