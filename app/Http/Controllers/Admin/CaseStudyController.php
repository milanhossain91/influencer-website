<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\CaseStudyMetric;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CaseStudyController extends Controller
{
    /**
     * Display a listing of case studies.
     */
    public function index()
    {
        $caseStudies = CaseStudy::orderBy('sort_order')->paginate(15);

        return view('admin.case-studies.index', compact('caseStudies'));
    }

    /**
     * Show the form for creating a new case study.
     */
    public function create()
    {
        $tags = Tag::where('type', 'case_study')->get();

        return view('admin.case-studies.create', compact('tags'));
    }

    /**
     * Store a newly created case study.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:case_studies,slug',
            'brand_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'excerpt' => 'nullable|string',
            'challenge' => 'nullable|string',
            'solution' => 'nullable|string',
            'results' => 'nullable|string',
            'body' => 'nullable|string',
            'gradient_from' => 'nullable|string|max:255',
            'gradient_to' => 'nullable|string|max:255',
            'featured_image' => 'nullable|image|max:2048',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'metrics' => 'nullable|array',
            'metrics.*.value' => 'nullable|string|max:255',
            'metrics.*.label' => 'nullable|string|max:255',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('uploads/case-studies', 'public');
        }

        $caseStudy = CaseStudy::create(collect($validated)->except(['tags', 'metrics'])->toArray());

        if ($request->has('tags')) {
            $caseStudy->tags()->sync($request->input('tags'));
        }

        if ($request->has('metrics')) {
            foreach ($request->input('metrics') as $index => $metric) {
                if (!empty($metric['value']) || !empty($metric['label'])) {
                    $caseStudy->metrics()->create([
                        'metric_value' => $metric['value'] ?? null,
                        'metric_label' => $metric['label'] ?? null,
                        'sort_order' => $index,
                    ]);
                }
            }
        }

        return redirect()->route('admin.case-studies.index')->with('success', 'Case study created successfully.');
    }

    /**
     * Show the form for editing the specified case study.
     */
    public function edit(CaseStudy $caseStudy)
    {
        $caseStudy->load(['tags', 'metrics']);
        $tags = Tag::where('type', 'case_study')->get();

        return view('admin.case-studies.edit', compact('caseStudy', 'tags'));
    }

    /**
     * Update the specified case study.
     */
    public function update(Request $request, CaseStudy $caseStudy)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:case_studies,slug,' . $caseStudy->id,
            'brand_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'excerpt' => 'nullable|string',
            'challenge' => 'nullable|string',
            'solution' => 'nullable|string',
            'results' => 'nullable|string',
            'body' => 'nullable|string',
            'gradient_from' => 'nullable|string|max:255',
            'gradient_to' => 'nullable|string|max:255',
            'featured_image' => 'nullable|image|max:2048',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'metrics' => 'nullable|array',
            'metrics.*.value' => 'nullable|string|max:255',
            'metrics.*.label' => 'nullable|string|max:255',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('featured_image')) {
            if ($caseStudy->featured_image) {
                Storage::disk('public')->delete($caseStudy->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('uploads/case-studies', 'public');
        }

        $caseStudy->update(collect($validated)->except(['tags', 'metrics'])->toArray());

        if ($request->has('tags')) {
            $caseStudy->tags()->sync($request->input('tags'));
        }

        // Delete old metrics and create new ones
        $caseStudy->metrics()->delete();

        if ($request->has('metrics')) {
            foreach ($request->input('metrics') as $index => $metric) {
                if (!empty($metric['value']) || !empty($metric['label'])) {
                    $caseStudy->metrics()->create([
                        'metric_value' => $metric['value'] ?? null,
                        'metric_label' => $metric['label'] ?? null,
                        'sort_order' => $index,
                    ]);
                }
            }
        }

        return redirect()->route('admin.case-studies.index')->with('success', 'Case study updated successfully.');
    }

    /**
     * Remove the specified case study.
     */
    public function destroy(CaseStudy $caseStudy)
    {
        if ($caseStudy->featured_image) {
            Storage::disk('public')->delete($caseStudy->featured_image);
        }

        $caseStudy->tags()->detach();
        $caseStudy->metrics()->delete();
        $caseStudy->delete();

        return redirect()->route('admin.case-studies.index')->with('success', 'Case study deleted successfully.');
    }
}
