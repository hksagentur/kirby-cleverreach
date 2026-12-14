<?php

namespace Hks\CleverReach\Data;

use BackedEnum;
use Kirby\Toolkit\Collection;
use UnitEnum;

/**
 * @template TValue of DataObject
 * @extends Collection<TValue>
 */
class DataCollection extends Collection
{
    /**
     * Read a public property of a data object.
     *
     * Kirby's collection calls attributes as methods, which data objects don't have.
     * Backed enums compare by their value, so `filterBy('type', 'text')` works.
     */
    protected function getAttributeFromObject(object $object, string $attribute): mixed
    {
        if (! property_exists($object, $attribute)) {
            return parent::getAttributeFromObject($object, $attribute);
        }

        $value = $object->{$attribute};

        return match (true) {
            $value instanceof BackedEnum => $value->value,
            $value instanceof UnitEnum => $value->name,
            default => $value,
        };
    }
}
