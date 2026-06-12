<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/JoomlaApi/config.json

return [
  'name' => 'joomla-api',
  'title' => 'Joomla API',
  'description' => 'Source based on Joomla Web Services API',
  'group' => 'Structured Data',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/Joomla/icon.svg', $file),
  'endpoints' => [
    'presave' => 'yooessentials/source/joomla/save'
  ],
  'fields' => [
    'name' => $config->get('yooessentials.source.fields.name'),
    'description' => $config->get('yooessentials.source.fields.description'),
    'status' => $config->get('yooessentials.source.fields.status'),
    'url' => [
      'label' => 'Site URL',
      'description' => 'The Joomla site URL which to retrieve the data from. Defaults to the current site.',
      'attrs' => [
        'placeholder' => $config->get('yooessentials.siteUrl')
      ]
    ],
    'auth' => [
      'label' => 'Authentication',
      'type' => 'yooessentials-connected-auth',
      'description' => 'Authentication is required for all Joomla API requests. Obtain an API Token from the Joomla User Manager dashboard. For security, create a dedicated user with minimal permissions and use its API Token.',
      'connections' => [
        'api-key' => []
      ]
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default')
  ]
];
