<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/YouTube/config-channel.json

return [
  'name' => 'youtube-channel',
  'title' => 'YouTube Channel',
  'description' => 'Public videos from a YouTube channel',
  'group' => 'Social Media',
  'collection' => 'YouTube',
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
    'channel_id' => [
      'label' => 'Channel ID',
      'enable' => 'api_key',
      'description' => 'The YouTube Channel ID from which to create the source.'
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default_limited')
  ]
];
