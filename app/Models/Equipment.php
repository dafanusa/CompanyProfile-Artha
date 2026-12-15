<?php

namespace App\Models;

use App\Models\Concerns\HasActiveOrderedScopes;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasActiveOrderedScopes;

    protected $table = 'equipments';

    protected $fillable = [
        'name',
        'slug',
        'category',
        'capacity_spec',
        'quantity',
        'condition_status',
        'image',
        'description',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
