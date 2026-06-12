<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Joomla;

use Joomla\CMS\Http\HttpFactory;
use Joomla\Registry\Registry;
use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\HttpClientInterface;

class HttpClient extends \YOOtheme\Joomla\HttpClient implements HttpClientInterface
{
    public function patch($url, $data = null, $options = [])
    {
        $response = HttpFactory::getHttp(new Registry($options))->patch($url, $data);

        return (new Response($response->code, $response->headers))->write($response->body);
    }
}
