<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\YouTube;

use ZOOlanders\YOOessentials\Source\Type\SourceInterface;

class YouTubeMyPlaylistSource extends YouTubeMyChannelSource
{
    public string $account;
    public string $playlist;

    protected string $configFile = 'config-my-playlist.json';

    public function bind(array $config): SourceInterface
    {
        parent::bind($config);

        $this->account = $config['account'] ?? '';
        $this->playlist = $config['playlist_id'] ?? '';

        return $this;
    }

    public function types(): array
    {
        return [
            new Type\YouTubeVideoType(),
            new Type\YouTubePlaylistVideoQueryType($this),
            new Type\YouTubePlaylistVideosQueryType($this),
        ];
    }
}
