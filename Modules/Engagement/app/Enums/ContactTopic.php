<?php

namespace Modules\Engagement\Enums;

enum ContactTopic: string
{
    case GeneralEnquiries = 'general_enquiries';
    case Feedback = 'feedback';
    case Events = 'events';
    case Others = 'others';
}
