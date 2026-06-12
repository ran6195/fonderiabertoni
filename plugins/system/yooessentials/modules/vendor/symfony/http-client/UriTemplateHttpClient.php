<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace ZOOlanders\YOOessentials\Vendor\Symfony\Component\HttpClient;

use ZOOlanders\YOOessentials\Vendor\Symfony\Contracts\HttpClient\HttpClientInterface;
use ZOOlanders\YOOessentials\Vendor\Symfony\Contracts\HttpClient\ResponseInterface;
use ZOOlanders\YOOessentials\Vendor\Symfony\Contracts\Service\ResetInterface;
/** @internal */
class UriTemplateHttpClient implements HttpClientInterface, ResetInterface
{
    use DecoratorTrait;
    /**
     * @param (\Closure(string $url, array $vars): string)|null $expander
     */
    public function __construct(?HttpClientInterface $client = null, private ?\Closure $expander = null, private array $defaultVars = [])
    {
        $this->client = $client ?? HttpClient::create();
    }
    public function request(string $method, string $url, array $options = []) : ResponseInterface
    {
        $vars = $this->defaultVars;
        if (\array_key_exists('vars', $options)) {
            if (!\is_array($options['vars'])) {
                throw new \InvalidArgumentException('The "vars" option must be an array.');
            }
            $vars = [...$vars, ...$options['vars']];
            unset($options['vars']);
        }
        if ($vars) {
            $url = ($this->expander ??= $this->createExpanderFromPopularVendors())($url, $vars);
        }
        return $this->client->request($method, $url, $options);
    }
    public function withOptions(array $options) : static
    {
        if (!\is_array($options['vars'] ?? [])) {
            throw new \InvalidArgumentException('The "vars" option must be an array.');
        }
        $clone = clone $this;
        $clone->defaultVars = [...$clone->defaultVars, ...$options['vars'] ?? []];
        unset($options['vars']);
        $clone->client = $this->client->withOptions($options);
        return $clone;
    }
    /**
     * @return \Closure(string $url, array $vars): string
     */
    private function createExpanderFromPopularVendors() : \Closure
    {
        if (\class_exists(\ZOOlanders\YOOessentials\Vendor\GuzzleHttp\UriTemplate\UriTemplate::class)) {
            return \ZOOlanders\YOOessentials\Vendor\GuzzleHttp\UriTemplate\UriTemplate::expand(...);
        }
        if (\class_exists(\ZOOlanders\YOOessentials\Vendor\League\Uri\UriTemplate::class)) {
            return static fn(string $url, array $vars): string => (new \ZOOlanders\YOOessentials\Vendor\League\Uri\UriTemplate($url))->expand($vars);
        }
        if (\class_exists(\ZOOlanders\YOOessentials\Vendor\Rize\UriTemplate::class)) {
            return (new \ZOOlanders\YOOessentials\Vendor\Rize\UriTemplate())->expand(...);
        }
        throw new \LogicException('Support for URI template requires a vendor to expand the URI. Run "composer require guzzlehttp/uri-template" or pass your own expander \\Closure implementation.');
    }
}
