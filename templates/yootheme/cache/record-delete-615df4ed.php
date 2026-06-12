<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/form-action/actions/Csv/record-delete.json

return [
  'name' => 'csv-record-delete',
  'title' => 'Delete Record',
  'description' => 'Delete a CSV file record',
  'group' => 'data',
  'collection' => 'CSV',
  'collectionDescription' => 'Delete CSV file records',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/form-action/actions/Csv/icon.svg', $file),
  'fields' => [
    'file' => [
      'label' => 'File',
      'description' => 'The CSV file where the submission data will be appended to.',
      'type' => 'yooessentials-file'
    ],
    'separator' => [
      'label' => 'Delimiter',
      'attrs' => [
        'placeholder' => ','
      ]
    ],
    'enclosure' => [
      'label' => 'Enclosure',
      'attrs' => [
        'placeholder' => '"'
      ]
    ],
    'column' => [
      'label' => 'Column',
      'attrs' => [
        'placeholder' => ''
      ]
    ],
    'value' => [
      'label' => 'Value',
      'source' => true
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
          'fields' => ['file',[
              'description' => 'The delimiter and enclosure characters the CSV file is formated with.',
              'name' => '_csv_format',
              'type' => 'grid',
              'width' => '1-2',
              'fields' => ['separator','enclosure']
            ],[
              'name' => '_update',
              'type' => 'grid',
              'width' => '1-2',
              'description' => 'The column and value that will identify the record to be deleted.',
              'fields' => ['column','value']
            ]]
        ],[
          'title' => 'Advanced',
          'fields' => ['name','status','continue_on_error','conditions']
        ]]
    ]
  ]
];
