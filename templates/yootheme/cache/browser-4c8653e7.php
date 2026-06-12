<?php // $file = /var/www/vhosts/fonderiabertoni.it/httpdocs/plugins/system/yooessentials/modules/core-condition-rules/Device/config/browser.json

return [
  'name' => 'yooessentials_access_browser',
  'title' => 'Browser',
  'group' => 'device',
  'description' => 'Validates against the browser.',
  'icon' => $filter->apply('url', '~yooessentials_url/modules/core-condition-rules/Device/assets/browser.svg', $file)
];
