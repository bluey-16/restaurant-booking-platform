<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('timeslot_id')->nullable()->after('time_slot')->constrained('time_slots')->nullOnDelete();
            $table->boolean('terms_accepted')->default(false)->after('special_requests');
            $table->string('booking_reference')->unique()->nullable()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['timeslot_id']);
            $table->dropColumn(['timeslot_id', 'terms_accepted', 'booking_reference']);
        });
    }
};
