<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/Mailchimp/config.json

return [
  'name' => 'mailchimp-audience',
  'title' => 'Mailchimp',
  'description' => 'Source based on a Mailchimp audience',
  'group' => 'misc',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/Mailchimp/icon.svg', $file),
  'endpoints' => [
    'presave' => 'yooessentials/source/mailchimp'
  ],
  'fields' => [
    'name' => $config->get('yooessentials.source.fields.name'),
    'description' => $config->get('yooessentials.source.fields.description'),
    'status' => $config->get('yooessentials.source.fields.status'),
    'auth' => [
      'label' => 'Authentication',
      'type' => 'yooessentials-connected-auth',
      'connections' => [
        'mailchimp' => [],
        'mailchimp-apikey' => []
      ],
      'description' => 'Connect to your Mailchimp Account or set an API Key for authentication.'
    ],
    'list' => [
      'label' => 'Audience',
      'type' => 'yooessentials-select-dropdown-async',
      'description' => 'The audience from which to create the source.',
      'endpoint' => 'yooessentials/source/mailchimp/lists',
      'placeholder' => 'Select a list',
      'autoSelect' => true,
      'enable' => 'auth'
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default_limited')
  ]
];
