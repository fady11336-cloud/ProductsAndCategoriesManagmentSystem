<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class ChangeRolePolicy
{
    public function update(User $user, User $target): bool
    {
        if($user->id === $target->id || $target->role->name === 'admin')
        {

            return false;
        }

        return true;
    }


}
