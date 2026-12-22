<?php

namespace Modules\User\Enums;

enum VerificationChannel: string
{
    case Email = 'email';
    case Phone = 'phone';
}
