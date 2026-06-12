<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/form-action/actions/MailerLite/subscriber-delete.json

return [
  'name' => 'mailerlite-subscriber-delete',
  'title' => 'Delete Subscriber',
  'description' => 'Delete or forget a MailerLite subscriber',
  'group' => 'marketing',
  'collection' => 'MailerLite',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/MailerLite/icon.svg', $file),
  'fields' => [
    'auth' => [
      'label' => 'Authentication',
      'type' => 'yooessentials-connected-auth',
      'description' => 'To use the MailerLite API, authentication is required. Please provide your API Token, which you can generate in the <a href="https://dashboard.mailerlite.com/integrations/api" target="_blank">MailerLite dashboard</a>.',
      'connections' => [
        'api-key' => []
      ]
    ],
    'subscriber_email' => [
      'label' => 'Email Address',
      'description' => 'Email address of the subscriber to delete. The subscriber\'s information is still kept in case they re-subscribe to your list.',
      'source' => true,
      'enable' => 'auth'
    ],
    'forget' => [
      'type' => 'checkbox',
      'text' => 'Forget subscriber',
      'description' => 'Forgotten subscribers will be removed from your account and all their information will be completely deleted in 30 days. This feature is GDPR compliant.',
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
          'fields' => ['auth','subscriber_email','forget']
        ],[
          'title' => 'Advanced',
          'fields' => ['name','status','continue_on_error','conditions']
        ]]
    ]
  ]
];
