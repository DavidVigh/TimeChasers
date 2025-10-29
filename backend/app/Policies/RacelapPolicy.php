<?php

namespace App\Policies;

use App\Models\Racelap;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RacelapPolicy
{
    public function deletePending(User $user, Racelap $racelap)
    {
        return $racelap->user_id == $user->id && $racelap->status == 'pending' ? Response::allow() : Response::deny("You can only delete your own pending laps!");
    }
}
