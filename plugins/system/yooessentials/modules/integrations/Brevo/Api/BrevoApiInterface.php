<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\Brevo\Api;

interface BrevoApiInterface
{
    public function list(string $query, array $args = []): array;

    public function retrieve(string $query, string $id, array $args = []): array;

    public function post(string $name, array $args = []): array;

    public function delete(string $name, array $args = []): array;
}
