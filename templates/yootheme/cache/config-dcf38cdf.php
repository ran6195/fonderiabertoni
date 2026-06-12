<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/source-providers/GoogleCalendar/config.json

return [
  'name' => 'google-calendar',
  'title' => 'Google Calendar',
  'description' => 'Source based on a Google Calendar',
  'group' => 'misc',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/integrations/GoogleCalendar/icon.svg', $file),
  'endpoints' => [
    'presave' => 'yooessentials/source/google/calendar'
  ],
  'fields' => [
    'name' => $config->get('yooessentials.source.fields.name'),
    'description' => $config->get('yooessentials.source.fields.description'),
    'status' => $config->get('yooessentials.source.fields.status'),
    'account' => [
      'label' => 'Account',
      'type' => 'yooessentials-connected-auth',
      'connections' => [
        'google' => ['https://www.googleapis.com/auth/calendar.readonly','https://www.googleapis.com/auth/calendar.events.readonly']
      ],
      'description' => 'The Google account with which to access the resources.'
    ],
    'calendar' => [
      'label' => 'Calendar',
      'type' => 'yooessentials-select-dropdown-async',
      'description' => 'The Calendar from which events to feed the source.',
      'endpoint' => 'yooessentials/source/google/calendar/calendars',
      'enable' => 'account',
      'watch' => 'account'
    ],
    'cache_default' => $config->get('yooessentials.source.fields.cache_default_limited')
  ]
];
