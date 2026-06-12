<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\WordPress\Api;

use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\Api\AbstractApi;

/**
 * @see https://developer.wordpress.org/rest-api/reference/
 */
class WordPressApi extends AbstractApi implements WordPressApiInterface
{
    protected string $url = '';

    protected ?string $basicAuth = null;

    protected string $apiEndpoint = '{{ url }}/wp-json';

    public function list(string $query, array $args = []): array
    {
        $args = array_filter($args, fn ($value) => !is_null($value));

        return $this->get("wp/v2/$query", $args);
    }

    public function retrieve(string $query, string $id, array $args = []): array
    {
        $args = array_filter($args, fn ($value) => !is_null($value));

        return $this->get("wp/v2/$query/$id", $args);
    }

    public function meta(string $type): array
    {
        return $this->get("essentials/meta/$type");
    }

    protected function getUrl(string $name): string
    {
        $url = str_replace('{{ url }}', $this->url, $this->apiEndpoint);

        return "$url/$name";
    }

    protected function getHeaders(): array
    {
        $headers = parent::getHeaders();

        if ($this->basicAuth) {
            $headers['Authorization'] = 'Basic ' . $this->basicAuth;
        }

        return $headers;
    }

    public function withUrl(string $url): self
    {
        $this->url = $url;

        return $this;
    }

    public function withBasicAuth(string $username, string $password): self
    {
        $this->basicAuth = base64_encode("$username:$password");

        return $this;
    }

    protected function processResponse(Response $response): array
    {
        $result = json_decode($response->getBody(), true);
        $code = $result['data']['status'] ?? $response->getStatusCode() ?? 400;
        $success = $response->getStatusCode() >= 200 && $response->getStatusCode() <= 299;

        if ($code === 401) {
            throw new \Exception('Unauthorized: Invalid credentials or insufficient permissions.', $code);
        }

        if (!$success) {
            $message = $result['message'] ?? $response->getReasonPhrase() ?? 'Unknown Error';

            throw new \Exception($message, $code);
        }

        return $result;
    }
}
