<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/core-condition-rules-joomla/User/config/user-group.json

return [
  'name' => 'yooessentials_access_usergroup',
  'title' => 'User Group',
  'group' => 'site',
  'collection' => 'User',
  'description' => 'Validates against the Current User Group.',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/core-condition-rules-joomla/User/assets/user-group.svg', $file)
];
