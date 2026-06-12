<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/core-condition-rules-joomla/Language/config.json

return [
  'name' => 'yooessentials_access_language',
  'title' => 'Language',
  'group' => 'site',
  'description' => 'Validates against the site language.',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/core-condition-rules-joomla/Language/icon.svg', $file)
];
