<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\GoogleSheets;

return [
    'routes' => [
        [
            'post',
            GoogleSheetsController::GET_SHEET_COLUMNS_ENDPOINT,
            GoogleSheetsController::class . '@getSheetColumns',
        ],
        [
            'post',
            GoogleSheetsController::GET_SPREADSHEET_LIST_ENDPOINT,
            GoogleSheetsController::class . '@getSpreadsheetList',
        ],
        [
            'post',
            GoogleSheetsController::GET_SPREADSHEET_SHEETS_ENDPOINT,
            GoogleSheetsController::class . '@getSpreadsheetSheetsList',
        ],
    ],

    'services' => [
        Api\GoogleSheetsApiInterface::class => Api\GoogleSheetsApi::class,
    ],
];
