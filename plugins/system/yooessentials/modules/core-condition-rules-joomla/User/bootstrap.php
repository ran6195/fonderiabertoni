<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Condition\Joomla\Rule\User;

return [
    'yooessentials-condition-rules' => [
        UserRule::class => __DIR__ . '/config/user.json',
        UserLevelRule::class => __DIR__ . '/config/user-level.json',
        UserGroupRule::class => __DIR__ . '/config/user-group.json',
    ],
];
