<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/form-action/actions/Brevo/contact-upsert.json

return [
  'name' => 'brevo-contact-upsert',
  'title' => 'Upsert Contact',
  'description' => 'Create or Update a Brevo contact',
  'group' => 'marketing',
  'collection' => 'Brevo',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/Brevo/icon.svg', $file),
  'fields' => [
    'auth' => [
      'label' => 'Authentication',
      'type' => 'yooessentials-connected-auth',
      'description' => 'To use the Brevo REST API, authentication is required. Please provide your API Key, which you can generate in the <a href="https://app.brevo.com/settings/keys/api" target="_blank">Brevo dashboard</a>.',
      'connections' => [
        'api-key' => []
      ]
    ],
    'update_if_exists' => [
      'text' => 'Update contact if already exists',
      'type' => 'checkbox',
      'enable' => 'auth'
    ],
    'contact_listIds' => [
      'enable' => 'auth',
      'label' => 'Lists',
      'type' => 'yooessentials-async-field',
      'endpoint' => 'yooessentials/integration/brevo/lists',
      'description' => 'Lists to which to add the contact.',
      'source' => true,
      'attrs' => [
        'multiple' => true
      ]
    ],
    'contact_email' => [
      'label' => 'Email Address',
      'description' => 'Contact\'s email address.',
      'source' => true,
      'enable' => 'auth'
    ],
    'contact_attribute_lastname' => [
      'label' => 'Last Name',
      'source' => true,
      'enable' => 'auth'
    ],
    'contact_attribute_firstname' => [
      'label' => 'First Name',
      'source' => true,
      'enable' => 'auth'
    ],
    'contact_attribute_sms' => [
      'label' => 'SMS',
      'source' => true,
      'enable' => 'auth'
    ],
    'contact_attribute_whatsapp' => [
      'label' => 'WhatsApp',
      'source' => true,
      'enable' => 'auth'
    ],
    'contact_attribute_landline_number' => [
      'label' => 'Landline',
      'source' => true,
      'enable' => 'auth'
    ],
    'contact_attribute_contact_timezone' => [
      'label' => 'Timezone',
      'description' => 'Contact\'s timezone in <code>(GMT+02:00) Amsterdam</code> like format.',
      'source' => true,
      'enable' => 'auth'
    ],
    'contact_attribute_ext_id' => [
      'label' => 'Ext ID',
      'description' => 'Contact\'s ID created outside Brevo.',
      'source' => true,
      'enable' => 'auth'
    ],
    'contact_attribute_job_title' => [
      'label' => 'Job Title',
      'description' => 'Contact\'s job title.',
      'source' => true,
      'enable' => 'auth'
    ],
    'contact_attribute_linkedin' => [
      'label' => 'LinkedIn',
      'source' => true,
      'enable' => 'auth'
    ],
    'attributes' => [
      'label' => 'Custom Attributes',
      'enable' => 'auth',
      'type' => 'yooessentials-dataset-mapping',
      'endpoint' => 'yooessentials/integration/brevo/contact-attributes',
      'panel' => 'brevo-contact-attributes-{type}',
      'panelFallback' => 'brevo-contact-attributes-field',
      'description' => 'Map contact\'s custom attributes to static or dynamic values. Only enabled fields will be processed. To set custom attributes, visit the <a href="https://app.brevo.com/settings/attributes" target="_blank">Brevo dashboard</a>.'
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
          'fields' => ['auth','update_if_exists','contact_listIds','contact_email','contact_attribute_contact_timezone',[
              'name' => '_contact_attribute_lastname_firstname',
              'description' => 'Contact\'s first and last name.',
              'type' => 'grid',
              'width' => '1-2',
              'fields' => ['contact_attribute_firstname','contact_attribute_lastname']
            ],[
              'name' => '_contact_attribute_sms_landline',
              'description' => 'Contact\'s phone numbers, used for SMS and phone calls. Accepted formats <code>91xxxxxxxxxx</code>, <code>+91xxxxxxxxxx</code>, <code>0091xxxxxxxxxx</code>.',
              'type' => 'grid',
              'width' => '1-2',
              'fields' => ['contact_attribute_sms','contact_attribute_landline_number']
            ],[
              'name' => '_contact_attribute_whatsapp_linkedin',
              'description' => 'Contact\'s WhatsApp Number and LinkedIn URL.',
              'type' => 'grid',
              'width' => '1-2',
              'fields' => ['contact_attribute_whatsapp','contact_attribute_linkedin']
            ],'contact_attribute_job_title','contact_attribute_ext_id','attributes']
        ],[
          'title' => 'Advanced',
          'fields' => ['name','status','continue_on_error','conditions']
        ]]
    ]
  ],
  'panels' => [
    'brevo-contact-attributes-field' => [
      'fields' => [
        'value' => [
          'label' => 'Value',
          'source' => true
        ]
      ]
    ],
    'brevo-contact-attributes-boolean' => [
      'fields' => [
        'value' => [
          'label' => 'Value',
          'description' => 'A boolean type value.',
          'source' => true
        ]
      ]
    ],
    'brevo-contact-attributes-number' => [
      'fields' => [
        'value' => [
          'label' => 'Value',
          'type' => 'number',
          'description' => 'A number type value.',
          'source' => true
        ]
      ]
    ],
    'brevo-contact-attributes-date' => [
      'fields' => [
        'value' => [
          'label' => 'Value',
          'source' => true,
          'description' => 'Date formated as <code>Y-m-d</code>.'
        ]
      ]
    ]
  ]
];
