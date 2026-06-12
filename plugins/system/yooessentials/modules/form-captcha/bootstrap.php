<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

use YOOtheme\Builder;

return [
    'extend' => [
        Builder::class => function (Builder $builder, $app) {
            foreach (glob(__DIR__ . '/elements/*/element.php') as $path) {
                $builder->addType('yooessentials_form_' . basename(dirname($path)), $path);
            }
        },
    ],
];
