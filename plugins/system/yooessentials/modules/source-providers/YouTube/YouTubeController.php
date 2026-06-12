<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\YouTube;

use function YOOtheme\app;
use YOOtheme\Http\Request;
use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\Integrations\YouTube\Api\YouTubeApiInterface;
use ZOOlanders\YOOessentials\Auth\AuthManager;
use ZOOlanders\YOOessentials\Source\Resolver\LoadsSourceFromArgs;

class YouTubeController
{
    use LoadsSourceFromArgs;

    public function presave(Request $request, Response $response)
    {
        $form = $request->getParam('form');
        $key = $form['api_key'] ?? null;
        $account = $form['account'] ?? null;
        $provider = $form['provider'] ?? null;
        $channelId = $form['channel_id'] ?? null;
        $playlistId = $form['playlist_id'] ?? null;

        if ($provider === 'youtube' || $provider === 'youtube-channel') {
            if (!$key) {
                return $response->withJson('API Key must be specified.', 400);
            }

            if ($provider === 'youtube-channel' && !$channelId) {
                return $response->withJson('Channel must be specified.', 400);
            }
        }

        if ($provider === 'youtube-my-channel' || $provider === 'youtube-my-playlist') {
            if ($provider === 'youtube-channel' && !$account) {
                return $response->withJson('Account must be specified.', 400);
            }

            if ($provider === 'youtube-my-playlist' && !$playlistId) {
                return $response->withJson('Playlist must be specified.', 400);
            }
        }

        return $response->withJson(200);
    }

    public function myChannels(Request $request, Response $response)
    {
        $form = $request->getParam('form');

        try {
            $api = $this->initApi($form);
            $channels = $api->channels(['mine' => true, 'maxResults' => 50, 'part' => 'snippet,statistics,status']);

            $result = array_map(fn ($channel) => [
                'value' => $channel['id'],
                'text' => $channel['snippet']['title'],
                'meta' => [
                    'id' => $channel['id'],
                    'videos' => $channel['statistics']['videoCount'],
                    'privacy' => $channel['status']['privacyStatus'],
                ],
            ], $channels);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function myPlaylists(Request $request, Response $response)
    {
        $form = $request->getParam('form');

        try {
            $api = $this->initApi($form);
            $playlists = $api->playlists(['mine' => true, 'maxResults' => 50, 'part' => 'snippet,contentDetails,status']) ?? [];

            $result = array_map(fn ($playlist) => [
                'value' => $playlist['id'],
                'text' => $playlist['snippet']['title'],
                'meta' => [
                    'id' => $playlist['id'],
                    'videos' => $playlist['contentDetails']['itemCount'],
                    'privacy' => $playlist['status']['privacyStatus'],
                ],
            ], $playlists);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function channelPlaylists(Request $request, Response $response)
    {
        /** @var YouTubeSource */
        $source = self::loadSource($request->getParsedBody(), YouTubeSource::class);

        try {
            $playlists =
                $source->api()->playlists([
                    'channelId' => $source->channel,
                    'maxResults' => 50,
                    'part' => 'snippet,contentDetails,status',
                ]);

            $result = array_map(fn ($playlist) => [
                'value' => $playlist['id'],
                'text' => $playlist['snippet']['title'],
                'meta' => [
                    'id' => $playlist['id'],
                    'videos' => $playlist['contentDetails']['itemCount'],
                    'privacy' => $playlist['status']['privacyStatus'],
                ],
            ], $playlists);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function channelVideos(Request $request, Response $response)
    {
        try {
            /** @var YouTubeSource */
            $source = self::loadSource($request->getParsedBody(), YouTubeSource::class);

            $items = $source->api()->channelVideos($source->channel, ['part' => 'snippet']);

            $result = array_map(fn ($item) => [
                'value' => $item['id'],
                'text' => $item['snippet']['title'] ?? '',
                'meta' => $item['snippet']['description'] ?: $item['id'],
            ], $items);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    public function playlistVideos(Request $request, Response $response)
    {
        try {
            /** @var YouTubeSource */
            $source = self::loadSource($request->getParsedBody(), YouTubeSource::class);

            $items = $source->api()->playlistVideos($source->playlist);

            $result = array_map(fn ($item) => [
                'value' => $item['id'],
                'text' => $item['snippet']['title'] ?? '',
                'meta' => $item['snippet']['description'] ?: $item['id'],
            ], $items);

            return $response->withJson($result, 200);
        } catch (\Throwable $e) {
            return $response->withJson($e->getMessage(), 400);
        }
    }

    protected function initApi(array $data): YouTubeApiInterface
    {
        $account = $data['account'] ?? null;

        if (!$account) {
            throw new \Exception('Account must be specified.');
        }

        $authManager = app(AuthManager::class);
        $auth = $authManager->auth($account);

        if (!$auth) {
            throw new \Exception('Invalid Auth.');
        }

        if (!$auth->accessToken ?? false) {
            throw new \Exception('Account Token is invalid.');
        }

        return app(YouTubeApiInterface::class)->withAccessToken($auth->accessToken());
    }
}
