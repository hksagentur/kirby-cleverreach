<?php

namespace Hks\CleverReach\Exception;

class AuthenticationException extends RequestException
{
    protected static string $defaultKey = 'cleverreach.auth';
    protected static string $defaultFallback = 'CleverReach rejected the credentials';
}
