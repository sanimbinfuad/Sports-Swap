<?php

namespace App\Policies;

use App\Models\LearningGoal;
use App\Models\User;

class LearningGoalPolicy
{
    public function update(User $user, LearningGoal $learningGoal): bool
    {
        return $learningGoal->user_id === $user->id;
    }

    public function delete(User $user, LearningGoal $learningGoal): bool
    {
        return $learningGoal->user_id === $user->id;
    }
}
