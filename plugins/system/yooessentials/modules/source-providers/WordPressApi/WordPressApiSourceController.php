<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\WordPressApi;

use YOOtheme\Http\Request;
use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\Source\Resolver\LoadsSourceFromArgs;

class WordPressApiSourceController
{
    use LoadsSourceFromArgs;

    public function presave(Request $request, Response $response)
    {
        $form = $request('form');
        $url = $form['url'] ?? null;

        try {
            if ($url) {
                // cleanup
                $form['url'] = trim((string) $url, ' /');
            } else {
                throw new \InvalidArgumentException('Missing Site URL');
            }

            return $response->withJson($form, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function posts(Request $request, Response $response)
    {
        $query = $request->getParam('query') ?? '';

        try {
            /** @var WordPressApiSource $source */
            $source = self::loadSource($request->getParsedBody(), WordPressApiSource::class);

            $items = $source->api()->list('posts', ['search' => $query, 'order' => 'asc']);

            $result = array_map(function ($item) {
                $title = $item['title']['rendered'] ?? $item['slug'];

                return [
                    'value' => $item['id'],
                    'text' => $title,
                    'meta' => "#{$item['id']} {$item['slug']}"
                ];
            }, $items);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function postsSlugs(Request $request, Response $response)
    {
        $query = $request->getParam('query') ?? '';

        try {
            /** @var WordPressApiSource $source */
            $source = self::loadSource($request->getParsedBody(), WordPressApiSource::class);

            $items = $source->api()->list('posts', ['search' => $query, 'order' => 'asc']);

            $result = array_map(fn ($item) => [
                'value' => $item['slug'],
                'text' => $item['slug'],
                'meta' => "#{$item['id']} {$item['slug']}"
            ], $items);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function pages(Request $request, Response $response)
    {
        $query = $request->getParam('query') ?? '';

        try {
            /** @var WordPressApiSource $source */
            $source = self::loadSource($request->getParsedBody(), WordPressApiSource::class);

            $items = $source->api()->list('pages', ['search' => $query, 'order' => 'asc']);

            $result = array_map(function ($item) {
                $title = $item['title']['rendered'] ?? $item['slug'];

                return [
                    'value' => $item['id'],
                    'text' => $title,
                    'meta' => "#{$item['id']} {$item['slug']}"
                ];
            }, $items);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function pagesSlugs(Request $request, Response $response)
    {
        $query = $request->getParam('query') ?? '';

        try {
            /** @var WordPressApiSource $source */
            $source = self::loadSource($request->getParsedBody(), WordPressApiSource::class);

            $items = $source->api()->list('pages', ['search' => $query, 'order' => 'asc']);

            $result = array_map(fn ($item) => [
                'value' => $item['slug'],
                'text' => $item['slug'],
                'meta' => "#{$item['id']} {$item['slug']}"
            ], $items);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function tags(Request $request, Response $response)
    {
        $query = $request->getParam('query') ?? '';

        try {
            /** @var WordPressApiSource $source */
            $source = self::loadSource($request->getParsedBody(), WordPressApiSource::class);

            $items = $source->api()->list('tags', ['search' => $query, 'order' => 'asc']);

            $result = array_map(function ($item) {
                $name = $item['name'] ?? $item['slug'];

                return [
                    'value' => $item['id'],
                    'text' => $name,
                    'meta' => "#{$item['id']} {$item['slug']}",
                ];
            }, $items);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function tagsSlugs(Request $request, Response $response)
    {
        $query = $request->getParam('query') ?? '';

        try {
            /** @var WordPressApiSource $source */
            $source = self::loadSource($request->getParsedBody(), WordPressApiSource::class);

            $items = $source->api()->list('tags', ['search' => $query, 'order' => 'asc']);

            $result = array_map(fn ($item) => [
                'value' => $item['slug'],
                'text' => $item['slug'],
                'meta' => "#{$item['id']} {$item['slug']}"
            ], $items);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function categories(Request $request, Response $response)
    {
        $query = $request->getParam('query') ?? '';

        try {
            /** @var WordPressApiSource $source */
            $source = self::loadSource($request->getParsedBody(), WordPressApiSource::class);

            $items = $source->api()->list('categories', ['search' => $query, 'order' => 'asc']);

            $result = array_map(function ($item) {
                $name = $item['name'] ?? $item['slug'];

                return [
                    'value' => $item['id'],
                    'text' => $name,
                    'meta' => "#{$item['id']} {$item['slug']}",
                ];
            }, $items);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function categoriesSlugs(Request $request, Response $response)
    {
        $query = $request->getParam('query') ?? '';

        try {
            /** @var WordPressApiSource $source */
            $source = self::loadSource($request->getParsedBody(), WordPressApiSource::class);

            $items = $source->api()->list('categories', ['search' => $query, 'order' => 'asc']);

            $result = array_map(fn ($item) => [
                'value' => $item['slug'],
                'text' => $item['slug'],
                'meta' => "#{$item['id']} {$item['slug']}"
            ], $items);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function users(Request $request, Response $response)
    {
        $query = $request->getParam('query') ?? '';

        try {
            /** @var WordPressApiSource $source */
            $source = self::loadSource($request->getParsedBody(), WordPressApiSource::class);

            $items = $source->api()->list('users', ['search' => $query, 'order' => 'asc']);

            $result = array_map(function ($item) {
                $name = $item['name'] ?? $item['slug'];

                return [
                    'value' => $item['id'],
                    'text' => $name,
                    'meta' => "#{$item['id']} {$item['slug']}",
                ];
            }, $items);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function usersSlugs(Request $request, Response $response)
    {
        $query = $request->getParam('query') ?? '';

        try {
            /** @var WordPressApiSource $source */
            $source = self::loadSource($request->getParsedBody(), WordPressApiSource::class);

            $items = $source->api()->list('users', ['search' => $query, 'order' => 'asc']);

            $result = array_map(fn ($item) => [
                'value' => $item['slug'],
                'text' => $item['slug'],
                'meta' => "#{$item['id']} {$item['slug']}"
            ], $items);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function comments(Request $request, Response $response)
    {
        $query = $request->getParam('query') ?? '';

        try {
            /** @var WordPressApiSource $source */
            $source = self::loadSource($request->getParsedBody(), WordPressApiSource::class);

            $items = $source->api()->list('comments', ['search' => $query, 'order' => 'asc']);

            $result = array_map(function ($item) {
                $author = $item['author_name'] ?? '';
                $content = strip_tags($item['content']['rendered'] ?? '');

                return [
                    'value' => $item['id'],
                    'text' => mb_substr($content, 0, 100),
                    'meta' => "#{$item['id']} $author",
                ];
            }, $items);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function widgets(Request $request, Response $response)
    {
        try {
            /** @var WordPressApiSource $source */
            $source = self::loadSource($request->getParsedBody(), WordPressApiSource::class);

            $items = $source->api()->list('widgets');

            $result = array_map(fn ($item) => [
                'value' => $item['id'],
                'text' => $item['id'],
                'meta' => "{$item['id_base']} {$item['sidebar']}",
            ], $items);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function statuses(Request $request, Response $response)
    {
        try {
            /** @var WordPressApiSource $source */
            $source = self::loadSource($request->getParsedBody(), WordPressApiSource::class);

            $items = $source->api()->list('statuses');

            $result = array_map(fn ($item) => [
                'value' => $item['slug'],
                'text' => $item['name'],
            ], array_values($items));

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }
}
