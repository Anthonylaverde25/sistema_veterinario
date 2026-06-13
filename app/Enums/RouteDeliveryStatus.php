<?php

declare(strict_types=1);

namespace App\Enums;

enum RouteDeliveryStatus: string
{
    case PENDING = 'pending';
    case DELIVERED = 'delivered';
    case FAILED = 'failed';
    case RESCHEDULED = 'rescheduled';
}
