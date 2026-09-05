<?php

namespace App\Enum;

/**
 * What the subscribe endpoint did, so the front knows whether to open the site or the payment link.
 */
enum SubscribeStatusEnum: string
{
    case ACTIVATED = "activated";
    case PENDING_PAYMENT = "pending_payment";
}
