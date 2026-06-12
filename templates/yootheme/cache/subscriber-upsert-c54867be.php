<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/form-action/actions/MailerLite/subscriber-upsert.json

return [
  'name' => 'mailerlite-subscriber-upsert',
  'title' => 'Upsert Subscriber',
  'description' => 'Create or Update a MailerLite subscriber',
  'group' => 'marketing',
  'collection' => 'MailerLite',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/MailerLite/icon.svg', $file),
  'fields' => [
    'auth' => [
      'label' => 'Authentication',
      'type' => 'yooessentials-connected-auth',
      'description' => 'To use the MailerLite API, authentication is required. Please provide your API Token, which you can generate in the <a href="https://dashboard.mailerlite.com/integrations/api" target="_blank">MailerLite dashboard</a>.',
      'connections' => [
        'api-key' => []
      ]
    ],
    'subscriber_email' => [
      'label' => 'Email',
      'description' => 'Subscriber\'s email address.',
      'source' => true,
      'enable' => 'auth'
    ],
    'subscriber_status' => [
      'label' => 'Status',
      'type' => 'select',
      'description' => 'Subscriber status. If the subscriber is currently unsubscribed, bounced, or marked as junk, their status cannot be changed via this action. To reactivate such subscribers, use the MailerLite app, form, or landing page.',
      'options' => [[
          'value' => '',
          'text' => 'Keep Current'
        ],[
          'value' => 'active',
          'text' => 'Active'
        ],[
          'value' => 'unsubscribed',
          'text' => 'Unsubscribed'
        ],[
          'value' => 'unconfirmed',
          'text' => 'Unconfirmed'
        ],[
          'value' => 'bounced',
          'text' => 'Bounced'
        ],[
          'value' => 'junk',
          'text' => 'Junk'
        ]],
      'source' => true,
      'enable' => 'auth'
    ],
    'subscriber_subscribed_at' => [
      'label' => 'Subscribed At',
      'description' => 'Date when subscriber subscribed. Format <coce>yyyy-MM-dd HH:mm:ss</code>. Leave empty for current time.',
      'source' => true,
      'enable' => 'auth'
    ],
    'subscriber_ip_address' => [
      'label' => 'IP Address',
      'description' => 'IP address of the subscriber.',
      'source' => true,
      'enable' => 'auth'
    ],
    'subscriber_opted_in_at' => [
      'label' => 'Opted In At',
      'description' => 'Date when subscriber opted in. Format <coce>yyyy-MM-dd HH:mm:ss</code>.',
      'source' => true,
      'enable' => 'auth'
    ],
    'subscriber_optin_ip' => [
      'label' => 'Opt-in IP',
      'description' => 'IP address used when subscriber opted in.',
      'source' => true,
      'enable' => 'auth'
    ],
    'subscriber_groups' => [
      'enable' => 'auth',
      'label' => 'Groups',
      'type' => 'yooessentials-async-field',
      'endpoint' => 'yooessentials/integration/mailerlite/groups',
      'description' => 'Groups to which to add the subscriber, if already added to a group it will not be removed by omission.',
      'source' => true,
      'attrs' => [
        'multiple' => true
      ]
    ],
    'subscriber_fields' => [
      'label' => 'Custom Fields',
      'enable' => 'auth',
      'type' => 'yooessentials-dataset-mapping',
      'endpoint' => 'yooessentials/integration/mailerlite/fields',
      'panel' => 'mailerlite-fields-{type}',
      'panelFallback' => 'mailerlite-fields-field',
      'description' => 'Map subscriber\'s custom fields to static or dynamic values. Only enabled fields will be processed. If content has already been mapped to a field it will not be removed by omission.'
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
          'fields' => ['auth','subscriber_email','subscriber_status','subscriber_groups','subscriber_ip_address','subscriber_subscribed_at','subscriber_opted_in_at','subscriber_optin_ip','subscriber_fields']
        ],[
          'title' => 'Advanced',
          'fields' => ['name','status','continue_on_error','conditions']
        ]]
    ]
  ],
  'panels' => [
    'mailerlite-fields-field' => [
      'fields' => [
        'value' => [
          'label' => 'Value',
          'source' => true
        ]
      ]
    ],
    'mailerlite-fields-boolean' => [
      'fields' => [
        'value' => [
          'label' => 'Value',
          'description' => 'A boolean type value.',
          'source' => true
        ]
      ]
    ],
    'mailerlite-fields-number' => [
      'fields' => [
        'value' => [
          'label' => 'Value',
          'type' => 'number',
          'description' => 'A number type value.',
          'source' => true
        ]
      ]
    ],
    'mailerlite-fields-date' => [
      'fields' => [
        'value' => [
          'label' => 'Value',
          'source' => true,
          'description' => 'Date formatted as <code>yyyy-MM-dd</code>.'
        ]
      ]
    ]
  ]
];
