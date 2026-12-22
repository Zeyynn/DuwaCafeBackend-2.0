<?php

namespace Modules\Order\Enums;

enum PaymentMethod: string
{
    case Card = 'card';
    case OnlineBanking = 'online_banking';
    case Points = 'points';
}
