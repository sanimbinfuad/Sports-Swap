<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserReport extends Model
{
    public const REASONS = [
        'harassment' => 'Harassment or abuse',
        'inappropriate_behavior' => 'Inappropriate behaviour',
        'fake_profile' => 'Fake profile or spam',
        'no_show' => 'Repeated no-shows',
        'other' => 'Other',
    ];

    public const STATUSES = ['open', 'under_review', 'resolved', 'dismissed'];

    protected $fillable = [
        'reporter_id',
        'reported_user_id',
        'reason',
        'details',
        'status',
        'reviewed_by',
        'admin_note',
        'resolved_at',
    ];

    protected $casts = ['resolved_at' => 'datetime'];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reportedUser()
    {
        return $this->belongsTo(User::class, 'reported_user_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopeOpen($query)
    {
        return $query->whereIn('status', ['open', 'under_review']);
    }

    public function isClosed(): bool
    {
        return in_array($this->status, ['resolved', 'dismissed']);
    }

    public function reasonLabel(): string
    {
        return self::REASONS[$this->reason] ?? ucfirst(str_replace('_', ' ', $this->reason));
    }

    public function statusLabel(): string
    {
        return ucfirst(str_replace('_', ' ', $this->status));
    }
}
