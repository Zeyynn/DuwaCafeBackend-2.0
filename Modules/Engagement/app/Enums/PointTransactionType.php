<?php

namespace Modules\Engagement\Enums;

enum PointTransactionType: string
{
    case Earn = 'earn';
    case Redeem = 'redeem';
    case Adjust = 'adjust';
}
