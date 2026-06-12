<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\Laposta\Api;

use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\Api\AbstractApi;
use ZOOlanders\YOOessentials\Api\WithAuthentication;

/**
 * @see https://api.laposta.nl/doc/index.en.php
 */
class LapostaApi extends AbstractApi implements LapostaApiInterface
{
    use WithAuthentication;

    protected string $apiEndpoint = 'https://api.laposta.org/v2';

    public function upsertMember(array $data): array
    {
        return $this->post('member', $data)['member'] ?? [];
    }

    public function deleteMember(string $listId, string $memberId): array
    {
        return $this->delete("member/{$memberId}", ['list_id' => $listId])['member'] ?? [];
    }

    public function listLists(array $args = []): array
    {
        return $this->get('list', $args)['data'] ?? [];
    }

    public function listFields(string $listId, array $args = []): array
    {
        return $this->get('field', array_merge(['list_id' => $listId], $args))['data'] ?? [];
    }

    protected function getHeaders(): array
    {
        return [
            'Authorization' => 'Basic ' . base64_encode($this->apiKey . ':'),
            'Accept' => 'application/json',
        ];
    }

    protected function processResponse(Response $response): array
    {
        $result = json_decode($response->getBody(), true);
        $success = $response->getStatusCode() >= 200 && $response->getStatusCode() <= 299;

        if (!$success) {
            $code = $response->getStatusCode() ?? 400;
            $message =
                $result['error']['message']
                ?? $response->getReasonPhrase()
                ?? 'Unknown Error';

            throw new \Exception($message, $code);
        }

        return $result ?? [];
    }
}
