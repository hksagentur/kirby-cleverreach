<?php

namespace Hks\CleverReach\Data;

readonly class Attribute extends DataObject
{
    public function __construct(
        public int $id,
        public string $name,
        public AttributeType $type = AttributeType::Text,
        public ?string $description = null,
        public ?string $defaultValue = null,
        public ?string $previewValue = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): static
    {
        return new static(
            id: $data['id'],
            name: $data['name'],
            type: AttributeType::from($data['type'] ?? 'text'),
            description: $data['description'] ?? null,
            defaultValue: $data['default_value'] ?? null,
            previewValue: $data['preview_value'] ?? null,
        );
    }
}
