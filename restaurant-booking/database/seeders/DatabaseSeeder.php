<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'id' => Str::uuid(),
            'name' => 'Admin User',
            'email' => 'admin@vortex-et.com',
            'password' => Hash::make('password123'),
            'role' => 'ADMIN',
        ]);

        // Create Categories
        $catMeat = Category::create(['name_en' => 'Meat Dishes', 'name_am' => 'የስጋ ምግቦች']);
        $catVeg = Category::create(['name_en' => 'Vegetarian / Vegan', 'name_am' => 'የፆም ምግቦች']);
        $catDrinks = Category::create(['name_en' => 'Beverages', 'name_am' => 'መጠጦች']);

        // Create Menu Items
        MenuItem::create([
            'category_id' => $catMeat->id,
            'name_en' => 'Doro Wat',
            'name_am' => 'ዶሮ ወጥ',
            'description_en' => 'Spicy chicken stew slowly cooked in berbere sauce, served with hard-boiled egg.',
            'description_am' => 'በቅመም እና በበርበሬ የተሰራ የዶሮ ወጥ ከእንቁላል ጋር።',
            'price' => 18.50,
            'image_url' => 'https://images.unsplash.com/photo-1604328698692-f76ea9498e76?q=80&w=600&auto=format&fit=crop',
            'is_available' => true,
        ]);

        MenuItem::create([
            'category_id' => $catMeat->id,
            'name_en' => 'Kitfo',
            'name_am' => 'ክትፎ',
            'description_en' => 'Minced raw beef, marinated in mitmita and niter kibbeh (clarified butter).',
            'description_am' => 'በሚጥሚጣ እና በቅቤ የተለወሰ ጥሬ ስጋ።',
            'price' => 22.00,
            'image_url' => 'https://images.unsplash.com/photo-1544025162-8e1da4faecf0?q=80&w=600&auto=format&fit=crop',
            'is_available' => true,
        ]);

        MenuItem::create([
            'category_id' => $catVeg->id,
            'name_en' => 'Beyaynetu (Veggie Combo)',
            'name_am' => 'የፆም በያይነቱ',
            'description_en' => 'Assortment of vibrant lentil stews, collard greens, cabbage, and split peas on injera.',
            'description_am' => 'የተለያዩ የፆም ወጦች በኢንጀራ ላይ።',
            'price' => 16.50,
            'image_url' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?q=80&w=600&auto=format&fit=crop',
            'is_available' => true,
        ]);

        MenuItem::create([
            'category_id' => $catVeg->id,
            'name_en' => 'Shiro Tagamino',
            'name_am' => 'ሽሮ ተጋቢኖ',
            'description_en' => 'Thick and sizzling chickpea stew slow-cooked with garlic, ginger, and berbere.',
            'description_am' => 'በሸክላ የሚቀርብ ትኩስ ሽሮ።',
            'price' => 14.00,
            'image_url' => 'https://images.unsplash.com/photo-1662916893699-b1335029a1bd?q=80&w=600&auto=format&fit=crop',
            'is_available' => true,
        ]);

        MenuItem::create([
            'category_id' => $catDrinks->id,
            'name_en' => 'Traditional Coffee Ceremony',
            'name_am' => 'የቡና ማፍላት ስነ-ስርዓት',
            'description_en' => 'Freshly roasted, ground, and brewed Ethiopian coffee served traditionally.',
            'description_am' => 'በባህላዊ መንገድ የሚፈላ የኢትዮጵያ ቡና።',
            'price' => 12.00,
            'image_url' => 'https://images.unsplash.com/photo-1498804103079-a6351b050096?q=80&w=600&auto=format&fit=crop',
            'is_available' => true,
        ]);
    }
}
