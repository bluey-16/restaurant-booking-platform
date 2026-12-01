<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $settings = \App\Models\SiteSetting::first();
        $sections = \App\Models\LandingSection::active()->orderBy('sort_order')->get();
        $news = \App\Models\NewsItem::active()->orderBy('sort_order')->orderBy('created_at', 'desc')->take(3)->get();
        $testimonials = \App\Models\Testimonial::active()->orderBy('sort_order')->orderBy('created_at', 'desc')->get();
        $menuHighlights = \App\Models\MenuItem::where('is_highlight', true)->orderBy('sort_order')->take(6)->get();
        $heroSlides = \App\Models\HeroSlide::active()->orderBy('sort_order')->get();
        $storySlides = \App\Models\OurStorySlide::active()->orderBy('sort_order')->get();

        return view('welcome', compact('settings', 'sections', 'news', 'testimonials', 'menuHighlights', 'heroSlides', 'storySlides'));
    }

    public function menu()
    {
        $categories = Category::with('menuItems')->get();
        return view('menu', compact('categories'));
    }
}
