<?php

namespace Hks\CleverReach\Resource;

use Hks\CleverReach\Http\Connector;

abstract class Resource
{
    public function __construct(
        protected Connector $connector,
    ) {
    }

    /**
     * Join the segments to a path, encoding each.
     *
     * The @ of email addresses stays readable, as CleverReach's own SDK keeps it.
     */
    protected function path(int|string ...$segments): string
    {
        $segments = array_map(
            fn (int|string $segment) => str_replace('%40', '@', rawurlencode((string) $segment)),
            $segments,
        );

        return implode('/', $segments);
    }
}
