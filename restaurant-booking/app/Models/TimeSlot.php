<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'label',
        'time',
        'max_capacity',
        'is_active',
        'day_of_week',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'timeslot_id');
    }

    /**
     * Get available capacity for a given date and booking type.
     */
    public function availableCapacity(string $date, string $bookingType = 'TABLE'): int
    {
        // 1. Calculate how many people have already booked this slot for this type
        $booked = $this->bookings()
            ->where('date', $date)
            ->where('booking_type', $bookingType)
            ->whereIn('status', ['PENDING', 'APPROVED'])
            ->sum('guest_count');

        // 2. Query actual tables from DB based on booking type
        $roomTableType = $bookingType === 'PRIVATE_ROOM' ? 'PRIVATE_ROOM' : 'GENERAL_FLOOR';

        $totalCapacityQuery = \App\Models\RoomTable::available()
            ->where('type', $roomTableType);

        // For general tables, we sum up. For private rooms, we might just sum up as well
        $totalCapacity = $totalCapacityQuery->sum('capacity') ?: $this->max_capacity; // Fallback to timeslot max if no tables defined

        return max(0, $totalCapacity - $booked);
    }

    /**
     * Check if this slot is available for a given date and party size.
     */
    public function isAvailableFor(string $date, int $guestCount, string $bookingType = 'TABLE'): bool
    {
        return $this->availableCapacity($date, $bookingType) >= $guestCount;
    }

    /**
     * Scope to only active slots.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
