<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UserSkill;

class UserSkillPolicy
{
    public function update(User $user, UserSkill $userSkill): bool
    {
        return $userSkill->user_id === $user->id;
    }

    public function delete(User $user, UserSkill $userSkill): bool
    {
        return $userSkill->user_id === $user->id;
    }
}
