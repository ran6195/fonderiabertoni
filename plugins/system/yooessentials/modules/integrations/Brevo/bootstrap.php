<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\Brevo;

return [
    'services' => [
        Api\BrevoApiInterface::class => Api\BrevoApi::class,
    ],

    'routes' => [
        [
            'post',
            'yooessentials/integration/brevo/lists',
            BrevoController::class . '@contactLists',
        ],
        [
            'post',
            'yooessentials/integration/brevo/templates',
            BrevoController::class . '@emailTemplates',
        ],
        [
            'post',
            'yooessentials/integration/brevo/contact-attributes',
            BrevoController::class . '@contactAttributes',
        ]
    ],
];
