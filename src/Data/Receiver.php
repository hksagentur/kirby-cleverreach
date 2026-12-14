<?php

namespace Hks\CleverReach\Data;

use DateTimeImmutable;

readonly class Receiver extends DataObject
{
    /**
     * @param array<string, mixed> $groupAttributes
     * @param array<string, mixed> $globalAttributes
     */
    public function __construct(
        public string $email,
        public ?DateTimeImmutable $activated = null,
        public ?DateTimeImmutable $deactivated = null,
        public ?DateTimeImmutable $registered = null,
        public ?string $source = null,
        public array $groupAttributes = [],
        public array $globalAttributes = [],
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            email: $data['email'],
            activated: static::timestamp($data['activated'] ?? null),
            deactivated: static::timestamp($data['deactivated'] ?? null),
            registered: static::timestamp($data['registered'] ?? null),
            source: $data['source'] ?? null,
            groupAttributes: $data['attributes'] ?? [],
            globalAttributes: $data['global_attributes'] ?? [],
        );
    }

    public function isActive(): bool
    {
        return $this->activated !== null && $this->deactivated === null;
    }
}
