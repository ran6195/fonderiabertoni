<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Icon;

return [
    'extend' => [
        IconLoader::class => function (IconLoader $loader, $app) {
            $loader->registerCollections('~yooessentials/modules/icon-collections/*/*.json');
        },
    ],
];
