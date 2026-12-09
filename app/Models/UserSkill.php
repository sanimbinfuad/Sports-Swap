<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSkill extends Model
{
    public const PROFICIENCY_LEVELS = [
        'beginner' => 'Beginner',
        'intermediate' => 'Intermediate',
        'advanced' => 'Advanced',
        'expert' => 'Expert',
    ];

    protected $fillable = [
        'user_id',
        'sport_id',
        'proficiency_level',
        'years_experience',
        'qualifications',
    ];

    protected function casts(): array
    {
        return [
            'years_experience' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sport(): BelongsTo
    {
        return $this->belongsTo(Sport::class);
    }

    public function getProficiencyLabelAttribute(): string
    {
        return self::PROFICIENCY_LEVELS[$this->proficiency_level] ?? ucfirst($this->proficiency_level);
    }

    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeWithActiveSport(Builder $query): Builder
    {
        return $query->whereHas('sport', fn (Builder $q) => $q->active());
    }
}
