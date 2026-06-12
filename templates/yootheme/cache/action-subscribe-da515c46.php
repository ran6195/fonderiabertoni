<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/form-action/actions/AcyMailing/action-subscribe.json

return [
  'name' => 'acymailing-subscribe',
  'title' => 'Subscribe',
  'description' => 'Create or update an AcyMailing list subscriber',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/AcyMailing/icon.svg', $file),
  'group' => 'marketing',
  'collection' => 'AcyMailing',
  'fields' => [
    'subscriber_email' => [
      'label' => 'Email',
      'description' => 'Subscriber\'s email address.',
      'source' => true
    ],
    'subscriber_name' => [
      'label' => 'Name',
      'description' => 'Subscriber\'s name, it will be autocreated from the email if omited.',
      'source' => true
    ],
    'subscriber_confirmed' => [
      'label' => 'Status',
      'type' => 'select',
      'description' => 'Subscriber\'s confirmation status.',
      'source' => true,
      'default' => 0,
      'options' => [
        'Unconfirmed' => 0,
        'Confirmed' => 1
      ]
    ],
    'subscriber_language' => [
      'label' => 'Language',
      'description' => 'Subscriber\'s preferred language in ISO 639-1 format with country code, e.g. <code>en-GB</code>.',
      'source' => true
    ],
    '_async_fields' => [
      'type' => 'yooessentials-async-fields',
      'endpoint' => 'yooessentials/integration/acymailing/lists'
    ],
    'custom_fields' => [
      'label' => 'Custom Fields',
      'type' => 'yooessentials-dataset-mapping',
      'endpoint' => 'yooessentials/integration/acymailing/custom-fields',
      'panel' => 'acymailing-field-{type}',
      'panelFallback' => 'acymailing-field',
      'description' => 'Set subscriber\'s custom fields data. Create and manage custom fields within AcyMailing to gather more information about the subscriber.'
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
          'title' => 'Action',
          'fields' => ['subscriber_email','subscriber_name','subscriber_confirmed','subscriber_language','_async_fields','custom_fields']
        ],[
          'title' => 'Advanced',
          'fields' => ['name','status','continue_on_error','conditions']
        ]]
    ]
  ],
  'panels' => [
    'acymailing-field' => [
      'fields' => [
        'value' => [
          'label' => 'Value',
          'source' => true
        ]
      ]
    ],
    'acymailing-field-date' => [
      'fields' => [
        'value' => [
          'label' => 'Value',
          'source' => true,
          'description' => 'Date formated as <code>Y-m-d</code>.'
        ]
      ]
    ]
  ]
];
