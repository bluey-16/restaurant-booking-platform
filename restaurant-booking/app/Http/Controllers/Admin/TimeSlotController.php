<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TimeSlot;
use Illuminate\Http\Request;

class TimeSlotController extends Controller
{
    public function index()
    {
        $timeSlots = TimeSlot::orderBy('time')->get();
        return view('admin.time-slots.index', compact('timeSlots'));
    }

    public function create()
    {
        return view('admin.time-slots.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:50',
            'time' => 'required|date_format:H:i',
            'max_capacity' => 'required|integer|min:1|max:500',
            'is_active' => 'boolean',
            'day_of_week' => 'nullable|integer|min:0|max:6',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        TimeSlot::create($validated);

        return redirect()->route('admin.time-slots.index')
            ->with('success', 'Time slot created successfully.');
    }

    public function edit(TimeSlot $timeSlot)
    {
        return view('admin.time-slots.form', compact('timeSlot'));
    }

    public function update(Request $request, TimeSlot $timeSlot)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:50',
            'time' => 'required|date_format:H:i',
            'max_capacity' => 'required|integer|min:1|max:500',
            'is_active' => 'boolean',
            'day_of_week' => 'nullable|integer|min:0|max:6',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $timeSlot->update($validated);

        return redirect()->route('admin.time-slots.index')
            ->with('success', 'Time slot updated successfully.');
    }

    public function destroy(TimeSlot $timeSlot)
    {
        $timeSlot->delete();
        return redirect()->route('admin.time-slots.index')
            ->with('success', 'Time slot deleted.');
    }
}
