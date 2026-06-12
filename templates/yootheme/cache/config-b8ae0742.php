<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/form-action/actions/Message/config.json

return [
  'name' => 'message',
  'title' => 'Display Message',
  'description' => 'Display a message in a modal',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/form-action/actions/Message/icon.svg', $file),
  'group' => 'basic',
  'fields' => [
    'content' => [
      'type' => 'editor',
      'mode' => 'text/html',
      'label' => 'Content',
      'description' => 'The content to display in the modal.',
      'source' => true,
      'formPlaceholder' => true
    ],
    'modal_center' => [
      'type' => 'checkbox',
      'text' => 'Vertically center the modal'
    ],
    'modal_stack' => [
      'type' => 'checkbox',
      'text' => 'Do not close other modals'
    ],
    'modal_onshown' => [
      'label' => 'After Show Script',
      'description' => 'Add custom JavaScript which runs after the modal was shown. The &lt;script&gt; tag is not needed. Available variables are <code>event</code>, <code>form</code>, <code>data</code> and <code>response</code> while <code>this</code> references the modal instance.',
      'source' => true,
      'type' => 'editor',
      'editor' => 'code',
      'mode' => 'javascript'
    ],
    'modal_onhidden' => [
      'label' => 'After Hide Script',
      'description' => 'Add custom JavaScript which runs after the modal was closed. The &lt;script&gt; tag is not needed. Available variables are <code>event</code>, <code>form</code>, <code>data</code> and <code>response</code> while <code>this</code> references the modal instance.',
      'source' => true,
      'type' => 'editor',
      'editor' => 'code',
      'mode' => 'javascript'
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
          'fields' => ['content','modal_center','modal_stack']
        ],[
          'title' => 'Hooks',
          'fields' => ['modal_onshown','modal_onhidden']
        ],[
          'title' => 'Advanced',
          'fields' => ['name','status','continue_on_error','conditions']
        ]]
    ]
  ]
];
