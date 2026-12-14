<?php

namespace Hks\CleverReach\Data;

readonly class Flow extends DataObject
{
    public function __construct(
        public string $id,
        public ?string $name = null,
        public ?string $description = null,
        public ?string $playbook = null,
        public ?int $status = null,
        public ?string $language = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): static
    {
        return new static(
            id: $data['id'],
            name: $data['name'] ?? null,
            description: $data['description'] ?? null,
            playbook: $data['playbook'] ?? null,
            status: $data['status'] ?? null,
            language: $data['language'] ?? null,
        );
    }
}
