<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\Joomla\Api;

interface JoomlaApiInterface
{
    public function list(string $query, array $args = []): array;

    public function retrieve(string $query, string $id, array $args = []): array;

    // Specific endpoint methods
    public function tags(array $args = []): array;

    public function users(array $args = []): array;

    public function usersGroups(array $args = []): array;

    public function articles(array $args = []): array;

    public function categories(array $args = []): array;

    // Single item retrieval methods
    public function tag(string $id, array $args = []): array;

    public function user(string $id, array $args = []): array;

    public function article(string $id, array $args = []): array;

    public function category(string $id, array $args = []): array;
}
