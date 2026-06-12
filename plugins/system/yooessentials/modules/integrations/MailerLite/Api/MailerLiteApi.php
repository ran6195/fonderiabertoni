<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\MailerLite\Api;

use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\Api\AbstractApi;
use ZOOlanders\YOOessentials\Api\WithAuthentication;

/**
 * @see https://developers.mailerlite.com/docs/
 */
class MailerLiteApi extends AbstractApi implements MailerLiteApiInterface
{
    use WithAuthentication;

    protected string $apiEndpoint = 'https://connect.mailerlite.com/api';

    public function upsertSubscriber(array $subscriber): array
    {
        return $this->post('subscribers', $subscriber);
    }

    public function deleteSubscriber(string $email): array
    {
        return $this->delete("subscribers/{$email}");
    }

    public function forgetSubscriber(string $email): array
    {
        return $this->post("subscribers/{$email}/forget");
    }

    public function listGroups(array $args = []): array
    {
        return $this->get('groups', $args) ?? [];
    }

    public function listFields(array $args = []): array
    {
        return $this->get('fields', $args) ?? [];
    }

    protected function getHeaders(): array
    {
        $headers = parent::getHeaders();
        $headers += ['Authorization' => 'Bearer ' . $this->apiKey];

        return $headers;
    }

    protected function processResponse(Response $response): array
    {
        $result = json_decode($response->getBody(), true);
        $success = $response->getStatusCode() >= 200 && $response->getStatusCode() <= 299;

        if (!$success) {
            $code = $response->getStatusCode() ?? 400;
            $message =
                $result['message']
                ?? $response->getReasonPhrase()
                ?? 'Unknown Error';

            throw new \Exception($message, $code);
        }

        return $result ?? [];
    }
}
