<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\MailerLite;

return [
    'services' => [
        Api\MailerLiteApiInterface::class => Api\MailerLiteApi::class,
    ],

    'routes' => [
        [
            'post',
            'yooessentials/integration/mailerlite/groups',
            MailerLiteController::class . '@groups',
        ],
        [
            'post',
            'yooessentials/integration/mailerlite/fields',
            MailerLiteController::class . '@fields',
        ]
    ],
];
