<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/form-action/actions/Airtable/record-delete.json

return [
  'name' => 'airtable-record-delete',
  'title' => 'Delete Record',
  'description' => 'Delete an Airtable record',
  'group' => 'data',
  'collection' => 'Airtable',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/Airtable/icon.svg', $file),
  'fields' => [
    'auth' => [
      'label' => 'Authentication',
      'type' => 'yooessentials-connected-auth',
      'connections' => [
        'airtable-access-token' => []
      ],
      'description' => 'The Airtable authentication which to use for this action. Requires <code>data.records:write</code> and <code>schema.bases:read</code> permissions.'
    ],
    'base' => [
      'label' => 'Base',
      'type' => 'yooessentials-select-dropdown-async',
      'watch' => 'auth',
      'enable' => 'auth',
      'endpoint' => 'yooessentials/form/action/airtable/bases'
    ],
    'table' => [
      'label' => 'Table',
      'type' => 'yooessentials-select-dropdown-async',
      'watch' => 'auth,base',
      'enable' => 'base',
      'endpoint' => 'yooessentials/form/action/airtable/tables'
    ],
    'record' => [
      'label' => 'Record',
      'enable' => 'table',
      'source' => true,
      'description' => 'The ID of the record to delete.'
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
          'fields' => ['auth',[
              'name' => '_base_table',
              'type' => 'grid',
              'width' => '1-2',
              'description' => 'The Airtable base and table where to connect to.',
              'fields' => ['base','table']
            ],'record']
        ],[
          'title' => 'Advanced',
          'fields' => ['name','status','continue_on_error','conditions']
        ]]
    ]
  ]
];
