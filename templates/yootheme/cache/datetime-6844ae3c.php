<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/core-condition-rules/Datetime/config/datetime.json

return [
  'name' => 'yooessentials_access_datetime',
  'title' => 'Datetime',
  'group' => 'datetime',
  'collection' => 'Date & Time',
  'description' => 'Validates against the current date & time.',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/core-condition-rules/Datetime/assets/datetime.svg', $file),
  'fields' => [
    '_range' => [
      'description' => 'The start and end datetime in <code>Y-m-d H:i</code> format.',
      'type' => 'grid',
      'width' => '1-2',
      'fields' => [
        'publish_up' => [
          'label' => 'From',
          'type' => 'yooessentials-datetime',
          'source' => true,
          'small' => true,
          'valueFormat' => 'yyyy-MM-dd HH:mm',
          'displayFormat' => 'yyyy-MM-dd HH:mm'
        ],
        'publish_down' => [
          'label' => 'Until',
          'type' => 'yooessentials-datetime',
          'source' => true,
          'small' => true,
          'valueFormat' => 'yyyy-MM-dd HH:mm',
          'displayFormat' => 'yyyy-MM-dd HH:mm'
        ]
      ]
    ]
  ]
];
