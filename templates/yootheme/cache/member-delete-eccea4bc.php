<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/form-action/actions/Laposta/member-delete.json

return [
  'name' => 'laposta-member-delete',
  'title' => 'Delete Subscriber',
  'description' => 'Delete a Laposta subscriber',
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
      'description' => 'The list from which to delete the subscriber.',
      'source' => true
    ],
    'member_email' => [
      'label' => 'Email Address',
      'description' => 'The email address or ID of the subscriber to delete.',
      'source' => true,
      'enable' => 'member_list_id'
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
          'fields' => ['auth','member_list_id','member_email']
        ],[
          'title' => 'Advanced',
          'fields' => ['name','status','continue_on_error','conditions']
        ]]
    ]
  ]
];
