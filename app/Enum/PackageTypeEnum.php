<?php

namespace App\Enum;

enum PackageTypeEnum: int
{
    case FREE = 1;
    case MONTHLY = 2;
    case YEARLY = 3;
}
