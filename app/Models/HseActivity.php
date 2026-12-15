<?php

namespace App\Models;

use App\Models\Concerns\HasActiveOrderedScopes;
use Illuminate\Database\Eloquent\Model;

class HseActivity extends Model
{
    use HasActiveOrderedScopes;

    protected $fillable = [
        'title',
        'slug',
        'badge_label',
        'description',
        'image',
        'location',
        'activity_date',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
