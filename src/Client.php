<?php

namespace Hks\CleverReach;

use Hks\CleverReach\Auth\ClientCredentials;
use Hks\CleverReach\Auth\TokenProvider;
use Hks\CleverReach\Http\Connector;
use Hks\CleverReach\Resource\Attributes;
use Hks\CleverReach\Resource\Flows;
use Hks\CleverReach\Resource\Receivers;
use Kirby\Cache\Cache;
use Kirby\Cms\App;
use Kirby\Exception\InvalidArgumentException;

class Client
{
    public function __construct(
        protected Connector $connector,
    ) {
    }

    public static function fromOptions(?TokenProvider $tokens = null): static
    {
        $tokens ??= static::defaultTokenProvider();

        $kirby = App::instance();

        $baseUrl = (string) $kirby->option('hksagentur.cleverreach.api.url');
        $timeout = (int) $kirby->option('hksagentur.cleverreach.api.timeout');

        return new static(new Connector($tokens, $baseUrl, $timeout));
    }

    public static function defaultCacheStore(): Cache
    {
        return App::instance()->cache('hksagentur.cleverreach.tokens');
    }

    public static function defaultTokenProvider(): TokenProvider
    {
        $kirby = App::instance();

        $baseUrl = (string) $kirby->option('hksagentur.cleverreach.api.url');
        $timeout = (int) $kirby->option('hksagentur.cleverreach.api.timeout');

        $clientId = $kirby->option('hksagentur.cleverreach.credentials.id');
        $clientSecret = $kirby->option('hksagentur.cleverreach.credentials.secret');

        if (! $clientId || ! $clientSecret) {
            throw new InvalidArgumentException(
                message: 'The CleverReach API credentials are missing.'
            );
        }

        return new ClientCredentials(
            static::defaultCacheStore(),
            $clientId,
            $clientSecret,
            $baseUrl,
            $timeout,
        );
    }

    public function connector(): Connector
    {
        return $this->connector;
    }

    public function attributes(): Attributes
    {
        return new Attributes($this->connector);
    }

    public function flows(): Flows
    {
        return new Flows($this->connector);
    }

    public function receivers(): Receivers
    {
        return new Receivers($this->connector);
    }
}
