<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Joomla\Listener;

use ZOOlanders\YOOessentials\Config\Config;
use YOOtheme\File;

class LoadGeoipDb
{
    public Config $config;

    public function __construct(Config $config)
    {
        $this->config = $config;
    }

    public function handle(): void
    {
        $geoipdb = '~/libraries/geoip/GeoLite2-City.mmdb';

        // set rlabs geoip db path
        if (empty($this->config->get('core.geoipdb')) && File::exists($geoipdb)) {
            $this->config->set('core.geoipdb', $geoipdb);
            $this->config->set('updated', true);
        }
    }
}
