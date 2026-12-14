<?php

namespace Hks\CleverReach\Auth;

interface TokenProvider
{
    public function accessToken(bool $refresh = false): string;
}
