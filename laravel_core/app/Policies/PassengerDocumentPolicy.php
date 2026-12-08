<?php

namespace App\Policies;

use App\Models\Passenger;
use App\Models\User;

/**
 * Kebijakan akses unduhan dokumen privat penumpang (KTP/Paspor).
 *
 * Hanya pemilik booking yang bersangkutan atau admin yang dapat
 * mengunduh dokumen identitas penumpang.
 */
class PassengerDocumentPolicy
{
    public function view(?User $user, Passenger $passenger): bool
    {
        if (!$user) {
            return false;
        }
        if ($user->role === 'admin') {
            return true;
        }

        return $passenger->booking->user_id === $user->id;
    }

    public function download(?User $user, Passenger $passenger): bool
    {
        return $this->view($user, $passenger);
    }
}
