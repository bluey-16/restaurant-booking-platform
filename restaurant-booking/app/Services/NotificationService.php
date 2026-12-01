<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Notification;

class NotificationService
{
    public function createNewBookingNotification(Booking $booking)
    {
        $timeStr = \Carbon\Carbon::parse($booking->time_slot)->format('g:i A');
        $dateStr = \Carbon\Carbon::parse($booking->date)->format('M j');

        Notification::create([
            'type' => 'NEW_BOOKING',
            'booking_id' => $booking->id,
            'message' => "New Reservation: {$booking->customer_name} on {$dateStr} at {$timeStr} (Ref: {$booking->reference_code})",
        ]);
    }
}
