<?php

namespace App\Enums;

/**
 * MATERI 8 - PHP: backed enum (PHP 8.1+) untuk peran pengguna.
 */
enum Role: string
{
    case Admin = 'admin';
    case Customer = 'customer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Customer => 'Pelanggan',
        };
    }
}
