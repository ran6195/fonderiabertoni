<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\Joomla\Api;

use YOOtheme\Http\Response;
use ZOOlanders\YOOessentials\Api\AbstractApi;
use ZOOlanders\YOOessentials\Api\WithAuthentication;

/**
 * @see https://docs.joomla.org/J4.x:Joomla_Core_APIs
 */
class JoomlaApi extends AbstractApi implements JoomlaApiInterface
{
    use WithAuthentication;

    protected string $url = '';

    protected string $apiEndpoint = '{{ url }}/api/index.php/v1';

    public function list(string $query, array $args = []): array
    {
        $args = array_filter($args, fn ($v) => !is_null($v));

        $result = $this->get($query, $args);

        return $result['data'] ?? [];
    }

    public function retrieve(string $query, string $id, array $args = []): array
    {
        $args = array_filter($args, fn ($v) => !is_null($v));

        $result = $this->get("$query/$id", $args);

        return $result['data'] ?? [];
    }

    protected function getUrl(string $name): string
    {
        $url = str_replace('{{ url }}', $this->url, $this->apiEndpoint);

        return "$url/$name";
    }

    protected function getHeaders(): array
    {
        $headers = parent::getHeaders();
        $headers += ['Authorization' => 'Bearer ' . $this->apiKey];

        return $headers;
    }

    public function withUrl(string $url): self
    {
        $this->url = $url;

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
            $message =
                $result['message']
                ?? $result['errors'][0]['detail']
                ?? $response->getReasonPhrase()
                ?? 'Unknown Error';

            throw new \Exception($message, $code);
        }

        return $result;
    }

    // Specific endpoint methods
    public function tags(array $args = []): array
    {
        return $this->list('tags', $args);
    }

    public function users(array $args = []): array
    {
        return $this->list('users', $args);
    }

    public function usersGroups(array $args = []): array
    {
        return $this->list('users/groups', $args);
    }

    public function articles(array $args = []): array
    {
        return $this->list('content/articles', $args);
    }

    public function categories(array $args = []): array
    {
        return $this->list('content/categories', $args);
    }

    // Single item retrieval methods
    public function tag(string $id, array $args = []): array
    {
        return $this->retrieve('tags', $id, $args);
    }

    public function user(string $id, array $args = []): array
    {
        return $this->retrieve('users', $id, $args);
    }

    public function article(string $id, array $args = []): array
    {
        return $this->retrieve('content/articles', $id, $args);
    }

    public function category(string $id, array $args = []): array
    {
        return $this->retrieve('content/categories', $id, $args);
    }
}
