<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\GooglePlaces;

use function YOOtheme\app;
use YOOtheme\Http\Request;
use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\Auth\AuthManager;
use ZOOlanders\YOOessentials\Source\Resolver\LoadsSourceFromArgs;
use ZOOlanders\YOOessentials\Integrations\GooglePlaces\Api\GooglePlacesApiInterface;

class GooglePlacesSourceController
{
    use LoadsSourceFromArgs;

    public const PRESAVE_ENDPOINT = 'yooessentials/source/google-places';
    public const SEARCH_ENDPOINT = 'yooessentials/source/google-places/search';

    public function presave(Request $request, Response $response)
    {
        $form = $request->getParam('form') ?? [];
        $account = $form['account'] ?? null;
        $placeId = $form['placeId'] ?? null;

        try {
            if (!$account) {
                throw new \Exception('Account must be specified');
            }

            if (!$placeId) {
                throw new \Exception('Place must be specified');
            }
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }

        return $response->withJson(200);
    }

    public function search(Request $request, Response $response)
    {
        $form = $request->getParam('form');
        $search = $request->getParam('query');

        if (empty($search)) {
            return $response->withJson([], 200);
        }

        try {
            $authManager = app(AuthManager::class);
            $auth = $authManager->auth($form['account']);

            $api = app(GooglePlacesApiInterface::class)->withApiKey($auth->key);

            $places = $api->search($search);

            return $response->withJson(array_map(function (array $place) {
                return [
                    'text' => $place['displayName']['text'],
                    'value' => $place['id'],
                    'meta' => $place['formattedAddress'],
                ];
            }, $places), 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }
}
