<?php

namespace Modules\Engagement\Enums;

enum ContactStatus: string
{
    case New = 'new';
    case Read = 'read';
    case Resolved = 'resolved';
}
