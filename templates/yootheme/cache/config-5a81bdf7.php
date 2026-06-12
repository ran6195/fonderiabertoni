<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/GooglePlaces/config.json

return [
  'name' => 'google-places',
  'title' => 'Google Places',
  'description' => 'Source based on Google Places',
  'group' => 'misc',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/GooglePlaces/icon.svg', $file),
  'endpoints' => [
    'presave' => 'yooessentials/source/google-places'
  ],
  'fields' => [
    'name' => $config->get('yooessentials.source.fields.name'),
    'description' => $config->get('yooessentials.source.fields.description'),
    'status' => $config->get('yooessentials.source.fields.status'),
    'account' => [
      'label' => 'Account',
      'type' => 'yooessentials-connected-auth',
      'connections' => [
        'google-api-key' => []
      ],
      'description' => 'The Google API Key to authenticate with.'
    ],
    'placeId' => [
      'label' => 'Place',
      'type' => 'yooessentials-select-dropdown-async',
      'description' => 'The Google Place from which to create the source. Search for places by typing their name or address.',
      'endpoint' => 'yooessentials/source/google-places/search',
      'enable' => 'account',
      'watch' => 'account'
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default_limited')
  ]
];
