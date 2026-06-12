<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\YouTube;

use ZOOlanders\YOOessentials\Source\Type\SourceInterface;

class YouTubeChannelSource extends YouTubeSource
{
    public string $channel;

    protected string $configFile = 'config-channel.json';

    public function bind(array $config): SourceInterface
    {
        parent::bind($config);

        $this->apiKey = $config['api_key'] ?? '';
        $this->channel = $config['channel_id'] ?? '';

        return $this;
    }

    public function types(): array
    {
        return [
            new Type\YouTubeVideoType(),
            new Type\YouTubeChannelType(),
            new Type\YouTubePlaylistType(),
            new Type\YouTubeChannelQueryType($this),
            new Type\YouTubeChannelVideoQueryType($this),
            new Type\YouTubeChannelVideosQueryType($this),
            new Type\YouTubeChannelPlaylistQueryType($this),
            new Type\YouTubeChannelPlaylistsQueryType($this),
        ];
    }
}
