<?php

namespace App\Enums;

enum UserRole :string
{
    case ADMIN = "admin";
    case USER = "user";

    public static function values():array
    {
        return array_column(self::cases(), 'value');
    }

    public function isAdmin():bool
    {
        return $this=== self::ADMIN ;
    }
    public function isUser():bool
    {
        return $this=== self::USER ;
    }
}
