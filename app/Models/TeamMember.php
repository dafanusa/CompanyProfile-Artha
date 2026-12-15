<?php

namespace App\Models;

use App\Models\Concerns\HasActiveOrderedScopes;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasActiveOrderedScopes;

    protected $fillable = [
        'name',
        'position',
        'department',
        'photo',
        'bio',
        'email',
        'linkedin_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
