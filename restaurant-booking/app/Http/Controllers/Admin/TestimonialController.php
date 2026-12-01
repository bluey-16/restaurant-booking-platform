<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('sort_order')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'role_en' => 'nullable|string|max:255',
            'role_am' => 'nullable|string|max:255',
            'content_en' => 'required|string',
            'content_am' => 'nullable|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('testimonials', 'public');
            $validated['avatar_url'] = '/storage/' . $path;
        }

        $validated['is_active'] = $request->has('is_active');

        Testimonial::create($validated);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added successfully.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'role_en' => 'nullable|string|max:255',
            'role_am' => 'nullable|string|max:255',
            'content_en' => 'required|string',
            'content_am' => 'nullable|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($testimonial->avatar_url && str_starts_with($testimonial->avatar_url, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $testimonial->avatar_url));
            }
            $path = $request->file('avatar')->store('testimonials', 'public');
            $validated['avatar_url'] = '/storage/' . $path;
        }

        $validated['is_active'] = $request->has('is_active');

        $testimonial->update($validated);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->avatar_url && str_starts_with($testimonial->avatar_url, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $testimonial->avatar_url));
        }
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted.');
    }

    public function updateOrder(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:testimonials,id',
            'items.*.sort_order' => 'required|integer',
        ]);

        foreach ($validated['items'] as $itemData) {
            Testimonial::where('id', $itemData['id'])->update(['sort_order' => $itemData['sort_order']]);
        }

        return response()->json(['success' => true]);
    }
}
