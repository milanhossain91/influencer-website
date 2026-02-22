<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\ContactSubmission;
use App\Models\JobListing;
use App\Models\NewsletterSubscriber;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $totalContacts = ContactSubmission::count();
        $unreadContacts = ContactSubmission::where('is_read', false)->count();
        $totalBlogPosts = BlogPost::count();
        $activeCaseStudies = CaseStudy::where('is_active', true)->count();
        $activeJobs = JobListing::where('is_active', true)->count();
        $newsletterSubscribers = NewsletterSubscriber::count();
        $totalUsers = User::count();

        $latestContacts = ContactSubmission::latest()->take(5)->get();
        $latestPosts = BlogPost::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalContacts',
            'unreadContacts',
            'totalBlogPosts',
            'activeCaseStudies',
            'activeJobs',
            'newsletterSubscribers',
            'totalUsers',
            'latestContacts',
            'latestPosts'
        ));
    }
}
