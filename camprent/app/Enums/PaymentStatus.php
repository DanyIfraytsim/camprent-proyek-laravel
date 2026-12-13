<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case BelumBayar = 'belum_bayar';
    case MenungguVerifikasi = 'menunggu_verifikasi';
    case Terverifikasi = 'terverifikasi';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::BelumBayar => 'Belum dibayar',
            self::MenungguVerifikasi => 'Menunggu verifikasi',
            self::Terverifikasi => 'Terverifikasi',
            self::Ditolak => 'Bukti ditolak',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::BelumBayar => 'bg-slate-100 text-slate-800 ring-slate-300',
            self::MenungguVerifikasi => 'bg-amber-100 text-amber-900 ring-amber-300',
            self::Terverifikasi => 'bg-emerald-100 text-emerald-900 ring-emerald-300',
            self::Ditolak => 'bg-rose-100 text-rose-900 ring-rose-300',
        };
    }
}
