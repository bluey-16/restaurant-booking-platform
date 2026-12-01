<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            // Re-using exiting 'logo_url' for primary, but to be clear, we will just add the others
            // that the user described: "Admin panel logo", "Fallback logo" 
            // We'll rename them semantically
            $table->string('admin_logo_url')->nullable()->after('logo_url');
            $table->string('footer_logo_url')->nullable()->after('admin_logo_url');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn('admin_logo_url');
            $table->dropColumn('footer_logo_url');
        });
    }
};
