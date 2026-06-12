<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/core-debug/config/customizer.json

return [
  'panels' => [
    'yooessentials-advanced' => [
      'panels' => [
        'yooessentials-debug-panel' => [
          'title' => 'Debug',
          'fields' => [
            'debug.layout' => [
              'type' => 'checkbox',
              'text' => 'Enable Layout Debug',
              'default' => false,
              'description' => 'Enables a Layout Source button in the Builder section to view the layout source code.'
            ]
          ]
        ]
      ]
    ]
  ]
];
