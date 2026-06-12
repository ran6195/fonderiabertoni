<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\Laposta\Api;

interface LapostaApiInterface
{
    public function upsertMember(array $data): array;

    public function deleteMember(string $listId, string $memberId): array;

    public function listLists(array $args = []): array;

    public function listFields(string $listId, array $args = []): array;
}
