<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action;

use YOOtheme\Middleware;
use ZOOlanders\YOOessentials\Form\Http\FormSubmissionResponse;

class ActionMiddleware extends Middleware
{
    public function __construct(FormSubmissionResponse $response)
    {
        parent::__construct(fn () => $response, $response->submission()->form()->actions());
    }

    public function __invoke(...$arguments)
    {
        $callback = array_shift($this->stack);

        // add next() as last argument
        if ($this->stack) {
            $arguments[] = $this;
        }

        if (!$callback instanceof ActionInstance) {
            return $callback(...$arguments);
        }

        try {
            return $callback(...$arguments);
        } catch (\Throwable $e) {
            if (!$callback->shouldContinueOnError()) {
                throw $e;
            }

            /** @var FormSubmissionResponse $response */
            $response = $arguments[0];
            $next = $arguments[1];

            return $next($response->withExceptionLog($callback->action()->name(), $e));
        }
    }
}
