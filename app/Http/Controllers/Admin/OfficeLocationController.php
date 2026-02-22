<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfficeLocation;
use Illuminate\Http\Request;

class OfficeLocationController extends Controller
{
    /**
     * Display a listing of office locations.
     */
    public function index()
    {
        $officeLocations = OfficeLocation::orderBy('sort_order')->paginate(15);

        return view('admin.office-locations.index', compact('officeLocations'));
    }

    /**
     * Show the form for creating a new office location.
     */
    public function create()
    {
        return view('admin.office-locations.create');
    }

    /**
     * Store a newly created office location.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'city' => 'required|string|max:255',
            'country' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'flag_emoji' => 'nullable|string|max:10',
            'label' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        OfficeLocation::create($validated);

        return redirect()->route('admin.office-locations.index')->with('success', 'Office location created successfully.');
    }

    /**
     * Show the form for editing the specified office location.
     */
    public function edit(OfficeLocation $officeLocation)
    {
        return view('admin.office-locations.edit', compact('officeLocation'));
    }

    /**
     * Update the specified office location.
     */
    public function update(Request $request, OfficeLocation $officeLocation)
    {
        $validated = $request->validate([
            'city' => 'required|string|max:255',
            'country' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'flag_emoji' => 'nullable|string|max:10',
            'label' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $officeLocation->update($validated);

        return redirect()->route('admin.office-locations.index')->with('success', 'Office location updated successfully.');
    }

    /**
     * Remove the specified office location.
     */
    public function destroy(OfficeLocation $officeLocation)
    {
        $officeLocation->delete();

        return redirect()->route('admin.office-locations.index')->with('success', 'Office location deleted successfully.');
    }
}
