<?php

namespace Hks\CleverReach\Auth;

use Hks\CleverReach\Exception\AuthenticationException;
use Hks\CleverReach\Exception\RequestException;
use Kirby\Cache\Cache;
use Kirby\Http\Remote;

class ClientCredentials implements TokenProvider
{
    public const EXPIRY_MARGIN_SECONDS = 300;

    public function __construct(
        protected Cache $cache,
        protected string $clientId,
        protected string $clientSecret,
        protected string $baseUrl = 'https://rest.cleverreach.com',
        protected int $timeout = 5,
    ) {
    }

    public function accessToken(bool $refresh = false): string
    {
        $token = $refresh ? null : $this->cache->get($this->cacheKey());

        if (is_string($token) && $token !== '') {
            return $token;
        }

        return $this->fetchAccessToken();
    }

    public function forget(): bool
    {
        return $this->cache->remove($this->cacheKey());
    }

    protected function fetchAccessToken(): string
    {
        $response = Remote::post($this->baseUrl . '/oauth/token.php', [
            'headers' => [
                'Accept' => 'application/json',
            ],
            'data' => [
                'grant_type' => 'client_credentials',
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
            ],
            'timeout' => $this->timeout,
        ]);

        if ($response->code() >= 400) {
            throw RequestException::fromRemote($response);
        }

        $content = $response->json();
        $token = $content['access_token'] ?? null;

        if (! is_string($token) || $token === '') {
            throw new AuthenticationException(
                data: ['status' => $response->code(), 'body' => $response->content()],
                message: 'CleverReach answered the token request without an access token.',
            );
        }

        $lifetime = (int) ($content['expires_in'] ?? 0) - static::EXPIRY_MARGIN_SECONDS;

        if ($lifetime > 60) {
            $this->cache->set($this->cacheKey(), $token, intdiv($lifetime, 60));
        }

        return $token;
    }

    protected function cacheKey(): string
    {
        return 'client-credentials-' . substr(sha1($this->clientId), 0, 12);
    }
}
