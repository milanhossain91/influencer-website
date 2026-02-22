<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BrandLogo;
use App\Models\CaseStudy;
use App\Models\Service;
use App\Models\SolutionPill;
use App\Models\Stat;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $solutionPills = SolutionPill::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $stats = Stat::where('display_page', 'home')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $caseStudies = CaseStudy::where('is_featured', true)
            ->where('is_active', true)
            ->with(['metrics', 'tags'])
            ->limit(4)
            ->get();

        $brandLogos = BrandLogo::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('frontend.home', compact(
            'services',
            'solutionPills',
            'stats',
            'caseStudies',
            'brandLogos'
        ));
    }
}
