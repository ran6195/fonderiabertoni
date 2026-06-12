<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\MaxMind;

use YOOtheme\Config;

class LoadCustomizerData
{
    public Config $config;

    public function __construct(Config $config, public Api\GeoIp $geoip)
    {
        $this->config = $config;
    }

    public function handle(): void
    {
        $this->config->add('yooessentials.customizer', [
            'geoipcity' => $this->geoip->isCityDb(),
            'geoipcountry' => $this->geoip->isCountryDb(),
        ]);
    }
}
