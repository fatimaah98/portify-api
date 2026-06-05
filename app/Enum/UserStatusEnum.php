<?php

namespace App\Enum;

enum UserStatusEnum: int
{
    case UNKNOWN = 0;
    case OPEN_TO_WORK = 1;
    case ACTIVE = 2;
    case HIRED = 3;
}
