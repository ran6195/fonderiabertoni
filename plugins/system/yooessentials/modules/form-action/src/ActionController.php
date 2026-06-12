<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Action;

use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\Form\Form;

class ActionController
{
    public const ACTIONS_URL = '/yooessentials/actions';

    public function actions(Response $response, Form $form)
    {
        return $response->withJson($form->actions());
    }
}
