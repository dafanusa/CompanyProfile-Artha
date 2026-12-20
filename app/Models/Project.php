<?php

namespace App\Models;

use App\Models\Concerns\HasActiveOrderedScopes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasActiveOrderedScopes;

    public const WORK_TYPES = ['project', 'renovation', 'maintenance'];

    protected $attributes = [
        'work_type' => 'project',
    ];

    protected $fillable = [
        'project_category_id',
        'title',
        'slug',
        'short_description',
        'description',
        'client_name',
        'location',
        'completion_year',
        'work_type',
        'status',
        'featured_image',
        'scope_highlights',
        'is_featured',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'scope_highlights' => 'array',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Category of the project.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
    }

    /**
     * Gallery images for this project.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function coverPath(): ?string
    {
        return $this->featured_image
            ?: $this->images->firstWhere('is_cover', true)?->image_path
            ?: $this->images->first()?->image_path;
    }

    /**
     * Testimonials associated with this project.
     */
    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }
}
