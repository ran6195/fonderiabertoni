<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\Laposta;

use YOOtheme\Http\Request;
use YOOtheme\Http\Response;

class LapostaController
{
    use InteractsWithApi;

    public function lists(Request $request, Response $response)
    {
        $form = $request->getParam('form');
        $auth = $form['auth'] ?? '';

        if (!$auth) {
            return $response->withJson('Auth argument is missing.', 400);
        }

        try {
            $api = self::getApiInstance($auth);

            $items = $api->listLists();

            $options = array_values(array_map(fn ($item) => [
                'value' => $item['list']['list_id'] ?? '',
                'text' => $item['list']['name'] ?? '',
            ], $items));

            $field = [
                'type' => 'select',
                'options' => $options,
            ];

            return $response->withJson($field, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function fields(Request $request, Response $response)
    {
        $form = $request->getParam('form');
        $auth = $form['auth'] ?? '';
        $listId = $form['member_list_id'] ?? '';

        if (!$auth) {
            return $response->withJson('Auth argument is missing.', 400);
        }

        if (!$listId) {
            return $response->withJson('List argument is missing.', 400);
        }

        try {
            $api = self::getApiInstance($auth);

            $items = $api->listFields($listId);

            $mapped = array_values(array_filter(array_map(function ($item) {
                $field = $item['field'] ?? $item;
                $datatype = $field['datatype'] ?? 'text';

                $id = $field['custom_name'] ?? ($field['field_id'] ?? '');

                // Skip fields that do not have any usable identifier
                if ($id === '') {
                    return null;
                }

                return [
                    'id' => $id,
                    'title' => $field['name'] ?? '',
                    'type' => $this->mapFieldType($datatype),
                    'meta' => ['type' => $datatype],
                ];
            }, $items)));

            return $response->withJson($mapped, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    private function mapFieldType(string $datatype): string
    {
        return match ($datatype) {
            'numeric' => 'number',
            'date' => 'date',
            'select_single', 'select_multiple' => 'select',
            default => 'text',
        };
    }
}
