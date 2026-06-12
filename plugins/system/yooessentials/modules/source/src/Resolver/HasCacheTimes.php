<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Resolver;

interface HasCacheTimes
{
    public const DEFAULT_CACHE_TIME = 3600;
    public const MIN_CACHE_TIME = 3600;

    public function defaultCacheTime(): int;

    public function minCacheTime(): int;
}
