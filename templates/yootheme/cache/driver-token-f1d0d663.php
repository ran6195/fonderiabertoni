<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/core-auth-drivers/Airtable/driver-token.json

return [
  'name' => 'airtable-access-token',
  'title' => 'Airtable Access Token',
  'description' => 'Airtable Personal Access Token',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/Airtable/icon.svg', $file),
  'endpoints' => [
    'presave' => 'yooessentials/auth/airtable/presave'
  ],
  'fields' => [
    'name' => [
      'label' => 'Name',
      'description' => 'Optional name to identify this token.'
    ],
    'accessToken' => [
      'label' => 'Token',
      'type' => 'yooessentials-secret',
      'description' => 'An Airtable Access Token created within the <a href="https://airtable.com/create/tokens" target="_blank">Airtable Dashboard</a>.',
      'encrypt' => true
    ]
  ]
];
