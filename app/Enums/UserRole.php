<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Dev = 'dev';
    case User = 'user';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Dev => 'Dev',
            self::User => 'Usuario',
        };
    }
}
