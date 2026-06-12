<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\YouTube;

return [
    'routes' => [
        ['post', 'yooessentials/source/youtube/presave', YouTubeController::class . '@presave'],
        ['post', 'yooessentials/source/youtube/my-channels', YouTubeController::class . '@myChannels'],
        ['post', 'yooessentials/source/youtube/my-playlists', YouTubeController::class . '@myPlaylists'],
        ['post', 'yooessentials/source/youtube/channel/videos', YouTubeController::class . '@channelVideos'],
        ['post', 'yooessentials/source/youtube/channel/playlists', YouTubeController::class . '@channelPlaylists'],
        ['post', 'yooessentials/source/youtube/playlist/videos', YouTubeController::class . '@playlistVideos'],
    ],

    'yooessentials-sources' => [
        'youtube' => YouTubeSource::class,
        'youtube-channel' => YouTubeChannelSource::class,
        'youtube-my-channel' => YouTubeMyChannelSource::class,
        'youtube-my-playlist' => YouTubeMyPlaylistSource::class,
    ],
];
