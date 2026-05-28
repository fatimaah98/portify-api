<?php

namespace App\Enum;

enum MediaLibraryStatusEnum: int
{
    case PENDING = 0;
    case PROCESSING = 1;
    case COMPLETED = 2;
    case FAILED = 3;
}
