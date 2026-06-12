<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\GoogleDrive\Api;

use ZOOlanders\YOOessentials\Integrations\Google\Api\GoogleApi;

// http://developers.google.com/workspace/drive/api
class GoogleDriveApi extends GoogleApi implements GoogleDriveApiInterface
{
    protected string $apiEndpoint = 'https://www.googleapis.com/drive/v3';

    public function files(array $args = []): array
    {
        return $this->get('files', array_merge($args, ['pageSize' => 50, 'includeItemsFromAllDrives' => 'true', 'supportsAllDrives' => 'true']));
    }
}
