<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\LinkedIn;

return [
    'routes' => [
        ['post', LinkedInController::PRESAVE_ENDPOINT, LinkedInController::class . '@presave'],
        ['post', LinkedInController::ORGS_ENDPOINT, LinkedInController::class . '@organizations']
    ],

    'yooessentials-sources' => [
        'linkedin' => LinkedInSource::class,
    ],
];
