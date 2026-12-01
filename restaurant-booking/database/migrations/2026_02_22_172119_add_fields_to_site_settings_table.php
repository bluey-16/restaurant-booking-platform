<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->text('story_text_en')->nullable()->after('about_text_am');
            $table->text('story_text_am')->nullable()->after('story_text_en');
            $table->text('google_maps_embed')->nullable()->after('opening_hours');
            $table->string('footer_text_en')->nullable()->after('google_maps_embed');
            $table->string('footer_text_am')->nullable()->after('footer_text_en');
            $table->string('logo_url')->nullable()->after('hero_image_url');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['story_text_en', 'story_text_am', 'google_maps_embed', 'footer_text_en', 'footer_text_am', 'logo_url']);
        });
    }
};
