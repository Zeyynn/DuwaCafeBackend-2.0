<?php

namespace Modules\User\Enums;

enum UserRole: string
{
    case User = 'user';
    case Chef = 'chef';
    case Superadmin = 'superadmin';
}
