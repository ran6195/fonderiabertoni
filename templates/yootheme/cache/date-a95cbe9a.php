<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/core-condition-rules/Datetime/config/date.json

return [
  'name' => 'yooessentials_access_date',
  'title' => 'Date',
  'group' => 'datetime',
  'collection' => 'Date & Time',
  'collectionDescription' => 'Validates against date and time.',
  'description' => 'Validates against the current date.',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/core-condition-rules/Datetime/assets/date.svg', $file),
  'fields' => [
    '_range' => [
      'description' => 'The start and end date in <code>Y-m-d</code> format.',
      'type' => 'grid',
      'width' => '1-2',
      'fields' => [
        'publish_up' => [
          'label' => 'From',
          'type' => 'yooessentials-date',
          'source' => true,
          'small' => true
        ],
        'publish_down' => [
          'label' => 'Until',
          'type' => 'yooessentials-date',
          'source' => true,
          'small' => true
        ]
      ]
    ]
  ]
];
