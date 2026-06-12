<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials;

use YOOtheme\File;
use YOOtheme\Http\Response;

class CoreController
{
    public const GET_CHANGELOG_URL = 'yooessentials/changelog';

    public function getChangelog(Response $response): Response
    {
        return $response->withFile(File::get('~yooessentials/CHANGELOG.md'));
    }
}
