<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/Airtable/config.json

return [
  'name' => 'airtable',
  'title' => 'Airtable',
  'description' => 'Source based on Airtable apps',
  'group' => 'Structured Data',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/Airtable/icon.svg', $file),
  'endpoints' => [
    'presave' => 'yooessentials/source/airtable'
  ],
  'fields' => [
    'name' => $config->get('yooessentials.source.fields.name'),
    'description' => $config->get('yooessentials.source.fields.description'),
    'status' => $config->get('yooessentials.source.fields.status'),
    'auth' => [
      'label' => 'Authentication',
      'type' => 'yooessentials-connected-auth',
      'connections' => [
        'airtable-access-token' => []
      ],
      'description' => 'The Airtable authentication which to use for this source. Requires <code>data.records:read</code> and <code>schema.bases:read</code> permissions.'
    ],
    'base' => [
      'label' => 'Base',
      'type' => 'yooessentials-select-dropdown-async',
      'description' => 'The Airtable base which to retrieve the data from.',
      'endpoint' => 'yooessentials/source/airtable/bases',
      'enable' => 'auth',
      'watch' => 'auth'
    ],
    'table' => [
      'label' => 'Table',
      'type' => 'yooessentials-select-dropdown-async',
      'description' => 'The Airtable base which to retrieve the data from.',
      'endpoint' => 'yooessentials/source/airtable/tables',
      'enable' => 'auth && base',
      'watch' => 'base'
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default_limited')
  ]
];
