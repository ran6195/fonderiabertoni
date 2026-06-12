<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/platform-joomla/config/customizer.json

return [
  '@extend' => [$filter->apply('path', '../../core/config/customizer.json', $file)],
  'panels' => [
    'yooessentials-advanced' => [
      'fields' => [
        'core.geoipdb' => [
          'description' => 'A path to the <a href="https://www.maxmind.com/en/geoip2-services-and-databases" target="_blank">MaxMind GeoIp Database</a> used for IP Geolocation. Set the path to a City or Country DB manually or install <a href="https://regularlabs.com/geoip" target="_blank">Regular Labs GeoIP</a> plugin, the path will be auto populated.'
        ]
      ]
    ]
  ]
];
