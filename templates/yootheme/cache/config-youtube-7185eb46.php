<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/YouTube/config-youtube.json

return [
  'name' => 'youtube',
  'title' => 'YouTube',
  'description' => 'Advanced query for public YouTube videos',
  'group' => 'Social Media',
  'collection' => 'YouTube',
  'collectionDescription' => 'Sources based on YouTube media.',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/YouTube/icon.svg', $file),
  'endpoints' => [
    'presave' => 'yooessentials/source/youtube/presave'
  ],
  'fields' => [
    'name' => $config->get('yooessentials.source.fields.name'),
    'description' => $config->get('yooessentials.source.fields.description'),
    'status' => $config->get('yooessentials.source.fields.status'),
    'api_key' => [
      'label' => 'API Key',
      'type' => 'yooessentials-connected-auth',
      'connections' => [
        'google-api-key' => []
      ],
      'description' => 'The Google API Key which to authenticate with.'
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default')
  ]
];
