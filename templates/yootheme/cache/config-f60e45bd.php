<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/Rss/config.json

return [
  'name' => 'rss',
  'title' => 'RSS',
  'description' => 'Source based on a RSS feed',
  'group' => 'Structured Data',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/source-providers/Rss/icon.svg', $file),
  'endpoints' => [
    'presave' => 'yooessentials/source/rss'
  ],
  'fields' => [
    'name' => $config->get('yooessentials.source.fields.name'),
    'description' => $config->get('yooessentials.source.fields.description'),
    'status' => $config->get('yooessentials.source.fields.status'),
    'url' => [
      'label' => 'URL',
      'description' => 'The URL to the RSS feed.'
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default')
  ]
];
