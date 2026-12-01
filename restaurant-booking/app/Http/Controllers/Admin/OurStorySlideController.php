<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OurStorySlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OurStorySlideController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,webp,jpg|max:5120', // 5MB limit
            'title_en' => 'nullable|string|max:255',
            'title_am' => 'nullable|string|max:255',
            'text_en' => 'nullable|string',
            'text_am' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('story_slides', 'public');

            OurStorySlide::create([
                'image_path' => '/storage/' . $path,
                'title_en' => $validated['title_en'],
                'title_am' => $validated['title_am'],
                'text_en' => $validated['text_en'],
                'text_am' => $validated['text_am'],
                'sort_order' => OurStorySlide::max('sort_order') + 1,
            ]);
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Our Story slide added successfully.');
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:our_story_slides,id',
        ]);

        foreach ($request->order as $index => $id) {
            OurStorySlide::where('id', $id)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }

    public function toggle(OurStorySlide $story_slide)
    {
        $story_slide->update(['is_active' => !$story_slide->is_active]);
        return redirect()->back()->with('success', 'Slide visibility updated.');
    }

    public function destroy(OurStorySlide $story_slide)
    {
        if ($story_slide->image_path && str_starts_with($story_slide->image_path, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $story_slide->image_path));
        }
        $story_slide->delete();
        return redirect()->back()->with('success', 'Slide deleted.');
    }
}
