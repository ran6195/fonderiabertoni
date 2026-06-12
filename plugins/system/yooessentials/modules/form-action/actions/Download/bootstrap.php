<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action\Download;

return [
    'routes' => [
        ['get', DownloadActionController::DOWNLOAD_URL, DownloadActionController::class . '@download', ['allowed' => true]],
    ],

    'yooessentials-form-actions' => [
        DownloadAction::class => __DIR__ . '/config.json',
    ],
];
