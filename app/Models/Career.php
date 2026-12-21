<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Career extends Model
{
    public const MAX_ATTACHMENT_MB = 50;

    protected $fillable = [
        'title',
        'slug',
        'department',
        'employment_type',
        'location',
        'experience_level',
        'application_documents',
        'attachment_path',
        'summary',
        'requirements',
        'closing_date',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'application_documents' => 'array',
            'requirements' => 'array',
            'closing_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function isFileOnly(): bool
    {
        return $this->title === '' && filled($this->attachment_path);
    }

    public function hasPdfAttachment(): bool
    {
        return str_ends_with($this->attachment_path ?? '', '.pdf');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(CareerApplication::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }
}
