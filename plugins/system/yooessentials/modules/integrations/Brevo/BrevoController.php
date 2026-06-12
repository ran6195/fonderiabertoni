<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\Brevo;

use YOOtheme\Str;
use YOOtheme\Http\Request;
use YOOtheme\Http\Response;

class BrevoController
{
    use InteractsWithApi;

    public function contactLists(Request $request, Response $response)
    {
        $form = $request->getParam('form');
        $auth = $form['auth'] ?? '';

        if (!$auth) {
            return $response->withJson('Auth argument is missing.', 400);
        }

        try {
            $api = self::getApiInstance($auth);

            $lists = $api->list('contacts/lists', [
                'limit' => 50,
            ])['lists'] ?? [];

            $options = array_values(array_map(fn ($list) => [
                'value' => $list['id'],
                'text' => $list['name'],
            ], $lists));

            $field = [
                'type' => 'select',
                'options' => $options,
            ];

            return $response->withJson($field, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function contactAttributes(Request $request, Response $response)
    {
        $excludedTypes = ['user'];
        $excludedFields = [
            'CONTACT_ID',
            'EMAIL',
            'LASTNAME',
            'FIRSTNAME',
            'SMS',
            'WHATSAPP',
            'LANDLINE_NUMBER',
            'OPT_IN',
            'DOUBLE_OPT-IN',
            'CONTACT_TIMEZONE',
            'EXT_ID',
            'JOB_TITLE',
            'LINKEDIN',
            'BLACKLIST',
            'READERS',
            'CLICKERS',
        ];

        $form = $request->getParam('form');
        $auth = $form['auth'] ?? '';

        if (!$auth) {
            return $response->withJson('Auth argument is missing.', 400);
        }

        try {
            $api = self::getApiInstance($auth);

            $fields = $api->list('contacts/attributes', [
                'limit' => 50,
            ])['attributes'] ?? [];

            $filtered = array_filter($fields, fn ($item) => !in_array($item['name'], $excludedFields, true));
            $filtered = array_filter($filtered, fn ($item) => !in_array($item['type'] ?? '', $excludedTypes, true));
            $filtered = array_values($filtered);

            $fields = array_map(function ($field) {
                $type = $field['type'] ?? 'text';

                return [
                    'id' => $field['name'],
                    'title' => Str::titleCase(str_replace('_', ' ', $field['name'])),
                    'type' => $type,
                    'meta' => ['type' => $type],
                ];
            }, $filtered);

            return $response->withJson($fields, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function emailTemplates(Request $request, Response $response)
    {
        $form = $request->getParam('form');
        $auth = $form['auth'] ?? '';

        if (!$auth) {
            return $response->withJson('Auth argument is missing.', 400);
        }

        try {
            $api = self::getApiInstance($auth);

            $templates = $api->list('smtp/templates')['templates'] ?? [];

            $templates = array_values(array_map(function ($tmpl) {
                $isActive = isset($tmpl['isActive']) && !$tmpl['isActive'];

                return [
                    'value' => $tmpl['id'],
                    'text' => $tmpl['name'],
                    'meta' => "#{$tmpl['id']}" . (!$isActive ? ' (Inactive)' : '') . " {$tmpl['subject']}",
                ];
            }, $templates));

            return $response->withJson($templates, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }
}
