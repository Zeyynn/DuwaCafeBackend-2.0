<?php

namespace Modules\Engagement\Enums;

enum PointTransactionType: string
{
    case Earn = 'earn';
    case Redeem = 'redeem';
    case EarnReversal = 'earn_reversal';
    case RedeemReturn = 'redeem_return';
    case Adjust = 'adjust';
}
