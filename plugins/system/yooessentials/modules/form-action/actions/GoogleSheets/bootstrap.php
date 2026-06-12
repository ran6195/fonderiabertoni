<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action\GoogleSheets;

return [
    'yooessentials-form-actions' => [
        GoogleSheetsUpsertAction::class => __DIR__ . '/record-upsert.json',
        GoogleSheetsDeleteAction::class => __DIR__ . '/record-delete.json',
    ],
];
