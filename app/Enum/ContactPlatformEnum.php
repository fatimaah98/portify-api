<?php

namespace App\Enum;

enum ContactPlatformEnum: int
{
    case EMAIL = 1;
    case PHONE = 2;
    case LINKEDIN = 3;
    case GITHUB = 4;
    case INSTAGRAM = 5;
    case TWITTER = 6;
    case FACEBOOK = 7;
    case WHATS_APP = 8;
}
