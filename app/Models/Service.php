<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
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
        'icon_class',
        'short_description',
        'full_description',
        'stat_value',
        'stat_label',
        'stat_value_2',
        'stat_label_2',
        'icon_color_class',
        'sort_order',
        'is_active',
        'image',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the solution pills for the service.
     */
    public function solutionPills(): HasMany
    {
        return $this->hasMany(SolutionPill::class);
    }
}
