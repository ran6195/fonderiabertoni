<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/YouTube/config-my-playlist.json

return [
  'name' => 'youtube-my-playlist',
  'title' => 'YouTube My Playlist',
  'description' => 'All videos (Private & Unlisted) from your YouTube playlist',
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
    'playlist_id' => [
      'label' => 'Playlist',
      'type' => 'yooessentials-input-drop-async',
      'description' => 'The YouTube Playlist from which to create the source.',
      'endpoint' => 'yooessentials/source/youtube/my-playlists',
      'enable' => 'account',
      'watch' => 'account'
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default_limited')
  ]
];
