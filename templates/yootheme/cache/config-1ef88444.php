<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/WordPressApi/config.json

return [
  'name' => 'wordpress-api',
  'title' => 'WordPress API',
  'description' => 'Source based on WordPress REST API',
  'group' => 'Structured Data',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/WordPress/icon.svg', $file),
  'endpoints' => [
    'presave' => 'yooessentials/source/wordpress/save'
  ],
  'fields' => [
    'name' => $config->get('yooessentials.source.fields.name'),
    'description' => $config->get('yooessentials.source.fields.description'),
    'status' => $config->get('yooessentials.source.fields.status'),
    'url' => [
      'label' => 'Site URL',
      'description' => 'The WordPress site URL wich to retrieve the data from. Defaults to the current site.',
      'attrs' => [
        'placeholder' => $config->get('yooessentials.siteUrl')
      ]
    ],
    'auth' => [
      'label' => 'Authentication',
      'type' => 'yooessentials-connected-auth',
      'description' => 'Authentication may be required depending on the site configuration and/or requested data.',
      'connections' => [
        'basic-auth' => []
      ]
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default')
  ]
];
