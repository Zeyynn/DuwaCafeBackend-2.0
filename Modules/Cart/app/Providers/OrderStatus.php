<?php

namespace Modules\Cart\Providers;

/**
 * Not used by the app any more. Kept because the older cart migrations
 * still read it when the database is built from empty.
 */
enum OrderStatus:string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case CHECKED_OUT = 'checked_out';
}
