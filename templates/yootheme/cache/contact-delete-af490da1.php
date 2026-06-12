<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/form-action/actions/Brevo/contact-delete.json

return [
  'name' => 'brevo-contact-delete',
  'title' => 'Delete Contact',
  'description' => 'Delete a Brevo contact',
  'group' => 'marketing',
  'collection' => 'Brevo',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/Brevo/icon.svg', $file),
  'fields' => [
    'auth' => [
      'label' => 'Authentication',
      'type' => 'yooessentials-connected-auth',
      'description' => 'Authentication is required for all Brevo REST API requests. Obtain an API Token from the Brevo dashboard.',
      'connections' => [
        'api-key' => []
      ]
    ],
    'contact_email' => [
      'label' => 'Email Address',
      'description' => 'Contact\'s email address.',
      'source' => true,
      'enable' => 'auth'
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
          'fields' => ['auth','contact_email']
        ],[
          'title' => 'Advanced',
          'fields' => ['name','status','continue_on_error','conditions']
        ]]
    ]
  ]
];
