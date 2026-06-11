<?php

namespace App\Enums;

enum ExtraWorkType: string
{
    case Overtime = 'overtime';
    case Weekend = 'weekend';
    case Holiday = 'holiday';
}