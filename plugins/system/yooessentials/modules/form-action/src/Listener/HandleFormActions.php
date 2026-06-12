<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action\Listener;

use ZOOlanders\YOOessentials\Form\Action\ActionMiddleware;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;

class HandleFormActions
{
    private static $registered = false;

    /**
     * @param FormSubmissionResponse $response
     * @param callable $next
     */
    public static function process($response, $next)
    {
        if (self::$registered) {
            return $next($response);
        }

        $form = $response->submission()->form();

        if ($form->hasExternalActionUrl()) {
            return $next($response);
        }

        $middleware = new ActionMiddleware($response);

        self::$registered = true;

        /** @var FormSubmissionResponse $response */
        return $next($middleware($response));
    }
}
