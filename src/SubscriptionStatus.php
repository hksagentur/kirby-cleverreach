<?php

namespace Hks\CleverReach;

enum SubscriptionStatus: string
{
    case Pending = 'pending';
    case Subscribed = 'subscribed';
}
