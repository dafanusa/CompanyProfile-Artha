<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CareerApplication extends Model
{
    protected $fillable = [
        'career_id',
        'position_title',
        'full_name',
        'phone',
        'email',
        'domicile',
        'experience_summary',
        'cv_path',
        'cv_original_name',
        'drive_file_id',
        'drive_file_url',
        'status',
        'admin_notes',
    ];

    public function career(): BelongsTo
    {
        return $this->belongsTo(Career::class);
    }
}
