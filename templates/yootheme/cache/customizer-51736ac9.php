<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source/config/customizer.json

return [
  'panels' => [
    'yooessentials-advanced' => [
      'fields' => [
        '_addons' => [
          'fields' => [
            'source.state' => [
              'enable' => true
            ]
          ]
        ]
      ]
    ],
    'yooessentials-sources' => [
      'priority' => -10,
      'title' => 'Sources',
      'width' => 350
    ]
  ],
  'sections' => [
    'yooessentials' => [
      'items' => [
        'yooessentials-sources' => 'Sources'
      ]
    ]
  ]
];
