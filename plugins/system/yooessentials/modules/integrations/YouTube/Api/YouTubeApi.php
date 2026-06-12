<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\YouTube\Api;

use YOOtheme\Arr;
use ZOOlanders\YOOessentials\Integrations\Google\Api\GoogleApi;

// https://developers.google.com/youtube/v3
class YouTubeApi extends GoogleApi implements YouTubeApiInterface
{
    protected const VIDEO_PARTS = 'snippet,status,contentDetails,statistics';

    protected string $apiEndpoint = 'https://www.googleapis.com/youtube/v3';

    public function search(array $args = []): array
    {
        $args = Arr::pick($args, [
            'q',
            'order',
            'channelId',
            'maxResults',
            'type',
            'eventType',
            'videoType',
            'videoCaption',
            'videoCategoryId',
            'location',
            'locationRadius',
            'publishedAfter',
            'publishedBefore',
            'regionCode',
            'relevanceLanguage',
            'videoDuration',
            'videoDefinition',
            'safeSearch',
            'topicId',
            'videoSyndicated',
            'videoEmbeddable'
        ]);

        if (isset($args['channelId']) && !self::isValidChannelIdFormat($args['channelId'])) {
            throw new \Exception(sprintf('Not Valid Channel ID argument.', $args['channelId']));
        }

        if (isset($args['videoEmbeddable']) && $args['videoEmbeddable']) {
            $args['videoEmbeddable'] = 'true';
        }

        if (isset($args['videoSyndicated']) && $args['videoSyndicated']) {
            $args['videoSyndicated'] = 'true';
        }

        // pipe must be escaped
        $args['q'] = str_replace('|', '%7C', $args['q'] ?? '');

        $args = array_filter($args);

        return $this->get('search', $args + ['part' => 'snippet'])['items'] ?? [];
    }

    public function video(string $id): array
    {
        return $this->videos([$id])[0] ?? [];
    }

    public function videos(array $ids, array $args = []): array
    {
        if (!count($ids)) {
            return [];
        }

        return $this->get(
            'videos',
            $args + [
                'id' => implode(',', $ids),
                'part' => self::VIDEO_PARTS
            ]
        )['items'] ?? [];
    }

    public function channel(string $channelId, array $args = []): array
    {
        return $this->channels($args + ['id' => $channelId])[0] ?? [];
    }

    public function channels(array $args = []): array
    {
        return $this->get('channels', $args + ['part' => 'snippet'])['items'] ?? [];
    }

    public function channelVideos(string $channelId, array $args = []): array
    {
        // the upload playlist is the channel id with a UU prefix
        $uploadPlaylistId = 'UU' . substr($channelId, 2);

        return $this->videos($this->playlistItems($uploadPlaylistId, $args), $args);
    }

    public function playlists(array $args = []): array
    {
        return $this->get('playlists', $args + ['part' => 'snippet'])['items'] ?? [];
    }

    public function playlistVideos(string $playlistId, array $args = []): array
    {
        return $this->videos($this->playlistItems($playlistId, $args), $args);
    }

    protected function playlistItems(string $playlistId, array $args = []): array
    {
        $items = $this->get('playlistItems', Arr::pick($args, ['maxResults']) + [
            'playlistId' => $playlistId,
            'part' => 'snippet',
            'fields' => 'items(snippet/resourceId/videoId),nextPageToken,pageInfo'
        ])['items'] ?? [];

        return array_map(fn ($item) => $item['snippet']['resourceId']['videoId'], $items);
    }

    protected static function isValidChannelIdFormat($channelId)
    {
        return preg_match('/^UC[a-zA-Z0-9_-]{22}$/', (string) $channelId) === 1;
    }

    protected function request(string $method, string $name, array $args): array
    {
        if ($this->apiKey) {
            $args['key'] = $this->apiKey;
        }

        return parent::request($method, $name, $args);
    }
}
