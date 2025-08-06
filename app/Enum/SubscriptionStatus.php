<?php

namespace App\Enum;

class SubscriptionStatus
{
    public const  ACTIVE = 'active';
    public const  CANCELLED = 'cancelled';
    public const  EXPIRED = 'expired';
    public const  TRIAL = 'trial';
    public const  NON_RENEWING = 'non_renewing';
    public const  PAUSED = 'paused';
}
