<?php

namespace Hks\CleverReach\Data;

use Kirby\Cms\App;

readonly class SignupRequest extends DataObject
{
    public function __construct(
        public ?string $ip = null,
        public ?string $referer = null,
        public ?string $userAgent = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): static
    {
        return new static(
            ip: $data['user_ip'] ?? null,
            referer: $data['referer'] ?? null,
            userAgent: $data['user_agent'] ?? null,
        );
    }

    public static function fromRequest(): static
    {
        $kirby = App::instance();
        $visitor = $kirby->visitor();

        return new static(
            ip: $visitor->ip(),
            referer: $kirby->request()->header('Referer') ?? $kirby->url(),
            userAgent: $visitor->userAgent(),
        );
    }

    /**
     * @return array{user_ip?: string, referer?: string, user_agent?: string}
     */
    public function toArray(): array
    {
        return array_filter([
            'user_ip' => $this->ip,
            'referer' => $this->referer,
            'user_agent' => $this->userAgent,
        ]);
    }
}
