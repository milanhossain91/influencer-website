<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\OfficeLocation;
use App\Models\Page;
use App\Models\Stat;
use App\Models\TeamMember;

class AboutController extends Controller
{
    public function index()
    {
        $teamMembers = TeamMember::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $offices = OfficeLocation::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $stats = Stat::where('display_page', 'about')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $page = Page::where('slug', 'about')->first();

        return view('frontend.about', compact('teamMembers', 'offices', 'stats', 'page'));
    }
}
