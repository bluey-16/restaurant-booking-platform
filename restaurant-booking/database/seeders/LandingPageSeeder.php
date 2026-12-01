<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use App\Models\MenuItem;
use App\Models\NewsItem;
use App\Models\OurStorySlide;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class LandingPageSeeder extends Seeder
{
    public function run(): void
    {
        // ==================================================
        // 1. SITE SETTINGS (Global content & social links)
        // ==================================================
        SiteSetting::firstOrCreate([], [])->update([
            'hero_title_en' => 'Welcome to',
            'hero_title_am' => 'ሃበሻ ኢትስ',
            'hero_subtitle_en' => 'Authentic Ethiopian Cuisine served with the warmth of East African hospitality. Sit, share, and savour a tradition of taste.',
            'hero_subtitle_am' => 'መጀምሪያ፣ ባህላዊ የኢትዮጵያ ምግብ ቤት። ኑ፣ ሰብሰቡ፣ ጣፋጭ ምግባቸን ይቅሙ።',
            'story_text_en' => 'Since 2010, our family has shared the rich flavors of Ethiopia with the city. Every dish is crafted from generations-old recipes, prepared with the love and pride of a true Ethiopian home. Our injera is hand-made fresh each morning, our stews slow-cooked through the night.',
            'story_text_am' => 'ከ2010 ጀምሮ ቤተሰባችን የኢትዮጵያን ጣፋጭ ምግቦች ከከተማ ጋር ሲካፈሉ ቆይተዋል። ምርጥ አቅርቦት ባለ ቅመሞቻችን፣ ትዝታ ያዘሉ ምግቦቻችን፣ ምሽቱን ሙሉ ሲወጠጠሩ ከሚቀርቡ ሌሎች ጣዕሞቻችን ጋር ብላ፣ ቤታቸን ሰምቻ በቀና።',
            'contact_phone' => '+251 911 234 567',
            'contact_email' => 'hello@habeshaeats.com',
            'admin_email' => 'admin@habeshaeats.com',
            'address_en' => '123 Bole Road, Addis Ababa, Ethiopia',
            'address_am' => 'ቦሌ መንገድ 123, አዲስ አበባ, ኢትዮጵያ',
            'opening_hours' => 'Mon-Thu 11am-10pm | Fri-Sat 11am-11pm | Sunday Closed',
            'facebook_url' => 'https://facebook.com/habeshaeats',
            'instagram_url' => 'https://instagram.com/habeshaeats',
            'tiktok_url' => 'https://tiktok.com/@habeshaeats',
            'footer_text_en' => 'Bringing the authentic taste of Ethiopia to your table since 2010.',
            'footer_text_am' => 'ከ2010 ጀምሮ የኢትዮጵያ ጣዕምን ወደ ጠረጴዛዎ እናመጣሎታለን።',
            'seo_title' => 'Habesha Eats — Authentic Ethiopian Restaurant',
            'seo_description' => 'Experience the authentic flavors of Ethiopia at Habesha Eats. Fresh injera, rich stews, and warm hospitality in the heart of Addis Ababa.',
            'google_maps_embed' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3940.5382695263!2d38.7633!3d8.9806!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zOMKwNTgnNTAuMiJOIDM4wrA0NiczOS43IkU!5e0!3m2!1sen!2set!4v1600000000000!5m2!1sen!2set" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>',
        ]);

        $this->command->info('✓ Site Settings seeded.');

        // ==================================================
        // 2. HERO SLIDES (Unsplash Ethiopian restaurant images)
        // ==================================================
        if (HeroSlide::count() === 0) {
            $heroImages = [
                ['type' => 'image', 'path' => 'https://images.unsplash.com/photo-1586190848861-99aa4a171e90?q=80&w=1920&auto=format&fit=crop', 'sort_order' => 1],
                ['type' => 'image', 'path' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?q=80&w=1920&auto=format&fit=crop', 'sort_order' => 2],
                ['type' => 'image', 'path' => 'https://images.unsplash.com/photo-1567521464027-f127ff144326?q=80&w=1920&auto=format&fit=crop', 'sort_order' => 3],
            ];
            foreach ($heroImages as $slide) {
                HeroSlide::create($slide);
            }
            $this->command->info('✓ Hero Slides seeded.');
        }

        // ==================================================
        // 3. OUR STORY SLIDES
        // ==================================================
        if (OurStorySlide::count() === 0) {
            $storySlides = [
                [
                    'image_path' => 'https://images.unsplash.com/photo-1574656360341-3b7c80521ab2?q=80&w=800&auto=format&fit=crop',
                    'title_en' => 'Traditional Ethiopian Coffee Ceremony',
                    'title_am' => 'ባህላዊ የኢትዮጵያ ቡና ሥነ-ሥርዓት',
                    'text_en' => 'Our coffee ceremony is a time-honored tradition, bringing friends and family together over three rounds of freshly roasted beans.',
                    'text_am' => 'የቡና ሥነ-ሥርዓታችን ወዳጆችንና ቤተሰቦችን አንድ ላይ ያሰቧቸዋል።',
                    'sort_order' => 1,
                ],
                [
                    'image_path' => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?q=80&w=800&auto=format&fit=crop',
                    'title_en' => 'Freshly Made Injera Every Morning',
                    'title_am' => 'ባህላዊ እንጀራ ዕለት ዕለት',
                    'text_en' => 'Our injera is prepared fresh each morning from 100% teff flour, fermented the traditional way for that signature tangy flavour.',
                    'text_am' => 'የእኛ እንጀራ ዕለት ዕለት ትኩስ ሆኖ ከ100% ጤፍ ዱቄት ይዘጋጃል።',
                    'sort_order' => 2,
                ],
                [
                    'image_path' => 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?q=80&w=800&auto=format&fit=crop',
                    'title_en' => 'A Feast for Every Occasion',
                    'title_am' => 'ለሁሉም አጋጣሚ ድግስ',
                    'text_en' => 'Whether a private celebration or an intimate family dinner, our team crafts every experience with love and attention to detail.',
                    'text_am' => 'ልዩ ደስታ ወይም የቤተሰብ ምሳ ይሁን፣ ፍቅር ያዘለ አገልግሎት ሁልጊዜ ይቀርብ።',
                    'sort_order' => 3,
                ],
            ];
            foreach ($storySlides as $slide) {
                OurStorySlide::create($slide);
            }
            $this->command->info('✓ Our Story Slides seeded.');
        }

        // ==================================================
        // 4. MENU HIGHLIGHTS (6 featured dishes)
        // ==================================================
        if (MenuItem::where('is_highlight', true)->count() === 0) {
            // Get or create categories
            $catMeat = \App\Models\Category::firstOrCreate(['name_en' => 'Meat Dishes'], ['name_am' => 'የሥጋ ምግቦች']);
            $catVeg = \App\Models\Category::firstOrCreate(['name_en' => 'Vegetarian / Vegan'], ['name_am' => 'ቁርስ / ምግብ']);
            $catDrink = \App\Models\Category::firstOrCreate(['name_en' => 'Beverages'], ['name_am' => 'መጠጦች']);
            $catSpec = \App\Models\Category::firstOrCreate(['name_en' => 'Speciality'], ['name_am' => 'ልዩ ምግቦች']);

            $dishes = [
                [
                    'category_id' => $catMeat->id,
                    'name_en' => 'Doro Wat',
                    'name_am' => 'ዶሮ ወጥ',
                    'description_en' => 'Ethiopia\'s national dish — a rich, spiced chicken stew simmered in berbere sauce, served with a whole boiled egg on a bed of injera.',
                    'description_am' => 'የኢትዮጵያ ዋና ምግብ – ቅቤና በርበሬ ድብልቅ ውስጥ የተቀቀለ ዶሮ ወጥ።',
                    'price' => 285,
                    'image_url' => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?q=80&w=600&auto=format&fit=crop',
                    'is_highlight' => true,
                    'is_available' => true,
                    'sort_order' => 1,
                ],
                [
                    'category_id' => $catMeat->id,
                    'name_en' => 'Tibs',
                    'name_am' => 'ጥብስ',
                    'description_en' => 'Sautéed cuts of tender beef or lamb, tossed with onions, peppers, and rosemary. A crowd favorite seared to perfection.',
                    'description_am' => 'ቅቤ ውስጥ የተጠበሰ የበሬ ወይም ጥቅም ስጋ፣ ሽንኩርት፣ ቃሪያ ጋር።',
                    'price' => 320,
                    'image_url' => 'https://images.unsplash.com/photo-1529692236671-f1f6cf9683ba?q=80&w=600&auto=format&fit=crop',
                    'is_highlight' => true,
                    'is_available' => true,
                    'sort_order' => 2,
                ],
                [
                    'category_id' => $catVeg->id,
                    'name_en' => 'Shiro',
                    'name_am' => 'ሽሮ',
                    'description_en' => 'A creamy, velvety stew of ground chickpeas and broad beans blended with an aromatic spice mix. A vegetarian staple beloved by all.',
                    'description_am' => 'ቅቤ፣ ሽንኩርት፣ ቅምሚያ ጋር የሚዘጋጅ ሙሉ ሽሮ ወጥ።',
                    'price' => 180,
                    'image_url' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?q=80&w=600&auto=format&fit=crop',
                    'is_highlight' => true,
                    'is_available' => true,
                    'sort_order' => 3,
                ],
                [
                    'category_id' => $catSpec->id,
                    'name_en' => 'Kitfo',
                    'name_am' => 'ክትፎ',
                    'description_en' => 'Ethiopian steak tartare — minced prime beef seasoned generously with mitmita and niter kibbeh. Served raw, rare, or well-done.',
                    'description_am' => 'ምርጥ ቅቤ ክትፎ — ጥሬ ወይም አቀቀ ወይም ሰርዶ ምርጫ።',
                    'price' => 360,
                    'image_url' => 'https://images.unsplash.com/photo-1590779033100-9f60a05a013d?q=80&w=600&auto=format&fit=crop',
                    'is_highlight' => true,
                    'is_available' => true,
                    'sort_order' => 4,
                ],
                [
                    'category_id' => $catVeg->id,
                    'name_en' => 'Vegetarian Beyaynetu',
                    'name_am' => 'የጾም ቡፌ',
                    'description_en' => 'A colourful spread of six different lentil, vegetable, and grain dishes arranged on a large piece of injera. Perfect for sharing.',
                    'description_am' => 'አምስት ዓይነት የጾም ምግቦች — ሽምብራ አሽ፣ ቀይ ሽሮ፣ ቀይ አዝፋ፣ ፎሶሊያ፣ ቲማቲም።',
                    'price' => 220,
                    'image_url' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?q=80&w=600&auto=format&fit=crop',
                    'is_highlight' => true,
                    'is_available' => true,
                    'sort_order' => 5,
                ],
                [
                    'category_id' => $catDrink->id,
                    'name_en' => 'Tej (Honey Wine)',
                    'name_am' => 'ጠጅ',
                    'description_en' => 'Ethiopia\'s ancient fermented honey wine — golden, mildly sweet, and slightly fizzy. An authentic taste of Ethiopian tradition.',
                    'description_am' => 'ባህላዊ የኢትዮጵያ ጠጅ — ጽጌ ወርቃማ ቀለም፣ ጣፋጭ ጣዕም።',
                    'price' => 95,
                    'image_url' => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?q=80&w=600&auto=format&fit=crop',
                    'is_highlight' => true,
                    'is_available' => true,
                    'sort_order' => 6,
                ],
            ];
            foreach ($dishes as $dish) {
                MenuItem::create($dish);
            }
            $this->command->info('✓ Menu Highlights seeded.');
        }

        // ==================================================
        // 5. NEWS & EVENTS (3 recent items)
        // ==================================================
        if (NewsItem::count() === 0) {
            $newsItems = [
                [
                    'title_en' => 'Grand Opening of Our New Private Dining Room',
                    'title_am' => 'አዲስ የግል የምሳ ክፍል ልዩ መክፈቻ',
                    'content_en' => 'We are thrilled to announce the opening of our brand new private dining room — the perfect setting for birthdays, anniversaries, business dinners, and family celebrations. Capacity for up to 20 guests with a dedicated chef and full-service experience. Book your exclusive evening now.',
                    'content_am' => 'አዲስ የግል ምሳ ክፍላችን ተከፍቶ እናፌልጋለን — ልደቶች፣ ሰርጎች፣ ቤተሰብ ድግሶች ወይም የስራ ስብሰባዎችን ለማዘጋጀት ተስማሚ። እስከ 20 ሰዎች ሊበሉ ይችላሉ።',
                    'image_url' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?q=80&w=800&auto=format&fit=crop',
                    'is_active' => true,
                    'sort_order' => 1,
                ],
                [
                    'title_en' => 'Ethiopian New Year Celebration — Enqutatash Feast',
                    'title_am' => 'ዩቤልዩ ዕዳ — ሀዳር ኢትዮጵያዊ አዲስ ዓመት',
                    'content_en' => 'Join us this Enqutatash (Ethiopian New Year) for a festive multi-course feast featuring rare seasonal dishes, live traditional music, and a full honey wine selection. Limited seating — reserve your table today before it\'s gone.',
                    'content_am' => 'ለኢትዮጵያ አዲስ ዓመት ከእኛ ጋር ይሁኑ! ልዩ ኢትዮጵያዊ ምግቦች፣ ባህላዊ ሙዚቃ፣ ጠጅና ቡናን ይደሰቱ።',
                    'image_url' => 'https://images.unsplash.com/photo-1492138786289-d35ea832da43?q=80&w=800&auto=format&fit=crop',
                    'is_active' => true,
                    'sort_order' => 2,
                ],
                [
                    'title_en' => 'Weekend Brunch Menu Now Available',
                    'title_am' => 'የቅዳሜ-እሁድ ቡፌ አሁን ይገኛል',
                    'content_en' => 'Our new weekend brunch menu is here! Every Saturday and Sunday from 10am to 2pm, enjoy light Ethiopian breakfast dishes — fresh firfir, scrambled eggs with berbere, chechebsa, and our signature honey coffee alongside fresh juice and smoothies.',
                    'content_am' => 'ቅዳሜ እና እሁድ ከጧቱ 10–2 ድረስ ቡናን፣ ፍርፍር፣ ቸቸብሳ፣ ጤፍ ፓን ኬክ ጨምሮ ምርጥ ቁርስ።',
                    'image_url' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=800&auto=format&fit=crop',
                    'is_active' => true,
                    'sort_order' => 3,
                ],
            ];
            foreach ($newsItems as $item) {
                NewsItem::create($item);
            }
            $this->command->info('✓ News & Events seeded.');
        }

        // ==================================================
        // 6. TESTIMONIALS (5 reviews)
        // ==================================================
        if (Testimonial::count() === 0) {
            $testimonials = [
                [
                    'client_name' => 'Selam Tadesse',
                    'role_en' => 'Food Blogger, Addis Ababa',
                    'role_am' => 'የምግብ ጦማሪ, አዲስ አበባ',
                    'content_en' => 'Habesha Eats is the most authentic Ethiopian experience I\'ve had outside of my grandmother\'s home. The Doro Wat is extraordinary — deeply spiced, incredibly tender. The coffee ceremony is absolutely not to be missed!',
                    'content_am' => 'ሃበሻ ኢትስ ምርጥ ቦታ ነው፣ ዶሮ ወጡ ድንቅ ነው!',
                    'is_active' => true,
                    'sort_order' => 1,
                ],
                [
                    'client_name' => 'James Cartwright',
                    'role_en' => 'Travel Writer, London',
                    'role_am' => 'ተጓዥ ጸሐፊ, ለንደን',
                    'content_en' => 'I\'ve eaten Ethiopian food across three continents, and Habesha Eats stands proudly at the top. The ambiance transports you — the decor, the music, the smells. The beyaynetu is the best vegetarian meal I\'ve ever eaten. Will return every visit to Addis.',
                    'content_am' => 'ሃበሻ ኢትስ ምርጥ ቦታ ነው — ምግቡ፣ ማዕከሉ ሁሉ ድንቅ ነው!',
                    'is_active' => true,
                    'sort_order' => 2,
                ],
                [
                    'client_name' => 'Marta Bekele',
                    'role_en' => 'Local Regular Guest',
                    'role_am' => 'መደበኛ ደንበኛ',
                    'content_en' => 'We celebrated our anniversary here and were absolutely blown away. The staff remembered us from our first visit, the private room was beautifully set, and the Kitfo was cooked precisely to how we like it. This is our forever celebration spot.',
                    'content_am' => 'አመታዊ ዓመት ደቃ ክብረ-በዓሉን ይህ ቦታ ካሳለፍን ምርጥ ቀን ነበር!',
                    'is_active' => true,
                    'sort_order' => 3,
                ],
                [
                    'client_name' => 'Ahmed Hassan',
                    'role_en' => 'Business Executive, Nairobi',
                    'role_am' => 'የንግድ ሥራ ሃላፊ, ናይሮቢ',
                    'content_en' => 'Visiting Addis for business means one thing above all else — a dinner at Habesha Eats. The Tibs here is unmatched. I brought 10 colleagues last month and they are still talking about it. An incredible restaurant.',
                    'content_am' => 'ናይሮቢ ሆነ ሲሄድ ሁልጊዜ ሃበሻ ኢትስ ይጎበኛሉ። ጥብሱ ልዩ ጣዕም አለው!',
                    'is_active' => true,
                    'sort_order' => 4,
                ],
                [
                    'client_name' => 'Yohannes Girma',
                    'role_en' => 'Chef & Culinary Student',
                    'role_am' => 'ምግብ አብሳይ ተማሪ',
                    'content_en' => 'As a culinary student I came to observe, and left as a devoted fan. The technique behind every dish is flawless. The shiro has layers of flavor I have spent weeks trying to recreate. True masters of Ethiopian cooking.',
                    'content_am' => 'ሽሮው ልዩ ቅምሚያ አለው — ሥርዓቱ ምርጥ ነው!',
                    'is_active' => true,
                    'sort_order' => 5,
                ],
            ];
            foreach ($testimonials as $t) {
                Testimonial::create($t);
            }
            $this->command->info('✓ Testimonials seeded.');
        }

        $this->command->info('');
        $this->command->info('🎉 Landing Page Seed Complete! All sections populated.');
    }
}
