<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request){
        return new CommentResource(Comment::create($request->validated())->load('user', 'user.image')->loadCount(['likes', 'dislikes']));
    }

    public function destroy($id){
        $comment = Comment::findOrFail($id);
        Gate::authorize("delete", $comment);
        return $comment->delete() ? response()->noContent() : abort(500);
    }

    public function update(UpdateCommentRequest $request, $id){
        $comment = Comment::findOrFail($id);
        $comment->update($request->validated());
        return new CommentResource($comment);
    }

    public function reaction(Request $request, $id){
        $comment = Comment::findOrFail($id);
        $type = $request->type;
        $user = $request->user();

        $existing = $comment->reactions()
            ->where('user_id', $user->id)
            ->first();

        if($existing){
            if ($existing->pivot->reaction == $type) {
                $comment->reactions()->detach($user->id);
            } else {
                $comment->reactions()->updateExistingPivot($user->id, ['reaction' => $type]);
            }
        } else {
            $comment->reactions()->attach($user->id, ['reaction' => $type]);
        }

        return new CommentResource($comment->loadCount('likes', 'dislikes')->load('likes', 'dislikes'));
    }
}
