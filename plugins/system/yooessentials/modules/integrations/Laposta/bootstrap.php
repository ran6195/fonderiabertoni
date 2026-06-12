<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\Laposta;

return [
    'services' => [
        Api\LapostaApiInterface::class => Api\LapostaApi::class,
    ],

    'routes' => [
        [
            'post',
            'yooessentials/integration/laposta/lists',
            LapostaController::class . '@lists',
        ],
        [
            'post',
            'yooessentials/integration/laposta/fields',
            LapostaController::class . '@fields',
        ],
    ],
];
