<?php

namespace App\Enum;

enum MediaLibraryUploadTypeEnum: string
{
    case URL_UPLOAD = "url";
    case DIRECT = 'direct';
}
