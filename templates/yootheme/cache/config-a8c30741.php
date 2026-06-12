<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/form-action/actions/Download/config.json

return [
  'name' => 'download',
  'title' => 'Download File',
  'description' => 'Trigger a file download',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/form-action/actions/Download/icon.svg', $file),
  'group' => 'misc',
  'fields' => [
    'file' => [
      'label' => 'File',
      'description' => 'Pick or input a file to be downloaded.',
      'type' => 'yooessentials-file',
      'mode' => 'file',
      'source' => true,
      'formPlaceholder' => true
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
          'fields' => ['file']
        ],[
          'title' => 'Advanced',
          'fields' => ['name','status','continue_on_error','conditions']
        ]]
    ]
  ]
];
