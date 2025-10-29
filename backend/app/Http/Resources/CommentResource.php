<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = $request->user();
        return [
            "id" => $this->id,
            "racelap" => new RacelapResource($this->whenLoaded("racelap")),
            "user" => new UserResource($this->whenLoaded("user")),
            "text" => $this->text,
            "created_at" => $this->created_at->format('Y-m-d'),
            "likes" => $this->when(
                isset($this->likes_count), 
                $this->likes_count ?? 0
            ),
            "dislikes" => $this->when(
                isset($this->dislikes_count), 
                $this->dislikes_count ?? 0
            ),
            "isLiked" => $this->when(
                $this->relationLoaded('likes'),
                $user ? $this->likes->contains($user->id) : false
            ),
            "isDisliked" => $this->when(
                $this->relationLoaded('dislikes'),
                $user ? $this->dislikes->contains($user->id) : false
            ),
        ];
    }
}
