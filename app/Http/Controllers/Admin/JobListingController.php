<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JobListingController extends Controller
{
    /**
     * Display a listing of job listings.
     */
    public function index()
    {
        $jobListings = JobListing::orderBy('sort_order')->paginate(15);

        return view('admin.job-listings.index', compact('jobListings'));
    }

    /**
     * Show the form for creating a new job listing.
     */
    public function create()
    {
        return view('admin.job-listings.create');
    }

    /**
     * Store a newly created job listing.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:job_listings,slug',
            'department' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'work_mode' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'salary_range' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $validated['is_active'] = $request->boolean('is_active');

        JobListing::create($validated);

        return redirect()->route('admin.job-listings.index')->with('success', 'Job listing created successfully.');
    }

    /**
     * Show the form for editing the specified job listing.
     */
    public function edit(JobListing $jobListing)
    {
        return view('admin.job-listings.edit', compact('jobListing'));
    }

    /**
     * Update the specified job listing.
     */
    public function update(Request $request, JobListing $jobListing)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:job_listings,slug,' . $jobListing->id,
            'department' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'work_mode' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'salary_range' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $validated['is_active'] = $request->boolean('is_active');

        $jobListing->update($validated);

        return redirect()->route('admin.job-listings.index')->with('success', 'Job listing updated successfully.');
    }

    /**
     * Remove the specified job listing.
     */
    public function destroy(JobListing $jobListing)
    {
        $jobListing->delete();

        return redirect()->route('admin.job-listings.index')->with('success', 'Job listing deleted successfully.');
    }
}
