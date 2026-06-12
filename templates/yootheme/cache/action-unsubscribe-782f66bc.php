<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/form-action/actions/AcyMailing/action-unsubscribe.json

return [
  'name' => 'acymailing-unsubscribe',
  'title' => 'Unsubscribe',
  'description' => 'Unsubcribe an AcyMailing list subscriber',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/AcyMailing/icon.svg', $file),
  'group' => 'marketing',
  'collection' => 'AcyMailing',
  'fields' => [
    'subscriber_email' => [
      'label' => 'Email Address',
      'description' => 'Subscriber\'s email address.',
      'source' => true
    ],
    '_lists' => [
      'type' => 'yooessentials-async-fields',
      'endpoint' => 'yooessentials/integration/acymailing/lists'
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
          'fields' => ['subscriber_email','_lists']
        ],[
          'title' => 'Advanced',
          'fields' => ['name','status','continue_on_error','conditions']
        ]]
    ]
  ]
];
