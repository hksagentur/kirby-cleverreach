<?php

namespace Hks\CleverReach\Http;

use Hks\CleverReach\Auth\TokenProvider;
use Hks\CleverReach\Exception\RequestException;
use Kirby\Data\Json;
use Kirby\Http\Remote;

/**
 * @see https://rest.cleverreach.com/explorer/v3
 */
class Connector
{
    public function __construct(
        protected TokenProvider $tokens,
        protected string $baseUrl = 'https://rest.cleverreach.com',
        protected int $timeout = 5,
    ) {
    }

    public function get(string $path, array $query = []): mixed
    {
        return $this->request('GET', $path, $query);
    }

    public function post(string $path, array $data = []): mixed
    {
        return $this->request('POST', $path, $data);
    }

    public function put(string $path, array $data = []): mixed
    {
        return $this->request('PUT', $path, $data);
    }

    public function delete(string $path): mixed
    {
        return $this->request('DELETE', $path);
    }

    public function request(string $method, string $path, array $data = []): mixed
    {
        $response = $this->send($method, $path, $data, false);

        if ($response->code() === 401) {
            $response = $this->send($method, $path, $data, true);
        }

        if ($response->code() >= 400) {
            throw RequestException::fromRemote($response);
        }

        return $response->json();
    }

    protected function send(string $method, string $path, array $data, bool $refreshToken): Remote
    {
        $url = rtrim($this->baseUrl, '/') . '/' . ltrim($path, '/');

        $options = [
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $this->tokens->accessToken($refreshToken),
            ],
            'timeout' => $this->timeout,
        ];

        if ($method === 'GET') {
            return Remote::get($url, [...$options, 'data' => $data]);
        }

        return Remote::request($url, [
            ...$options,
            'method' => $method,
            ...$data !== [] ? [
                'headers' => [
                    ...$options['headers'],
                    'Content-Type' => 'application/json',
                ],
                'data' => Json::encode($data),
            ] : [],
        ]);
    }
}
