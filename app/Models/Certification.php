<?php

namespace App\Models;

use App\Models\Concerns\HasActiveOrderedScopes;
use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    use HasActiveOrderedScopes;

    protected $fillable = [
        'name',
        'code',
        'issuer',
        'category',
        'description',
        'badge_image',
        'valid_until',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'valid_until' => 'date',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
