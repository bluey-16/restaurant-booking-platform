<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\RoomTable;
use Illuminate\Http\Request;

class RoomTableController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $type = $request->input('type');
        $area = $request->input('area_id');

        $query = RoomTable::with('area')->orderBy('name_or_number', 'asc');

        if ($search) {
            $query->where('name_or_number', 'like', "%{$search}%");
        }
        if ($type) {
            $query->where('type', $type);
        }
        if ($area) {
            $query->where('area_id', $area);
        }

        $roomsTables = $query->paginate(20)->withQueryString();
        $areas = Area::active()->orderBy('sort_order')->get();

        return view('admin.rooms-tables.index', compact('roomsTables', 'areas'));
    }

    public function create()
    {
        $areas = Area::active()->orderBy('sort_order')->get();
        return view('admin.rooms-tables.create', compact('areas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_or_number' => 'required|string|max:255|unique:room_tables,name_or_number',
            'capacity' => 'required|integer|min:1|max:100',
            'type' => 'required|in:GENERAL_FLOOR,PRIVATE_ROOM',
            'area_id' => 'nullable|exists:areas,id',
        ]);

        $validated['is_available'] = $request->has('is_available');

        RoomTable::create($validated);
        return redirect()->route('admin.rooms-tables.index')->with('success', 'Room/Table created successfully.');
    }

    public function edit(RoomTable $rooms_table)
    {
        $areas = Area::active()->orderBy('sort_order')->get();
        return view('admin.rooms-tables.edit', compact('rooms_table', 'areas'));
    }

    public function update(Request $request, RoomTable $rooms_table)
    {
        $validated = $request->validate([
            'name_or_number' => 'required|string|max:255|unique:room_tables,name_or_number,' . $rooms_table->id,
            'capacity' => 'required|integer|min:1|max:100',
            'type' => 'required|in:GENERAL_FLOOR,PRIVATE_ROOM',
            'area_id' => 'nullable|exists:areas,id',
        ]);

        $validated['is_available'] = $request->has('is_available');

        $rooms_table->update($validated);
        return redirect()->route('admin.rooms-tables.index')->with('success', 'Room/Table updated successfully.');
    }

    public function destroy(RoomTable $rooms_table)
    {
        $rooms_table->delete();
        return redirect()->route('admin.rooms-tables.index')->with('success', 'Room/Table deleted.');
    }
}
