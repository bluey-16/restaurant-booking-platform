<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->renameColumn('booking_reference', 'reference_code');
            $table->timestamp('approved_at')->nullable()->after('status');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->index(['date', 'timeslot_id']);
            $table->index('reference_code');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex(['date', 'timeslot_id']);
            $table->dropIndex(['reference_code']);
            $table->dropIndex(['created_at']);

            $table->dropColumn('approved_at');
            $table->renameColumn('reference_code', 'booking_reference');
        });
    }
};
