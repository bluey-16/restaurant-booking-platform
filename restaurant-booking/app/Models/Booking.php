<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'reference_code',
        'customer_name',
        'customer_email',
        'customer_phone',
        'date',
        'time_slot',
        'timeslot_id',
        'guest_count',
        'booking_type',
        'room_id',
        'status',
        'special_requests',
        'terms_accepted',
        'email_sent',
        'approved_at',
    ];

    protected $casts = [
        'terms_accepted' => 'boolean',
        'email_sent' => 'boolean',
        'approved_at' => 'datetime',
        'date' => 'date',
    ];

    public function timeSlot()
    {
        return $this->belongsTo(TimeSlot::class, 'timeslot_id');
    }
}
