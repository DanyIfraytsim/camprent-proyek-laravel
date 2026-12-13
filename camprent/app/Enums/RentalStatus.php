<?php

namespace App\Enums;





enum RentalStatus: string
{
    case MenungguKonfirmasi = 'menunggu_konfirmasi';
    case Disetujui = 'disetujui';
    case Dipinjam = 'dipinjam';
    case Selesai = 'selesai';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::MenungguKonfirmasi => 'Menunggu konfirmasi',
            self::Disetujui => 'Disetujui',
            self::Dipinjam => 'Sedang dipinjam',
            self::Selesai => 'Selesai',
            self::Ditolak => 'Ditolak',
        };
    }

    
    public function badge(): string
    {
        return match ($this) {
            self::MenungguKonfirmasi => 'bg-amber-100 text-amber-900 ring-amber-300',
            self::Disetujui => 'bg-sky-100 text-sky-900 ring-sky-300',
            self::Dipinjam => 'bg-orange-100 text-orange-900 ring-orange-300',
            self::Selesai => 'bg-emerald-100 text-emerald-900 ring-emerald-300',
            self::Ditolak => 'bg-rose-100 text-rose-900 ring-rose-300',
        };
    }

    





    public static function blocking(): array
    {
        return [self::MenungguKonfirmasi, self::Disetujui, self::Dipinjam];
    }

    
    public static function blockingValues(): array
    {
        return array_map(fn (self $s) => $s->value, self::blocking());
    }

    





    public function nextOptions(): array
    {
        return match ($this) {
            self::MenungguKonfirmasi => [self::Disetujui, self::Ditolak],
            self::Disetujui => [self::Dipinjam, self::Ditolak],
            default => [],
        };
    }
}
