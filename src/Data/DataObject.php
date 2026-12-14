<?php

namespace Hks\CleverReach\Data;

use DateTimeImmutable;

abstract readonly class DataObject
{
    /** @param array<string, mixed> $data */
    abstract public static function fromArray(array $data): static;

    /**
     * Collect an object for each record of a list.
     *
     * @return DataCollection<static>
     */
    public static function collect(mixed $data): DataCollection
    {
        $records = array_filter((array) $data, is_array(...));
        $objects = array_values(array_map(static::fromArray(...), $records));

        return new DataCollection($objects);
    }

    /**
     * Convert a Unix timestamp to a date.
     *
     * CleverReach sends times as Unix timestamps, 0 where an event hasn't happened;
     * that becomes null.
     */
    protected static function timestamp(mixed $value): ?DateTimeImmutable
    {
        return is_numeric($value) && (int) $value > 0
            ? (new DateTimeImmutable())->setTimestamp((int) $value)
            : null;
    }
}
