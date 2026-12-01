<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\TimeSlot;
use App\Services\EmailService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function show()
    {
        $timeSlots = TimeSlot::active()->orderBy('time')->get();
        return view('reserve', compact('timeSlots'));
    }

    /**
     * AJAX endpoint: check how many seats are available for a given date + timeslot.
     */
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'timeslot_id' => 'required|exists:time_slots,id',
            'booking_type' => 'nullable|in:TABLE,PRIVATE_ROOM',
        ]);

        $slot = TimeSlot::findOrFail($request->timeslot_id);
        $type = $request->input('booking_type', 'TABLE');
        $available = $slot->availableCapacity($request->date, $type);

        return response()->json([
            'available' => $available,
            'max_capacity' => \App\Models\RoomTable::available()->where('type', $type === 'PRIVATE_ROOM' ? 'PRIVATE_ROOM' : 'GENERAL_FLOOR')->sum('capacity') ?: $slot->max_capacity,
            'label' => $slot->label,
            'type' => $type
        ]);
    }

    public function store(Request $request, EmailService $emailService, NotificationService $notificationService)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:30',
            'date' => 'required|date|after_or_equal:today',
            'timeslot_id' => 'required|exists:time_slots,id',
            'guest_count' => 'required|integer|min:1|max:100',
            'booking_type' => 'required|in:TABLE,PRIVATE_ROOM',
            'special_requests' => 'nullable|string|max:1000',
            'terms_accepted' => 'accepted',
        ]);

        try {
            $booking = DB::transaction(function () use ($validated, $emailService, $notificationService) {
                $slot = TimeSlot::lockForUpdate()->findOrFail($validated['timeslot_id']);
                $available = $slot->availableCapacity($validated['date'], $validated['booking_type']);

                if ($available < $validated['guest_count']) {
                    abort(422, "Sorry, only {$available} spots remain for this time slot on the selected date.");
                }

                // Generate a unique reference code like #8BDDA
                do {
                    $reference = '#' . strtoupper(Str::random(5));
                } while (Booking::where('reference_code', $reference)->exists());

                $booking = Booking::create(array_merge($validated, [
                    'reference_code' => $reference,
                    'time_slot' => Carbon::parse($slot->time)->format('H:i'),
                    'status' => 'APPROVED',
                    'approved_at' => now(),
                    'email_sent' => false,
                    'terms_accepted' => true,
                ]));

                // Dispatch emails
                $emailService->sendConfirmationEmail($booking);
                $emailService->sendAdminNotification($booking);

                // Create DB Notification
                $notificationService->createNewBookingNotification($booking);

                return $booking;
            });

            return redirect()->route('reserve.confirmed', ltrim($booking->reference_code, '#'));

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage() ?: 'Could not complete your booking. Please try again.');
        }
    }

    public function confirmed(string $reference)
    {
        $booking = Booking::where('reference_code', '#' . $reference)->firstOrFail();
        return view('reserve-confirmed', compact('booking'));
    }
}
