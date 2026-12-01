<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LandingSection;

class LandingSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            ['key' => 'hero', 'name' => 'Hero Banner', 'sort_order' => 10],
            ['key' => 'menu_highlights', 'name' => 'Menu Highlights', 'sort_order' => 20],
            ['key' => 'news', 'name' => 'News & Events', 'sort_order' => 30],
            ['key' => 'story', 'name' => 'Our Story', 'sort_order' => 40],
            ['key' => 'testimonials', 'name' => 'Testimonials', 'sort_order' => 50],
            ['key' => 'map', 'name' => 'Location / Maps', 'sort_order' => 60],
            ['key' => 'cta', 'name' => 'Call to Action Block', 'sort_order' => 70],
        ];

        foreach ($sections as $sectionData) {
            LandingSection::updateOrCreate(
                ['key' => $sectionData['key']],
                $sectionData
            );
        }
    }
}
