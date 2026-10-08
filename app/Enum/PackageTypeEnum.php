<?php

namespace App\Enum;

enum PackageTypeEnum: int
{
    case FREE = 1;
    case QUARTERLY = 2;
    case YEARLY = 3;

    /**
     * A plan is named on the command line while the table identifies it by type,
     * so both activation commands read the name from here.
     */
    public static function tryFromName(string $name): ?self
    {
        return match (strtolower($name)) {
            "free" => self::FREE,
            "quarterly" => self::QUARTERLY,
            "yearly" => self::YEARLY,
            default => null,
        };
    }
}
