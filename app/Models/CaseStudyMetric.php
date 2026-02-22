<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseStudyMetric extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'case_study_id',
        'metric_value',
        'metric_label',
        'sort_order',
    ];

    /**
     * Get the case study that owns the metric.
     */
    public function caseStudy(): BelongsTo
    {
        return $this->belongsTo(CaseStudy::class);
    }
}
