<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\EmailTemplate;
use App\Models\SiteSetting;
use App\Mail\BookingNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailService
{
    public function sendConfirmationEmail(Booking $booking)
    {
        $template = EmailTemplate::where('name', 'RESERVATION_CONFIRMATION')->where('is_active', true)->first();
        if (!$template)
            return;

        $subject = $this->parseTemplate(app()->getLocale() == 'am' ? ($template->subject_am ?: $template->subject_en) : $template->subject_en, $booking);
        $body = $this->parseTemplate(app()->getLocale() == 'am' ? ($template->body_am ?: $template->body_en) : $template->body_en, $booking);

        try {
            Mail::to($booking->customer_email)->send(new BookingNotification($subject, $body));
            $booking->update(['email_sent' => true]);
        } catch (\Exception $e) {
            Log::error('Failed to send confirmation email: ' . $e->getMessage());
        }
    }

    public function sendAdminNotification(Booking $booking)
    {
        $template = EmailTemplate::where('name', 'ADMIN_NEW_BOOKING_NOTIFICATION')->where('is_active', true)->first();
        if (!$template)
            return;

        $settings = SiteSetting::first();
        if (!$settings || empty($settings->admin_email))
            return;

        $subject = $this->parseTemplate($template->subject_en, $booking);
        $body = $this->parseTemplate($template->body_en, $booking);

        $adminEmails = explode(',', $settings->admin_email);
        $adminEmails = array_map('trim', $adminEmails);

        try {
            foreach ($adminEmails as $email) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    Mail::to($email)->send(new BookingNotification($subject, $body));
                }
            }
        } catch (\Exception $e) {
            Log::error('Failed to send admin notification email: ' . $e->getMessage());
        }
    }

    private function parseTemplate(string $content, Booking $booking): string
    {
        // Setup variables array
        $settings = SiteSetting::first();

        $variables = [
            '{{customer_name}}' => $booking->customer_name,
            '{{venue_name}}' => config('app.name'),
            '{{reservation_date}}' => \Carbon\Carbon::parse($booking->date)->format('l, F j, Y'),
            '{{reservation_time}}' => $booking->time_slot,
            '{{guest_count}}' => $booking->guest_count,
            '{{reference_code}}' => $booking->reference_code,
            '{{restaurant_address}}' => $settings ? ($settings->address_en ?? '') : '',
            '{{restaurant_email}}' => $settings ? ($settings->contact_email ?? '') : '',
            '{{restaurant_phone}}' => $settings ? ($settings->contact_phone ?? '') : '',
        ];

        // Replace all variables in content safely
        // Values are plain text, so we escape them to prevent XSS if they came from user input
        // However, HTML tags in the template body itself should remain intact
        foreach ($variables as $key => $val) {
            $content = str_replace($key, htmlspecialchars($val ?? '', ENT_QUOTES, 'UTF-8'), $content);
        }

        return $content;
    }
}
