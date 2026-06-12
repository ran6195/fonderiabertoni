<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/TikTok/config.json

return [
  'name' => 'tiktok',
  'title' => 'TikTok',
  'description' => 'Source based on Media from TikTok',
  'group' => 'Social Media',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/TikTok/icon.svg', $file),
  'endpoints' => [
    'presave' => 'yooessentials/source/tiktok'
  ],
  'fields' => [
    'name' => $config->get('yooessentials.source.fields.name'),
    'description' => $config->get('yooessentials.source.fields.description'),
    'status' => $config->get('yooessentials.source.fields.status'),
    'account' => [
      'label' => 'Account',
      'type' => 'yooessentials-connected-auth',
      'connections' => [
        'tiktok' => ['user.info.basic','video.list']
      ],
      'description' => 'The TikTok account from which to create the source.'
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default_limited')
  ]
];
