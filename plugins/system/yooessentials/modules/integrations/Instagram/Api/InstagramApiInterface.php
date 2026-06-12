<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\Instagram\Api;

interface InstagramApiInterface
{
    public function media(string $mediaId): array;

    public function medias(string $userOrPageId, int $limit = 20, array $filters = []): array;

    public function children(string $mediaId): array;

    public function renewAccessToken(string $accessToken): array;
}
