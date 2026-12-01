<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        $areas = Area::withCount('tables')->orderBy('sort_order')->paginate(20);
        return view('admin.areas.index', compact('areas'));
    }

    public function create()
    {
        return view('admin.areas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_en' => 'required|string|max:255|unique:areas,name_en',
            'name_am' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] ??= Area::max('sort_order') + 1;

        Area::create($validated);

        return redirect()->route('admin.areas.index')->with('success', 'Area created successfully.');
    }

    public function edit(Area $area)
    {
        return view('admin.areas.edit', compact('area'));
    }

    public function update(Request $request, Area $area)
    {
        $validated = $request->validate([
            'name_en' => 'required|string|max:255|unique:areas,name_en,' . $area->id,
            'name_am' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $area->update($validated);

        return redirect()->route('admin.areas.index')->with('success', 'Area updated successfully.');
    }

    public function destroy(Area $area)
    {
        // Nullify area_id on linked tables before deleting
        $area->tables()->update(['area_id' => null]);
        $area->delete();

        return redirect()->route('admin.areas.index')->with('success', 'Area deleted.');
    }

    public function toggle(Area $area)
    {
        $area->update(['is_active' => !$area->is_active]);
        return back()->with('success', 'Area status updated.');
    }
}
