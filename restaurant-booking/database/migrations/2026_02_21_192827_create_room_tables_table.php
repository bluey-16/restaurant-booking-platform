<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('room_tables', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name_or_number');
            $table->integer('capacity');
            $table->enum('type', ['GENERAL_FLOOR', 'PRIVATE_ROOM']);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_tables');
    }
};
