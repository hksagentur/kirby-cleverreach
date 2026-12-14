<?php

namespace Hks\CleverReach\Exception;

class NotFoundException extends RequestException
{
    protected static string $defaultKey = 'cleverreach.notFound';
    protected static string $defaultFallback = 'The resource does not exist in CleverReach';
}
