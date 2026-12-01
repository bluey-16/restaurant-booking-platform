<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingSection;
use Illuminate\Http\Request;

class LandingSectionController extends Controller
{
    public function index()
    {
        $sections = LandingSection::orderBy('sort_order')->get();
        return view('admin.landing-sections.index', compact('sections'));
    }

    public function updateConfig(Request $request)
    {
        $validated = $request->validate([
            'sections' => 'required|array',
            'sections.*.id' => 'required|exists:landing_sections,id',
            'sections.*.sort_order' => 'required|integer',
            'sections.*.is_active' => 'required|boolean',
        ]);

        foreach ($validated['sections'] as $sectionData) {
            LandingSection::where('id', $sectionData['id'])->update([
                'sort_order' => $sectionData['sort_order'],
                'is_active' => $sectionData['is_active'],
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Landing page layout updated successfully.']);
    }
}
