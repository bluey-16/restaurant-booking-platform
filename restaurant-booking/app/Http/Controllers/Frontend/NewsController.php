<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\NewsItem;
use App\Models\SiteSetting;

class NewsController extends Controller
{
    public function show(NewsItem $news)
    {
        abort_if(!$news->is_active, 404);

        $settings = SiteSetting::first();
        $related = NewsItem::active()
            ->where('id', '!=', $news->id)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('news.show', compact('news', 'settings', 'related'));
    }
}
