<?php

namespace App\Policies;

use App\Models\Car;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CarPolicy
{
    
    protected function isOwner(User $user, Car $car){
        return $user->id == $car->user_id;
    }

    public function update(User $user, Car $car){
        return $this->isOwner($user, $car) || $user->role == "admin" ? Response::allow() : Response::deny("Only the owner or admin can edit this car!");
    }

    public function delete(User $user, Car $car){
        return $this->isOwner($user, $car) || $user->role == "admin" ? Response::allow() : Response::deny("Only the owner or admin can delete this car!");
    }
}
