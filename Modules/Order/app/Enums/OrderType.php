<?php

namespace Modules\Order\Enums;

enum OrderType: string
{
    case Pickup = 'pickup';
    case Delivery = 'delivery';
}
