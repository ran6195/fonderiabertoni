<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/GoogleBusinessProfile/config.json

return [
  'name' => 'google-business-profile',
  'title' => 'Google Business Profile',
  'description' => 'Source based on Google Business Profile',
  'group' => 'misc',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/GoogleBusinessProfile/icon.svg', $file),
  'endpoints' => [
    'presave' => 'yooessentials/source/google-business-profile'
  ],
  'fields' => [
    'name' => $config->get('yooessentials.source.fields.name'),
    'description' => $config->get('yooessentials.source.fields.description'),
    'status' => $config->get('yooessentials.source.fields.status'),
    'account' => [
      'label' => 'Account',
      'type' => 'yooessentials-connected-auth',
      'connections' => [
        'google' => ['https://www.googleapis.com/auth/business.manage']
      ],
      'description' => 'The Google account which to authenticate with.'
    ],
    'businessAccount' => [
      'label' => 'Profile',
      'type' => 'yooessentials-input-drop-async',
      'description' => 'The Google Business Profile from which to retrieve the locations.',
      'endpoint' => 'yooessentials/source/google-business-profile/accounts',
      'enable' => 'account',
      'watch' => 'account'
    ],
    'location' => [
      'label' => 'Location',
      'type' => 'yooessentials-input-drop-async',
      'description' => 'The profile location from which to create the source.',
      'endpoint' => 'yooessentials/source/google-business-profile/locations',
      'enable' => 'account && businessAccount',
      'watch' => 'businessAccount'
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default_limited')
  ]
];
