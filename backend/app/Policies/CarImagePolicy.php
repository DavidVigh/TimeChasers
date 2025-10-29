<?php

namespace App\Policies;

use App\Models\CarImage;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CarImagePolicy
{
    protected function isOwner(User $user, CarImage $image){
        return $user->id == $image->car->user_id;
    }

    public function delete(User $user, CarImage $image){
        return $this->isOwner($user, $image) || $user->role == "admin" ? Response::allow() : Response::deny("Only the car owner or admin can delete this car image!");
    }
}
