<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/LinkedIn/config.json

return [
  'name' => 'linkedin',
  'title' => 'LinkedIn',
  'description' => 'Source based on LinkedIn content',
  'group' => 'Social Media',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/LinkedIn/icon.svg', $file),
  'endpoints' => [
    'presave' => 'yooessentials/source/linkedin'
  ],
  'fields' => [
    'name' => $config->get('yooessentials.source.fields.name'),
    'description' => $config->get('yooessentials.source.fields.description'),
    'status' => $config->get('yooessentials.source.fields.status'),
    'account' => [
      'label' => 'Account',
      'type' => 'yooessentials-connected-auth',
      'connections' => [
        'linkedin' => ['r_basicprofile','r_organization_social','r_organization_admin']
      ],
      'description' => 'The LinkedIn account which to connect with.'
    ],
    'organization' => [
      'enable' => 'account',
      'label' => 'Organization',
      'description' => 'The LinkedIn Organization from which to create the source. Only organizations that the authenticated user is an administrator of will be shown.',
      'type' => 'yooessentials-select-dropdown-async',
      'endpoint' => 'yooessentials/source/linkedin/organizations',
      'account' => 'account'
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default_limited')
  ]
];
