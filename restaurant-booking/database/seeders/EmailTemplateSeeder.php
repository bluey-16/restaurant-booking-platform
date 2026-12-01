<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EmailTemplate;

class EmailTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'name' => 'RESERVATION_CONFIRMATION',
                'subject_en' => 'Your Reservation is Confirmed - {{venue_name}}',
                'subject_am' => 'የቦታ ማስያዣዎ ተረጋግጧል - {{venue_name}}',
                'body_en' => '<p>Dear {{customer_name}},</p><p>Your reservation has been successfully confirmed. Thank you for booking with us.</p><p><strong>Date & Time:</strong> {{reservation_date}} at {{reservation_time}}<br><strong>Guests:</strong> {{guest_count}}<br><strong>Reference Code:</strong> {{reference_code}}</p><p>We look forward to serving you!</p>',
                'body_am' => '<p>ውድ {{customer_name}},</p><p>የቦታ ማስያዣዎ በተሳካ ሁኔታ ተረጋግጧል። ከእኛ ጋር ቦታ ስላስያዙ እናመሰግናለን።</p><p><strong>ቀን እና ሰዓት:</strong> {{reservation_date}} በ {{reservation_time}}<br><strong>እንግዶች:</strong> {{guest_count}}<br><strong>የማጣቀሻ ኮድ:</strong> {{reference_code}}</p><p>እርስዎን ለማገልገል በጉጉት እንጠብቃለን!</p>',
                'is_active' => true,
            ],
            [
                'name' => 'ADMIN_NEW_BOOKING_NOTIFICATION',
                'subject_en' => 'New Booking: {{customer_name}} on {{reservation_date}}',
                'subject_am' => 'አዲስ ማስያዣ: {{customer_name}} በ {{reservation_date}}',
                'body_en' => '<p>A new reservation has been received.</p><p><strong>Name:</strong> {{customer_name}}<br><strong>Date/Time:</strong> {{reservation_date}} at {{reservation_time}}<br><strong>Guests:</strong> {{guest_count}}<br><strong>Reference Code:</strong> {{reference_code}}</p>',
                'body_am' => '<p>አዲስ የቦታ ማስያዣ ደርሷል።</p><p><strong>ስም:</strong> {{customer_name}}<br><strong>ቀን/ሰዓት:</strong> {{reservation_date}} በ {{reservation_time}}<br><strong>እንግዶች:</strong> {{guest_count}}<br><strong>የማጣቀሻ ኮድ:</strong> {{reference_code}}</p>',
                'is_active' => true,
            ]
        ];

        foreach ($templates as $template) {
            EmailTemplate::firstOrCreate(['name' => $template['name']], $template);
        }
    }
}
