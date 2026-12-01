<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'hero_title_en',
        'hero_title_am',
        'hero_subtitle_en',
        'hero_subtitle_am',
        'hero_image_url',
        'logo_url',
        'admin_logo_url',
        'footer_logo_url',
        'story_text_en',
        'story_text_am',
        'about_text_en',
        'about_text_am',
        'contact_phone',
        'contact_email',
        'admin_email',
        'address_en',
        'address_am',
        'facebook_url',
        'instagram_url',
        'tiktok_url',
        'opening_hours',
        'google_maps_embed',
        'footer_text_en',
        'footer_text_am',
        'seo_title',
        'seo_description',
    ];
}
