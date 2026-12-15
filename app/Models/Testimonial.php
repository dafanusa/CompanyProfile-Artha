<?php

namespace App\Models;

use App\Models\Concerns\HasActiveOrderedScopes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    use HasActiveOrderedScopes;

    protected $fillable = [
        'project_id',
        'client_name',
        'client_position',
        'company_name',
        'avatar',
        'quote',
        'rating',
        'is_featured',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Optional related project.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
