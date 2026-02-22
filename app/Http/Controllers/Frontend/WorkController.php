<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\Page;
use App\Models\Tag;

class WorkController extends Controller
{
    public function index()
    {
        $caseStudies = CaseStudy::where('is_active', true)
            ->orderBy('sort_order')
            ->with(['metrics', 'tags'])
            ->get();

        $tags = Tag::where('type', 'case_study')->orderBy('name')->get();

        $page = Page::where('slug', 'work')->first();

        return view('frontend.work', compact('caseStudies', 'tags', 'page'));
    }

    public function show($slug)
    {
        $study = CaseStudy::where('slug', $slug)
            ->with(['metrics', 'tags'])
            ->firstOrFail();

        $relatedStudies = CaseStudy::where('id', '!=', $study->id)
            ->where('is_active', true)
            ->with('metrics')
            ->inRandomOrder()
            ->take(2)
            ->get();

        return view('frontend.case-study-show', compact('study', 'relatedStudies'));
    }
}
