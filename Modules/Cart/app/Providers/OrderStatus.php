<?php

namespace Modules\Cart\Providers;

enum OrderStatus:string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case CHECKED_OUT = 'checked_out';
}
