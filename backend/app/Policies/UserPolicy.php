<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    public function updatePassword(User $authUser, User $targetUser)
    {
        return $authUser->id == $targetUser->id ? Response::allow() : Response::deny("Only the user can change their own password");
    }

    public function update(User $authUser, User $targetUser)
    {
        return $authUser->id == $targetUser->id || $authUser->role == "admin" ? Response::allow() : Response::deny("Only the user or admin can edit this user!");
    }
}
