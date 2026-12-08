<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

/**
 * Kebijakan akses resource booking.
 *
 * Pemilik booking (user_id) dapat melihat detail bookingnya sendiri.
 * Hanya admin yang dapat melihat daftar, memperbarui, atau menghapus booking.
 */
class BookingPolicy
{
    public function view(?User $user, Booking $booking): bool
    {
        if (!$user) {
            return false;
        }
        if ($user->role === 'admin') {
            return true;
        }
        return $booking->user_id === $user->id;
    }

    public function viewAny(?User $user): bool
    {
        return $user?->role === 'admin';
    }

    public function update(?User $user, Booking $booking): bool
    {
        return $user?->role === 'admin';
    }

    public function delete(?User $user, Booking $booking): bool
    {
        return $user?->role === 'admin';
    }
}
