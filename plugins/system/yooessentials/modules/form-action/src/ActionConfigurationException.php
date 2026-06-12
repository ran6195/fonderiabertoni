<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action;

use Exception;

class ActionConfigurationException extends Exception
{
    private ?Action $action = null;

    public static function create(Action $action, string $error, ?Exception $previous = null): self
    {
        return (new ActionConfigurationException($error, $previous ? $previous->getCode() : 0, $previous))
            ->forAction($action);
    }

    public function forAction(Action $action): self
    {
        $this->action = $action;

        return $this;
    }

    public function action(): ?Action
    {
        return $this->action;
    }
}
