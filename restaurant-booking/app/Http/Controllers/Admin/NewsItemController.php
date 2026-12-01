<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsItemController extends Controller
{
    public function index()
    {
        $news = NewsItem::orderBy('sort_order')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_en' => 'required|string|max:255',
            'title_am' => 'nullable|string|max:255',
            'content_en' => 'required|string',
            'content_am' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('news', 'public');
            $validated['image_url'] = '/storage/' . $path;
        }

        $validated['is_active'] = $request->has('is_active');

        NewsItem::create($validated);
        return redirect()->route('admin.news.index')->with('success', 'News item created successfully.');
    }

    public function edit(NewsItem $newsItem)
    {
        return view('admin.news.edit', compact('newsItem'));
    }

    public function update(Request $request, NewsItem $newsItem)
    {
        $validated = $request->validate([
            'title_en' => 'required|string|max:255',
            'title_am' => 'nullable|string|max:255',
            'content_en' => 'required|string',
            'content_am' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        if ($request->hasFile('image')) {
            if ($newsItem->image_url && str_starts_with($newsItem->image_url, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $newsItem->image_url));
            }
            $path = $request->file('image')->store('news', 'public');
            $validated['image_url'] = '/storage/' . $path;
        }

        $validated['is_active'] = $request->has('is_active');

        $newsItem->update($validated);
        return redirect()->route('admin.news.index')->with('success', 'News item updated successfully.');
    }

    public function destroy(NewsItem $newsItem)
    {
        if ($newsItem->image_url && str_starts_with($newsItem->image_url, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $newsItem->image_url));
        }
        $newsItem->delete();
        return redirect()->route('admin.news.index')->with('success', 'News item deleted.');
    }

    public function updateOrder(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:news_items,id',
            'items.*.sort_order' => 'required|integer',
        ]);

        foreach ($validated['items'] as $itemData) {
            NewsItem::where('id', $itemData['id'])->update(['sort_order' => $itemData['sort_order']]);
        }

        return response()->json(['success' => true]);
    }
}
