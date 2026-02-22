<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BrandLogo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandLogoController extends Controller
{
    /**
     * Display a listing of brand logos.
     */
    public function index()
    {
        $brandLogos = BrandLogo::orderBy('sort_order')->paginate(15);

        return view('admin.brand-logos.index', compact('brandLogos'));
    }

    /**
     * Show the form for creating a new brand logo.
     */
    public function create()
    {
        return view('admin.brand-logos.create');
    }

    /**
     * Store a newly created brand logo.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo_image' => 'nullable|image|max:2048',
            'url' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo_image')) {
            $validated['logo_image'] = $request->file('logo_image')->store('uploads/brand-logos', 'public');
        }

        BrandLogo::create($validated);

        return redirect()->route('admin.brand-logos.index')->with('success', 'Brand logo created successfully.');
    }

    /**
     * Show the form for editing the specified brand logo.
     */
    public function edit(BrandLogo $brandLogo)
    {
        return view('admin.brand-logos.edit', compact('brandLogo'));
    }

    /**
     * Update the specified brand logo.
     */
    public function update(Request $request, BrandLogo $brandLogo)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo_image' => 'nullable|image|max:2048',
            'url' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo_image')) {
            if ($brandLogo->logo_image) {
                Storage::disk('public')->delete($brandLogo->logo_image);
            }
            $validated['logo_image'] = $request->file('logo_image')->store('uploads/brand-logos', 'public');
        }

        $brandLogo->update($validated);

        return redirect()->route('admin.brand-logos.index')->with('success', 'Brand logo updated successfully.');
    }

    /**
     * Remove the specified brand logo.
     */
    public function destroy(BrandLogo $brandLogo)
    {
        if ($brandLogo->logo_image) {
            Storage::disk('public')->delete($brandLogo->logo_image);
        }

        $brandLogo->delete();

        return redirect()->route('admin.brand-logos.index')->with('success', 'Brand logo deleted successfully.');
    }
}
