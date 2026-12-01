<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index()
    {
        $menuItems = MenuItem::with('category')->orderBy('sort_order')->orderBy('created_at', 'desc')->paginate(50);
        return view('admin.menu.index', compact('menuItems'));
    }

    public function create()
    {
        $categories = Category::all();
        if ($categories->isEmpty()) {
            return redirect()->route('admin.categories.create')->with('error', 'Please create a Menu Category first.');
        }
        return view('admin.menu.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name_en' => 'required|string|max:255',
            'name_am' => 'required|string|max:255',
            'description_en' => 'nullable|string',
            'description_am' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('menu', 'public');
            $validated['image_url'] = '/storage/' . $path;
        }

        $validated['is_available'] = $request->has('is_available');
        $validated['is_highlight'] = $request->has('is_highlight');

        MenuItem::create($validated);
        return redirect()->route('admin.menu.index')->with('success', 'Menu item added successfully.');
    }

    public function edit(MenuItem $menu)
    {
        $categories = Category::all();
        return view('admin.menu.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, MenuItem $menu)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name_en' => 'required|string|max:255',
            'name_am' => 'required|string|max:255',
            'description_en' => 'nullable|string',
            'description_am' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // delete old image if exists
            if ($menu->image_url && str_starts_with($menu->image_url, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $menu->image_url));
            }
            $path = $request->file('image')->store('menu', 'public');
            $validated['image_url'] = '/storage/' . $path;
        }

        $validated['is_available'] = $request->has('is_available');
        $validated['is_highlight'] = $request->has('is_highlight');

        $menu->update($validated);
        return redirect()->route('admin.menu.index')->with('success', 'Menu item updated.');
    }

    public function destroy(MenuItem $menu)
    {
        if ($menu->image_url && str_starts_with($menu->image_url, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $menu->image_url));
        }
        $menu->delete();
        return redirect()->route('admin.menu.index')->with('success', 'Menu item deleted.');
    }

    public function updateOrder(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:menu_items,id',
            'items.*.sort_order' => 'required|integer',
        ]);

        foreach ($validated['items'] as $itemData) {
            MenuItem::where('id', $itemData['id'])->update(['sort_order' => $itemData['sort_order']]);
        }

        return response()->json(['success' => true]);
    }
}
