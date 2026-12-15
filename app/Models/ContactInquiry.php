<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactInquiry extends Model
{
    protected $fillable = [
        'service_id',
        'full_name',
        'company_name',
        'phone',
        'email',
        'service_interest',
        'project_brief',
        'attachment_path',
        'attachment_original_name',
        'status',
        'admin_notes',
        'ip_address',
        'user_agent',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    /**
     * Requested service (if selected from dropdown).
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
