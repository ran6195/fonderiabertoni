<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Debug;

use YOOtheme\Arr;
use YOOtheme\Config;
use YOOtheme\Metadata;

class ConsoleLogger
{
    private static function log(Metadata $metadata, string $key, $log)
    {
        // Initialize logs container once
        if (!$metadata->get('script:yooessentials-init-logs')) {
            $metadata->set('script:yooessentials-init-logs', '
                window.$yooessentials = window.$yooessentials || {};
                window.$yooessentials.infos = window.$yooessentials.infos || [];
                window.$yooessentials.errors = window.$yooessentials.errors || [];
                window.$yooessentials.warnings = window.$yooessentials.warnings || [];
            ');
        }

        if (is_array($log) && isset($log[0]) && $log[0] instanceof \Throwable) {
            foreach ($log as $error) {
                static::log($metadata, $key, $error);
            }

            return;
        }

        $hash = sha1(json_encode($log));

        $metadata->set(
            "script:yooessentials-{$key}-{$hash}",
            sprintf(
                "window.\$yooessentials.{$key}.push(%s);",
                $log instanceof \Throwable
                    ? self::encodeException($log)
                    : json_encode($log),
            ),
            [
                'data-preview' => 'diff'
            ]
        );
    }

    public static function info(Config $config, Metadata $metadata, $log)
    {
        if ($config->get('app.debug') || $config->get('app.isCustomizer')) {
            self::log($metadata, 'infos', Arr::wrap($log));
        }

        return false;
    }

    public static function warn(Config $config, Metadata $metadata, $log)
    {
        if ($config->get('app.debug') || $config->get('app.isCustomizer')) {
            self::log($metadata, 'warnings', Arr::wrap($log));
        }

        return false;
    }

    public static function error(Config $config, Metadata $metadata, $log)
    {
        if ($config->get('app.debug') || $config->get('app.isCustomizer')) {
            self::log($metadata, 'errors', Arr::wrap($log));
        }

        return false;
    }

    public static function sourceError(Metadata $metadata, Config $config, $errors)
    {
        if ($config->get('app.debug') || $config->get('app.isCustomizer')) {
            self::log($metadata, 'errors', Arr::wrap($errors)[0]);
        }
    }

    private static function encodeException(\Exception $error): string
    {
        return json_encode([
            'log' => $error->getMessage(),
            'path' => $error->getPath(),
            'trace' => $error->getPrevious() ? $error->getPrevious()->getTraceAsString() : $error->getTraceAsString(),
        ]);
    }
}
