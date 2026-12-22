<?php

namespace Modules\Order\Enums;

/**
 * Not used by the app any more. Kept because 2026_12_09_000003_create_orders_table
 * still reads it when the database is built from empty.
 */
enum OrderType: string
{
    case Pickup = 'pickup';
    case Delivery = 'delivery';
}
