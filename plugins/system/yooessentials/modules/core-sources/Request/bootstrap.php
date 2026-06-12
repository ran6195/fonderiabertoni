<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Sources\Request;

return [
    'events' => [
        'source.init' => [
            // Higher than 50 to allow loading always, and not being cached by ytp
            SourceListener::class => ['initSource', 61],
        ],
    ],
];
