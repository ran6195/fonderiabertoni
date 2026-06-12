<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

use YOOtheme\Builder;
use ZOOlanders\YOOessentials\Migration;

return [
    'extend' => [
        Builder::class => function (Builder $builder) {
            $elements = [
                'chart',
                'chart_data',
                'chart_dataset',
                'markdown',
                'social_sharing',
                'social_sharing_item',
                'social_sharing_copy_url',
                'social_sharing_mailto',
                'social_sharing_viber',
            ];

            foreach ($elements as $element) {
                $builder->addType("yooessentials_$element", __DIR__ . "/elements/{$element}/element.php");
            }
        },
    ],

    'yooessentials-migrations' => [
        Migration\Migration110\MigrateSocialSharingElement::class,
        Migration\Migration120\MigrateSocialSharingElement::class,
        Migration\Migration200\MigrateChartElement::class,
        Migration\Migration220\MigrateSocialSharingElement::class,
        Migration\Migration230\MigrateSocialSharingElement::class,
        Migration\Migration230\MigrateSocialSharingItemElement::class,
        Migration\Migration230\RenameSocialSharingItemElementProps::class,
    ]
];
