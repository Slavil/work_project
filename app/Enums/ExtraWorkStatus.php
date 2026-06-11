<?php

namespace App\Enums;

enum ExtraWorkStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
}