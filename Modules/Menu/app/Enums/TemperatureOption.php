<?php

namespace Modules\Menu\Enums;

enum TemperatureOption: string
{
    case None = 'none';
    case HotOnly = 'hot_only';
    case IcedOnly = 'iced_only';
    case HotOrIced = 'hot_or_iced';
}
