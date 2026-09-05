<?php

namespace App\Enum;

enum PackageRequestStatusEnum: int
{
    case PENDING = 1;
    case ACTIVATED = 2;
    case CANCELED = 3;
}
