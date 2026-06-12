<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\MailerLite;

use YOOtheme\Http\Request;
use YOOtheme\Http\Response;

class MailerLiteController
{
    use InteractsWithApi;

    public function groups(Request $request, Response $response)
    {
        $form = $request->getParam('form');
        $auth = $form['auth'] ?? '';

        if (!$auth) {
            return $response->withJson('Auth argument is missing.', 400);
        }

        try {
            $api = self::getApiInstance($auth);

            $result = $api->listGroups([
                'limit' => 100,
            ]);

            $groups = $result['data'] ?? [];

            $options = array_values(array_map(fn ($group) => [
                'value' => $group['id'],
                'text' => $group['name'],
            ], $groups));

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

        if (!$auth) {
            return $response->withJson('Auth argument is missing.', 400);
        }

        try {
            $api = self::getApiInstance($auth);

            $result = $api->listFields();
            $fields = $result['data'] ?? [];

            $mapped = array_map(function ($field) {
                $type = $this->mapFieldType($field['type'] ?? 'text');

                return [
                    'id' => $field['key'],
                    'title' => $field['name'],
                    'type' => $type,
                    'meta' => ['type' => $field['type'] ?? 'text'],
                ];
            }, $fields);

            return $response->withJson($mapped, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    private function mapFieldType(string $type): string
    {
        return match ($type) {
            'number' => 'number',
            'date' => 'date',
            'boolean' => 'boolean',
            default => 'text',
        };
    }
}
