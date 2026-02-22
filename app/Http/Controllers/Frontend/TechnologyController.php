<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Stat;

class TechnologyController extends Controller
{
    public function index()
    {
        $stats = Stat::where('display_page', 'technology')
            ->where('is_active', true)
            ->get();

        $page = Page::where('slug', 'technology')->first();

        return view('frontend.technology', compact('stats', 'page'));
    }
}
