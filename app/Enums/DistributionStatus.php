<?php

namespace App\Enums;

enum DistributionStatus: string
{
    case Pending = 'pending';
    case Dispatched = 'dispatched';
    case InTransit = 'in_transit';
    case Delivered = 'delivered';
    case Failed = 'failed';
}
