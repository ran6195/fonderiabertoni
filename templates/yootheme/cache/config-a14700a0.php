<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/form-action/actions/Redirect/config.json

return [
  'name' => 'redirect',
  'title' => 'Redirect',
  'description' => 'Redirect the browser to a custom url',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/form-action/actions/Redirect/icon.svg', $file),
  'group' => 'misc',
  'fields' => [
    'redirect' => [
      'label' => 'Redirect To',
      'description' => 'Where should we redirect the user to.',
      'type' => 'link',
      'source' => true,
      'formPlaceholder' => true
    ],
    'blank' => [
      'text' => 'Redirect to a New Window',
      'type' => 'checkbox'
    ],
    'timeout' => [
      'label' => 'Timeout',
      'description' => 'Time to wait (secs) before triggering the redirect.',
      'attrs' => [
        'type' => 'number',
        'default' => '0'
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
          'fields' => ['redirect','blank','timeout']
        ],[
          'title' => 'Advanced',
          'fields' => ['name','status','continue_on_error','conditions']
        ]]
    ]
  ]
];
