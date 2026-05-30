<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case Requested = 'requested';
    case ConfirmedFullDay = 'confirmed_full_day';
    case ConfirmedHalfDay = 'confirmed_half_day';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';
}