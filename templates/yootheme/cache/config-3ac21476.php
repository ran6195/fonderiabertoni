<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/form-action/actions/Data/config.json

return [
  'name' => 'alter',
  'title' => 'Alter',
  'description' => 'Add or alter submission data',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/form-action/actions/Data/icon.svg', $file),
  'group' => 'basic',
  'fields' => [
    'data' => [
      'label' => 'Data',
      'type' => 'yooessentials-dataset',
      'description' => 'Data to add to the submission.',
      'txtEmpty' => 'No Data yet.',
      'panel' => [
        'title' => 'Data',
        'fields' => [
          'name' => [
            'label' => 'Name',
            'description' => 'The key name for the new value, if already exists it will be overwritten. Notice that you can reference this data entry in consequent actions using placeholders, e.g. <code>{dataname}</code>.'
          ],
          'value' => [
            'label' => 'Value',
            'source' => true,
            'formPlaceholder' => true,
            'description' => 'The data value.'
          ]
        ]
      ]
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
          'fields' => ['data']
        ],[
          'title' => 'Advanced',
          'fields' => ['name','status','continue_on_error','conditions']
        ]]
    ]
  ]
];
