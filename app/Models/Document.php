<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    protected $fillable = [
        'title',
        'content',
        'file_path',
        'status',
        'user_id'
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(Approval::class);
    }

    public function isFullyApproved(): bool
    {
        return $this->approvals()
            ->where('status', 'approved')
            ->count() === $this->approvals()->count();
    }

    public function isRejected(): bool
    {
        return $this->approvals()
            ->where('status', 'rejected')
            ->exists();
    }
}
