<?php

namespace Hks\CleverReach\Exception;

class RateLimitException extends RequestException
{
    protected static string $defaultKey = 'cleverreach.rateLimit';
    protected static string $defaultFallback = 'Too many requests to CleverReach';
    protected static int $defaultHttpCode = 503;
}
