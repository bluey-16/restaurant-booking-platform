<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit()
    {
        $settings = SiteSetting::firstOrCreate([], []);
        $heroSlides = \App\Models\HeroSlide::orderBy('sort_order', 'asc')->get();
        $storySlides = \App\Models\OurStorySlide::orderBy('sort_order', 'asc')->get();
        return view('admin.settings.edit', compact('settings', 'heroSlides', 'storySlides'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'hero_title_en' => 'nullable|string|max:255',
            'hero_title_am' => 'nullable|string|max:255',
            'hero_subtitle_en' => 'nullable|string|max:500',
            'hero_subtitle_am' => 'nullable|string|max:500',
            'hero_image_url' => 'nullable|url|max:500',
            'logo' => 'nullable|image|mimes:jpeg,png,webp,svg,gif|max:2048',
            'admin_logo' => 'nullable|image|mimes:jpeg,png,webp,svg,gif|max:2048',
            'footer_logo' => 'nullable|image|mimes:jpeg,png,webp,svg,gif|max:2048',
            'story_text_en' => 'nullable|string',
            'story_text_am' => 'nullable|string',
            'about_text_en' => 'nullable|string',
            'about_text_am' => 'nullable|string',
            'contact_phone' => 'nullable|string|max:30',
            'contact_email' => 'nullable|email|max:255',
            'admin_email' => 'nullable|email|max:255',
            'address_en' => 'nullable|string|max:255',
            'address_am' => 'nullable|string|max:255',
            'facebook_url' => 'nullable|url|max:500',
            'instagram_url' => 'nullable|url|max:500',
            'tiktok_url' => 'nullable|url|max:500',
            'opening_hours' => 'nullable|string|max:255',
            'google_maps_embed' => 'nullable|string',
            'footer_text_en' => 'nullable|string|max:500',
            'footer_text_am' => 'nullable|string|max:500',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $settings = SiteSetting::firstOrCreate([], []);

        // Handle Image Uploads
        $logos = ['logo', 'admin_logo', 'footer_logo'];
        foreach ($logos as $logo) {
            if ($request->hasFile($logo)) {
                $dbField = $logo . '_url';
                if ($settings->$dbField && str_starts_with($settings->$dbField, '/storage/')) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete(str_replace('/storage/', '', $settings->$dbField));
                }
                $path = $request->file($logo)->store('logos', 'public');
                $validated[$dbField] = '/storage/' . $path;
            }
        }

        // Clean up unneeded validation array keys before update
        unset($validated['logo']);
        unset($validated['admin_logo']);
        unset($validated['footer_logo']);

        $settings->update($validated);

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Settings saved successfully!');
    }
}
