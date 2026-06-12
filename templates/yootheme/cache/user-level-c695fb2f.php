<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/core-condition-rules-joomla/User/config/user-level.json

return [
  'name' => 'yooessentials_access_useraccess',
  'title' => 'User Level',
  'group' => 'site',
  'collection' => 'User',
  'description' => 'Validates against the current User Access Level.',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/core-condition-rules-joomla/User/assets/user-level.svg', $file)
];
