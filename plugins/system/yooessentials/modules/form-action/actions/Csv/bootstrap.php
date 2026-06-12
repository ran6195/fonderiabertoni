<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action\Csv;

return [
    'routes' => [
        ['post', CsvActionController::GET_COLUMNS_ENDPOINT, CsvActionController::class . '@getColumns'],
    ],

    'yooessentials-form-actions' => [
        CsvUpsertAction::class => __DIR__ . '/record-upsert.json',
        CsvDeleteAction::class => __DIR__ . '/record-delete.json',
    ],
];
