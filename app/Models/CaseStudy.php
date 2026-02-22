<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CaseStudy extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'brand_name',
        'description',
        'excerpt',
        'challenge',
        'solution',
        'results',
        'body',
        'gradient_from',
        'gradient_to',
        'featured_image',
        'is_featured',
        'sort_order',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the tags associated with the case study.
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'case_study_tags');
    }

    /**
     * Get the metrics for the case study.
     */
    public function metrics(): HasMany
    {
        return $this->hasMany(CaseStudyMetric::class);
    }
}
