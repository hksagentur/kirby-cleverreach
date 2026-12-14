<?php

namespace Hks\CleverReach;

use Hks\CleverReach\Data\SignupRequest;
use Kirby\Cms\App;
use Kirby\Exception\InvalidArgumentException;
use Kirby\Toolkit\V;

class Newsletter
{
    public function __construct(
        protected Client $client,
        protected int $groupId,
        protected string $flowId,
        protected ?string $source = null,
    ) {
    }

    public static function fromOptions(?Client $client = null, ?int $groupId = null, ?string $flowId = null): static
    {
        $kirby = App::instance();

        $groupId ??= $kirby->option('hksagentur.cleverreach.newsletter.group');
        $flowId ??= $kirby->option('hksagentur.cleverreach.newsletter.flow');

        $source = $kirby->option('hksagentur.cleverreach.newsletter.source') ?? $kirby->site()->title()->value();

        if (! is_numeric($groupId) || $flowId === null || $flowId === '') {
            throw new InvalidArgumentException(
                message: 'The CleverReach group or flow is missing.'
            );
        }

        return new static($client ?? Client::fromOptions(), (int) $groupId, (string) $flowId, $source);
    }

    /**
     * Subscribe an address with double opt-in.
     *
     * @param array<string, mixed> $groupAttributes
     * @param array<string, mixed> $globalAttributes
     */
    public function subscribe(
        string $email,
        array $groupAttributes = [],
        array $globalAttributes = [],
        ?SignupRequest $signup = null,
    ): SubscriptionStatus {
        $email = trim($email);

        if (V::email($email) === false) {
            throw new InvalidArgumentException(message: 'The email address is invalid.');
        }

        $receiver = $this->client->receivers()->find($this->groupId, $email);

        if ($receiver?->isActive()) {
            return SubscriptionStatus::Subscribed;
        }

        $data = array_filter([
            'attributes' => $groupAttributes,
            'global_attributes' => $globalAttributes,
        ]);

        if ($receiver === null) {
            $this->client->receivers()->create($this->groupId, [
                'email' => $email,
                'activated' => 0,
                'registered' => time(),
                'source' => $this->source,
                ...$data,
            ]);
        } elseif ($data !== []) {
            $this->client->receivers()->update($this->groupId, $email, $data);
        }

        $this->client->flows()->send($this->flowId, $email, $signup ?? SignupRequest::fromRequest());

        return SubscriptionStatus::Pending;
    }
}
