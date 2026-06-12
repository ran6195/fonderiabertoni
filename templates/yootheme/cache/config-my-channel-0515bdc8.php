<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/YouTube/config-my-channel.json

return [
  'name' => 'youtube-my-channel',
  'title' => 'YouTube My Channel',
  'description' => 'All videos (Private & Unlisted) from your YouTube channel',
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
    'account' => [
      'label' => 'Account',
      'type' => 'yooessentials-connected-auth',
      'connections' => [
        'google' => ['https://www.googleapis.com/auth/youtube.readonly']
      ],
      'description' => 'The Google account which to authenticate with.'
    ],
    'channel_id' => [
      'label' => 'Channel',
      'type' => 'yooessentials-input-drop-async',
      'description' => 'The YouTube Channel from which to create the source.',
      'endpoint' => 'yooessentials/source/youtube/my-channels',
      'enable' => 'account',
      'watch' => 'account'
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default_limited')
  ]
];
