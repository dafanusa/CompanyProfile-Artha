<?php

namespace App\Models;

use App\Models\Concerns\HasActiveOrderedScopes;
use Illuminate\Database\Eloquent\Model;

class ClientPartner extends Model
{
    use HasActiveOrderedScopes;

    protected $fillable = [
        'name',
        'sector',
        'divisions',
        'logo',
        'website_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'divisions' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
