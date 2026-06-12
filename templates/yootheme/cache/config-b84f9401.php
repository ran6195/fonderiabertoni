<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/Bluesky/config.json

return [
  'name' => 'bluesky',
  'title' => 'Bluesky',
  'description' => 'Source based on Bluesky social content',
  'group' => 'Social Media',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/Bluesky/icon.svg', $file),
  'endpoints' => [
    'presave' => 'yooessentials/source/bluesky'
  ],
  'fields' => [
    'name' => $config->get('yooessentials.source.fields.name'),
    'description' => $config->get('yooessentials.source.fields.description'),
    'status' => $config->get('yooessentials.source.fields.status'),
    'actor' => [
      'label' => 'Actor',
      'description' => 'The Bluesky actor AT Identifier from which to create the source.',
      'type' => 'yooessentials-input-drop-async',
      'endpoint' => 'yooessentials/source/bluesky/actors'
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default_limited')
  ]
];
