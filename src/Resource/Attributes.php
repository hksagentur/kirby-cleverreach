<?php

namespace Hks\CleverReach\Resource;

use Hks\CleverReach\Data\Attribute;
use Hks\CleverReach\Data\AttributeType;
use Hks\CleverReach\Data\DataCollection;

class Attributes extends Resource
{
    /** @return DataCollection<Attribute> */
    public function all(?int $groupId = null): DataCollection
    {
        return Attribute::collect($this->connector->get($this->attributesPath($groupId)));
    }

    public function create(string $name, AttributeType $type = AttributeType::Text, ?string $description = null, ?int $groupId = null): Attribute
    {
        return Attribute::fromArray((array) $this->connector->post($this->attributesPath($groupId), array_filter([
            'name' => $name,
            'type' => $type->value,
            'description' => $description,
        ])));
    }

    protected function attributesPath(?int $groupId): string
    {
        return match (true) {
            isset($groupId) => $this->path('v3', 'groups', $groupId, 'attributes'),
            default => $this->path('v3', 'attributes'),
        };
    }
}
