<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/Vimeo/config.json

return [
  'name' => 'vimeo',
  'title' => 'Vimeo',
  'description' => 'Source based on Media from Vimeo',
  'group' => 'Social Media',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/Vimeo/icon.svg', $file),
  'endpoints' => [
    'presave' => 'yooessentials/source/vimeo'
  ],
  'fields' => [
    'name' => $config->get('yooessentials.source.fields.name'),
    'description' => $config->get('yooessentials.source.fields.description'),
    'status' => $config->get('yooessentials.source.fields.status'),
    'account' => [
      'label' => 'Account',
      'type' => 'yooessentials-connected-auth',
      'connections' => [
        'vimeo' => ['video_files']
      ],
      'description' => 'The Vimeo account from which to create the source.'
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default_limited')
  ]
];
