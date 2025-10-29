<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    protected function isCommenter(User $user, Comment $comment){
        return $user->id == $comment->user_id;
    }

    public function update(User $user, Comment $comment){
        return $this->isCommenter($user, $comment) ? Response::allow() : Response::deny("Only the commenter can edit this comment!");
    }

    public function delete(User $user, Comment $comment){
        return $this->isCommenter($user, $comment) || $user->role == "admin" ? Response::allow() : Response::deny("Only the commenter or admin can delete this comment!");
    }
}
