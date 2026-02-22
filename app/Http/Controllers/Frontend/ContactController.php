<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use App\Models\OfficeLocation;
use App\Models\Page;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $offices = OfficeLocation::where('is_active', true)
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        $page = Page::where('slug', 'contact')->first();

        return view('frontend.contact', compact('offices', 'page'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required',
            'email' => 'required|email',
            'company' => 'required',
            'job_title' => 'nullable',
            'interest' => 'nullable',
            'message' => 'nullable|max:5000',
        ]);

        ContactSubmission::create(array_merge($validated, [
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]));

        return redirect()->back()->with('success', 'Thank you for your message! We will get back to you shortly.');
    }
}
