<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\Brevo\Api;

use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\Api\AbstractApi;
use ZOOlanders\YOOessentials\Api\WithAuthentication;

/**
 * @see https://developers.brevo.com/reference
 */
class BrevoApi extends AbstractApi implements BrevoApiInterface
{
    use WithAuthentication;

    protected string $apiEndpoint = 'https://api.brevo.com/v3';

    public function list(string $query, array $args = []): array
    {
        return $this->query($query, $args);
    }

    public function retrieve(string $query, string $id, array $args = []): array
    {
        return $this->query("$query/$id", $args);
    }

    protected function query(string $query, array $args = []): array
    {
        $args = array_filter($args, fn ($v) => !is_null($v));

        $result = $this->get($query, $args);

        return $result ?? [];
    }

    protected function getHeaders(): array
    {
        $headers = parent::getHeaders();
        $headers += ['api-key' => $this->apiKey];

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
