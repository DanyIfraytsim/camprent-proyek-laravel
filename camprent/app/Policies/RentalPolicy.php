<?php

namespace App\Policies;

use App\Enums\PaymentStatus;
use App\Enums\RentalStatus;
use App\Models\Rental;
use App\Models\User;





class RentalPolicy
{
    public function view(User $user, Rental $rental): bool
    {
        return $user->isStaff() || (string) $rental->user_id === (string) $user->id;
    }

    public function uploadProof(User $user, Rental $rental): bool
    {
        return (string) $rental->user_id === (string) $user->id
            && in_array($rental->status, [RentalStatus::MenungguKonfirmasi, RentalStatus::Disetujui], true)
            && in_array($rental->payment_status, [PaymentStatus::BelumBayar, PaymentStatus::Ditolak], true);
    }
}
