<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Form\Source;

use YOOtheme\Builder\Source;
use YOOtheme\Http\Request;
use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\Form\Form;

class FormSourceController
{
    public const FIELDS_URL = 'yooessentials/form/schema';

    public function fields(Request $request, Response $response, Source $source)
    {
        $controls = $request->getParam('controls') ?? null;

        if (!$controls) {
            return $response->withJson('Missing Form Controls parameter.', 400);
        }

        $form = new Form('temp', ['controls' => $controls]);

        Type\FormQueryType::register($source, $form);

        $result = $source->queryIntrospection()->toArray();

        $schema = isset($result['data']) ? $result['data']['__schema'] : $result;

        return $response->withJson($schema, 200);
    }
}
