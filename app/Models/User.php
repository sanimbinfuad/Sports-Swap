<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'phone',
        'city',
        'bio',
        'email_notifications',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'email_notifications' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    public function deactivate(): void
    {
        $this->update(['status' => 'deactivated']);
    }

    public function reactivate(): void
    {
        $this->update(['status' => 'active']);
    }

    // ---- R15: blocking and reporting ----

    public function blockedUsers()
    {
        return $this->belongsToMany(
            User::class,
            'user_blocks',
            'blocker_id',
            'blocked_id'
        )->withTimestamps();
    }

    public function reportsFiled()
    {
        return $this->hasMany(UserReport::class, 'reporter_id');
    }

    public function reportsReceived()
    {
        return $this->hasMany(UserReport::class, 'reported_user_id');
    }

    // ---- R18: administrative moderation ----

    public function moderationHistory()
    {
        return $this->hasMany(ModerationAction::class, 'user_id');
    }

    public function suspend(): void
    {
        $this->update(['status' => 'suspended']);
    }

    public function canBeSuspendedBy(User $admin): bool
    {
        return $admin->isAdmin()
            && (int) $this->id !== (int) $admin->id
            && ! $this->isAdmin()
            && ! $this->isSuspended();
    }

    // ---- Existing R15 methods ----

    public function hasBlocked(User $other): bool
    {
        return $this->blockedUsers()
            ->where('users.id', $other->id)
            ->exists();
    }

    public function hasBlockWith(User $other): bool
    {
        return $this->hasBlocked($other)
            || $other->hasBlocked($this);
    }

    public function canBeTargetedBy(User $actor): bool
    {
        return (int) $this->id !== (int) $actor->id
            && ! $this->isAdmin()
            && $this->isActive();
    }

    public function scopeActiveMembers($query)
    {
        return $query
            ->where('status', 'active')
            ->where('role', '!=', 'admin');
    }

    public function scopeNotBlockedWith($query, User $viewer)
    {
        return $query
            ->whereNotIn(
                'users.id',
                UserBlock::where('blocker_id', $viewer->id)
                    ->select('blocked_id')
            )
            ->whereNotIn(
                'users.id',
                UserBlock::where('blocked_id', $viewer->id)
                    ->select('blocker_id')
            );
    }

    public function skills()
    {
        return $this->hasMany(UserSkill::class);
    }

    public function learningGoals()
    {
        return $this->hasMany(LearningGoal::class);
    }
}
