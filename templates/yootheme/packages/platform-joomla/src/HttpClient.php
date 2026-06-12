<?php

namespace YOOtheme\Joomla;

use Joomla\Http\Http;
use Joomla\Http\HttpFactory;
use Joomla\Http\Response as JoomlaResponse;
use YOOtheme\Http\Response;
use YOOtheme\HttpClientInterface;

class HttpClient implements HttpClientInterface
{
    /**
     * @inheritdoc
     */
    public function get(string $url, array $options = []): Response
    {
        return $this->createResponse($this->createClient($options)->get($url));
    }

    /**
     * @inheritdoc
     */
    public function post(string $url, $data = null, array $options = []): Response
    {
        return $this->createResponse($this->createClient($options)->post($url, $data));
    }

    /**
     * @inheritdoc
     */
    public function put(string $url, $data = null, array $options = []): Response
    {
        return $this->createResponse($this->createClient($options)->put($url, $data));
    }

    /**
     * @inheritdoc
     */
    public function delete(string $url, array $options = []): Response
    {
        return $this->createResponse($this->createClient($options)->delete($url));
    }

    /**
     * @param array<string, mixed> $options
     */
    protected function createClient(array $options = []): Http
    {
        return (new HttpFactory())->getHttp($options);
    }

    protected function createResponse(JoomlaResponse $response): Response
    {
        return (new Response($response->getStatusCode(), $response->getHeaders()))->write(
            $response->getBody(),
        );
    }
}
