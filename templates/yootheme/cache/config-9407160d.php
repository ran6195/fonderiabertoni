<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/Instagram/config.json

return [
  'name' => 'instagram',
  'title' => 'Instagram',
  'description' => 'Source based on Instagram Business or Creator account',
  'group' => 'Social Media',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/Instagram/icon.svg', $file),
  'endpoints' => [
    'presave' => 'yooessentials/source/instagram'
  ],
  'fields' => [
    'name' => $config->get('yooessentials.source.fields.name'),
    'description' => $config->get('yooessentials.source.fields.description'),
    'status' => $config->get('yooessentials.source.fields.status'),
    'account' => [
      'label' => 'Account',
      'type' => 'yooessentials-connected-auth',
      'connections' => [
        'instagram' => ['instagram_business_basic'],
        'facebook' => ['instagram_basic','pages_show_list','pages_read_engagement','business_management']
      ],
      'description' => 'The Instagram Business or Creator account from which to create the source.'
    ],
    'page_id' => [
      'label' => 'Page',
      'description' => 'The Facebook Page from which to create the source.',
      'type' => 'yooessentials-select-dropdown-async',
      'endpoint' => 'yooessentials/source/instagram/pages',
      'show' => 'yooessentials.helpers.Auth.find(values.account).driver === \'facebook\'',
      'watch' => 'account'
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default_limited')
  ]
];
