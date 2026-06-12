<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Icon\Joomla;

use Joomla\CMS\Cache\Cache;
use Joomla\CMS\Cache\CacheControllerFactoryInterface;
use Joomla\CMS\Factory;
use ZOOlanders\YOOessentials\Icon\IconLoader;

class IconCacheHelper
{
    protected Cache $cache;

    public function __construct(protected IconLoader $loader)
    {
        $this->cache = Factory::getContainer()
            ->get(CacheControllerFactoryInterface::class)
            ->createCacheController('output', ['defaultgroup' => 'yooessentials'])
            ->cache;
    }

    public function getCacheId(int $id): string
    {
        return 'yooessentials.icons.article.' . $id;
    }

    public function store(int $id): self
    {
        $cacheId = $this->getCacheId($id);

        $currentIcons = $this->cache->get($cacheId) ?: [];
        $icons = array_merge($currentIcons, $this->loader->queued());
        $this->cache->store($icons, $cacheId);

        return $this;
    }

    public function get(int $id): array
    {
        return $this->cache->get($this->getCacheId($id)) ?: [];
    }
}
