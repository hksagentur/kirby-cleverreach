<?php

namespace Hks\CleverReach\Exception;

class ValidationException extends RequestException
{
    protected static string $defaultKey = 'cleverreach.validation';
    protected static string $defaultFallback = 'CleverReach rejected the data';
}
