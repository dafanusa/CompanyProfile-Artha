<?php

namespace App\Models;

use App\Models\Concerns\HasActiveOrderedScopes;
use Illuminate\Database\Eloquent\Model;

class CompanyProfileTab extends Model
{
    use HasActiveOrderedScopes;

    protected $fillable = [
        'slug',
        'tab_label',
        'highlight_metric',
        'highlight_subtitle',
        'title',
        'narrative',
        'achievements',
        'media_type',
        'media_path',
        'video_url',
        'quote_caption',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'achievements' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
