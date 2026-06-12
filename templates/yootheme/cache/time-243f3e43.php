<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/core-condition-rules/Datetime/config/time.json

return [
  'name' => 'yooessentials_access_time',
  'title' => 'Time',
  'group' => 'datetime',
  'collection' => 'Date & Time',
  'description' => 'Validates against the current time.',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/core-condition-rules/Datetime/assets/time.svg', $file),
  'fields' => [
    '_range' => [
      'description' => 'The start and end time in <code>H:i</code> format, interpreted in the system timezone.',
      'type' => 'grid',
      'width' => '1-2',
      'fields' => [
        'publish_up' => [
          'label' => 'From',
          'type' => 'yooessentials-time',
          'source' => true,
          'small' => true
        ],
        'publish_down' => [
          'label' => 'Until',
          'type' => 'yooessentials-time',
          'source' => true,
          'small' => true
        ]
      ]
    ]
  ]
];
