<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/form-action/actions/Laposta/member-upsert.json

return [
  'name' => 'laposta-member-upsert',
  'title' => 'Upsert Subscriber',
  'description' => 'Create or Update a Laposta subscriber',
  'group' => 'marketing',
  'collection' => 'Laposta',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/Laposta/icon.svg', $file),
  'fields' => [
    'auth' => [
      'label' => 'Authentication',
      'type' => 'yooessentials-connected-auth',
      'description' => 'Please provide your API Key, which you can find in the <a href="https://login.laposta.org/" target="_blank">Laposta dashboard</a> under Access &amp; Subscription → Links - API.',
      'connections' => [
        'api-key' => []
      ]
    ],
    'member_list_id' => [
      'label' => 'List',
      'type' => 'yooessentials-async-field',
      'watch' => 'auth',
      'enable' => 'auth',
      'endpoint' => 'yooessentials/integration/laposta/lists',
      'description' => 'The list to subscribe the member to.',
      'source' => true
    ],
    'member_email' => [
      'label' => 'Email Address',
      'description' => 'The email address of the subscriber.',
      'source' => true,
      'enable' => 'member_list_id'
    ],
    'member_ip' => [
      'label' => 'IP Address',
      'description' => 'The IP address from which the subscriber is registered. Leave empty to use the visitor\'s current IP address.',
      'source' => true,
      'enable' => 'member_list_id'
    ],
    'member_source_url' => [
      'label' => 'Source URL',
      'description' => 'The URL from which the subscriber is registered.',
      'source' => true,
      'enable' => 'member_list_id'
    ],
    'option_upsert' => [
      'text' => 'Update subscriber if already exists',
      'type' => 'checkbox',
      'enable' => 'member_list_id'
    ],
    'option_suppress_reactivation' => [
      'text' => 'Suppress reactivation',
      'type' => 'checkbox',
      'enable' => 'member_list_id'
    ],
    'option_suppress_email_notification' => [
      'text' => 'Suppress email notification',
      'type' => 'checkbox',
      'enable' => 'member_list_id'
    ],
    'option_ignore_doubleoptin' => [
      'text' => 'Ignore double opt-in',
      'type' => 'checkbox',
      'enable' => 'member_list_id'
    ],
    'custom_fields' => [
      'label' => 'Custom Fields',
      'type' => 'yooessentials-dataset-mapping',
      'endpoint' => 'yooessentials/integration/laposta/fields',
      'watch' => 'member_list_id',
      'enable' => 'member_list_id',
      'panel' => 'laposta-fields-{type}',
      'panelFallback' => 'laposta-fields-field',
      'description' => 'Map subscriber\'s custom fields to static or dynamic values. Only enabled fields will be processed.'
    ],
    'name' => $config->get('yooessentials.form.fields.action_name'),
    'status' => $config->get('yooessentials.form.fields.action_status'),
    'continue_on_error' => $config->get('yooessentials.form.fields.action_continue_on_error'),
    'conditions' => $config->get('yooessentials.form.fields.action_conditions')
  ],
  'fieldset' => [
    'default' => [
      'type' => 'tabs',
      'fields' => [[
          'title' => 'Subscriber',
          'fields' => ['auth','member_list_id','option_upsert','option_suppress_reactivation','option_suppress_email_notification','option_ignore_doubleoptin','member_email','member_ip','member_source_url','custom_fields']
        ],[
          'title' => 'Advanced',
          'fields' => ['name','status','continue_on_error','conditions']
        ]]
    ]
  ],
  'panels' => [
    'laposta-fields-field' => [
      'fields' => [
        'value' => [
          'label' => 'Value',
          'source' => true
        ]
      ]
    ],
    'laposta-fields-number' => [
      'fields' => [
        'value' => [
          'label' => 'Value',
          'type' => 'number',
          'description' => 'A numeric value.',
          'source' => true
        ]
      ]
    ],
    'laposta-fields-date' => [
      'fields' => [
        'value' => [
          'label' => 'Value',
          'source' => true,
          'description' => 'Date formatted as <code>YYYY-MM-DD</code>.'
        ]
      ]
    ],
    'laposta-fields-select' => [
      'fields' => [
        'value' => [
          'label' => 'Value',
          'source' => true,
          'description' => 'For single-select, provide the option value. For multi-select, provide comma-separated values.'
        ]
      ]
    ]
  ]
];
