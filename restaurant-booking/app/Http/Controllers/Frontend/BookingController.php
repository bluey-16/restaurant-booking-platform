<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'date' => 'required|date|after_or_equal:today',
            'time_slot' => 'required|date_format:H:i',
            'guest_count' => 'required|integer|min:1|max:20',
            'booking_type' => 'required|in:TABLE,PRIVATE_ROOM',
            'special_requests' => 'nullable|string|max:1000',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                // Determine capacity based on booking type. Assuming max restaurant capacity is 50.
                $maxCapacity = 50;

                // Concurrency control: Lock rows for this date/time to prevent overbooking
                $currentBooked = Booking::where('date', $validated['date'])
                    ->where('time_slot', $validated['time_slot'])
                    ->whereIn('status', ['PENDING', 'APPROVED'])
                    ->lockForUpdate()
                    ->sum('guest_count');

                if (($currentBooked + $validated['guest_count']) > $maxCapacity) {
                    throw ValidationException::withMessages([
                        'time_slot' => 'Sorry, we do not have enough capacity for this time slot.'
                    ]);
                }

                $booking = Booking::create(array_merge($validated, [
                    'status' => 'PENDING',
                    'email_sent' => false
                ]));

                // TODO: Dispatch Email notification to customer
                // TODO: Dispatch Event for Admin notification
            });

            return redirect()->back()->with('success', 'Your booking request has been received!');

        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'An error occurred while processing your booking. Please try again.');
        }
    }
}
