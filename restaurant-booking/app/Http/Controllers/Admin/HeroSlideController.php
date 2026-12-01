<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSlideController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:image,video',
            'media_file' => 'required|mimes:jpeg,png,webp,mp4,webm|max:20480', // 20MB limit for video support
        ]);

        if ($request->hasFile('media_file')) {
            $path = $request->file('media_file')->store('hero_slides', 'public');
            HeroSlide::create([
                'type' => $validated['type'],
                'path' => '/storage/' . $path,
                'sort_order' => HeroSlide::max('sort_order') + 1,
            ]);
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Hero slide added successfully.');
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:hero_slides,id',
        ]);

        foreach ($request->order as $index => $id) {
            HeroSlide::where('id', $id)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }

    public function toggle(HeroSlide $hero_slide)
    {
        $hero_slide->update(['is_active' => !$hero_slide->is_active]);
        return redirect()->back()->with('success', 'Slide visibility updated.');
    }

    public function destroy(HeroSlide $hero_slide)
    {
        if ($hero_slide->path && str_starts_with($hero_slide->path, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $hero_slide->path));
        }
        $hero_slide->delete();
        return redirect()->back()->with('success', 'Slide deleted.');
    }
}
