<?php

namespace App\Models;

use App\Models\Concerns\HasActiveOrderedScopes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasActiveOrderedScopes;

    protected $fillable = [
        'title',
        'slug',
        'category_label',
        'short_description',
        'description',
        'icon',
        'image',
        'scope_of_work',
        'technical_standards',
        'is_featured',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'scope_of_work' => 'array',
            'technical_standards' => 'array',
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
     * Inquiries requesting this service.
     */
    public function inquiries(): HasMany
    {
        return $this->hasMany(ContactInquiry::class);
    }
}
