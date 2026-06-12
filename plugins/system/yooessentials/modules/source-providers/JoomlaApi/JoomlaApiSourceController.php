<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\JoomlaApi;

use YOOtheme\Http\Request;
use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\Source\Resolver\LoadsSourceFromArgs;

class JoomlaApiSourceController
{
    use LoadsSourceFromArgs;

    public function presave(Request $request, Response $response)
    {
        $form = $request('form');
        $url = $form['url'] ?? null;

        try {
            if (!$url) {
                throw new \InvalidArgumentException('Missing Site URL');
            }

            $form['url'] = trim((string) $url, ' /');

            if (!filter_var($form['url'], FILTER_VALIDATE_URL)) {
                throw new \InvalidArgumentException('Invalid Site URL');
            }

            return $response->withJson($form, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function articles(Request $request, Response $response)
    {
        return $this->listItems($request, $response, fn ($source, $search) => $source->api()->articles([
            'filter' => ['search' => $search],
            'list' => ['direction' => 'asc'],
        ]));
    }

    public function categories(Request $request, Response $response)
    {
        return $this->listItems($request, $response, fn ($source, $search) => $source->api()->categories([
            'filter' => ['search' => $search],
        ]));
    }

    public function tags(Request $request, Response $response)
    {
        return $this->listItems($request, $response, fn ($source, $search) => $source->api()->tags([
            'filter' => ['search' => $search],
        ]));
    }

    public function users(Request $request, Response $response)
    {
        return $this->listItems($request, $response, fn ($source, $search) => $source->api()->users([
            'filter' => ['search' => $search],
        ]), 'name', 'username');
    }

    public function usersGroups(Request $request, Response $response)
    {
        return $this->listItems($request, $response, fn ($source, $search) => $source->api()->usersGroups());
    }

    private function listItems(
        Request $request,
        Response $response,
        callable $fetch,
        string $labelAttr = 'title',
        string $metaAttr = 'alias',
    ) {
        $search = $request->getParam('query') ?? '';

        try {
            /** @var JoomlaApiSource $source */
            $source = self::loadSource($request->getParsedBody(), JoomlaApiSource::class);

            $items = $fetch($source, $search);

            $result = array_map(function ($item) use ($labelAttr, $metaAttr) {
                $meta = $item['attributes'][$metaAttr] ?? '';
                $label = $item['attributes'][$labelAttr] ?? $meta;

                return [
                    'text' => $label,
                    'value' => $item['id'],
                    'meta' => "#{$item['id']} {$meta}",
                ];
            }, $items);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }
}
