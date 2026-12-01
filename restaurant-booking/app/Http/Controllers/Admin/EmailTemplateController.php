<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;

class EmailTemplateController extends Controller
{
    public function index()
    {
        $templates = EmailTemplate::orderBy('name')->get();
        return view('admin.email-templates.index', compact('templates'));
    }

    public function edit(EmailTemplate $emailTemplate)
    {
        return view('admin.email-templates.edit', compact('emailTemplate'));
    }

    public function update(Request $request, EmailTemplate $emailTemplate)
    {
        $validated = $request->validate([
            'subject_en' => 'required|string|max:255',
            'subject_am' => 'nullable|string|max:255',
            'body_en' => 'required|string',
            'body_am' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $emailTemplate->update(array_merge($validated, [
            'is_active' => $request->has('is_active')
        ]));

        return redirect()->route('admin.email-templates.index')->with('success', 'Email template updated successfully.');
    }
}
