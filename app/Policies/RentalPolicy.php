<?php

namespace App\Policies;

use App\Enums\PaymentStatus;
use App\Enums\RentalStatus;
use App\Models\Rental;
use App\Models\User;

/**
 * Otorisasi tingkat data: pelanggan hanya boleh mengakses pesanannya sendiri.
 * Policy ditemukan otomatis oleh Laravel (Rental -> RentalPolicy).
 */
class RentalPolicy
{
    public function view(User $user, Rental $rental): bool
    {
        return $user->isAdmin() || $rental->user_id === $user->id;
    }

    public function uploadProof(User $user, Rental $rental): bool
    {
        return $rental->user_id === $user->id
            && in_array($rental->status, [RentalStatus::MenungguKonfirmasi, RentalStatus::Disetujui], true)
            && in_array($rental->payment_status, [PaymentStatus::BelumBayar, PaymentStatus::Ditolak], true);
    }
}
