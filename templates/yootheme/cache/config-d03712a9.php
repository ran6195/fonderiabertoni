<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/form-action/actions/Group/config.json

return [
  'name' => 'group',
  'title' => 'Group',
  'group' => 'basic',
  'description' => 'Execute actions as a group',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/form-action/actions/Group/icon.svg', $file),
  'fields' => [
    'actions' => [
      'type' => 'yooessentials-form-actions',
      'txtAdd' => 'Add Action',
      'txtEmpty' => 'No actions yet.'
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
          'title' => 'Actions',
          'fields' => ['actions']
        ],[
          'title' => 'Advanced',
          'fields' => ['name','status','conditions','continue_on_error']
        ]]
    ]
  ]
];
