<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningGoal extends Model
{
    public const ABILITY_LEVELS = [
        'none' => 'No Experience',
        'beginner' => 'Beginner',
        'intermediate' => 'Intermediate',
        'advanced' => 'Advanced',
    ];

    public const PREFERRED_LEVELS = [
        'beginner' => 'Beginner',
        'intermediate' => 'Intermediate',
        'advanced' => 'Advanced',
        'expert' => 'Expert',
    ];

    protected $fillable = [
        'user_id',
        'sport_id',
        'current_ability',
        'preferred_level',
        'objectives',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sport(): BelongsTo
    {
        return $this->belongsTo(Sport::class);
    }

    public function getCurrentAbilityLabelAttribute(): string
    {
        return self::ABILITY_LEVELS[$this->current_ability] ?? ucfirst($this->current_ability);
    }

    public function getPreferredLevelLabelAttribute(): string
    {
        return self::PREFERRED_LEVELS[$this->preferred_level] ?? ucfirst($this->preferred_level);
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
