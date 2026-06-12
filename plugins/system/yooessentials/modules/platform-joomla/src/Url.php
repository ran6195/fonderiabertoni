<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Joomla;

use Joomla\CMS\Router\Route;
use ZOOlanders\YOOessentials\UrlInterface;

class Url extends \YOOtheme\Url implements UrlInterface
{
    public function cmsRoute(string $url, bool $xhtml = true, int $tls = UrlInterface::TLS_IGNORE, bool $absolute = false): string
    {
        $position = stripos($url, 'index.php?');
        if ($position === 0 || $position === 1) {
            return Route::_($url, $xhtml, $tls, $absolute);
        }

        return $url;
    }
}
