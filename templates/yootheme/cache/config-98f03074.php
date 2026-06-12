<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/Twitter/config.json

return [
  'name' => 'twitter',
  'title' => 'Twitter',
  'description' => 'Source based on Twitter content',
  'group' => 'Social Media',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/Twitter/icon.svg', $file),
  'endpoints' => [
    'presave' => 'yooessentials/source/twitter'
  ],
  'fields' => [
    'name' => $config->get('yooessentials.source.fields.name'),
    'description' => $config->get('yooessentials.source.fields.description'),
    'status' => $config->get('yooessentials.source.fields.status'),
    'account' => [
      'label' => 'Account',
      'type' => 'yooessentials-connected-auth',
      'connections' => [
        'twitter' => ['users.read','tweet.read','offline.access']
      ],
      'description' => 'The Twitter account from which to create the source.'
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default_limited')
  ]
];
