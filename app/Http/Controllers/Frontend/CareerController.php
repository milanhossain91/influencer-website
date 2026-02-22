<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use App\Models\Page;

class CareerController extends Controller
{
    public function index()
    {
        $jobsByDepartment = JobListing::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('department');

        $page = Page::where('slug', 'careers')->first();

        return view('frontend.careers', compact('jobsByDepartment', 'page'));
    }

    public function show($slug)
    {
        $job = JobListing::where('slug', $slug)->firstOrFail();

        return view('frontend.job-show', compact('job'));
    }
}
