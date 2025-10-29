<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Racelap;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;


    public function test_store_comment_unauthenticated()
    {
        $racelap = Racelap::factory()->create();
        $user = User::factory()->create();

        $comment = [
            'text' => 'This is a test comment',
            'racelap_id' => $racelap->id,
            'user_id' => $user->id,
        ];
        $response = $this->postJson('/api/comments', $comment);
        
        $response->assertStatus(401);
    }

    public function test_store_comment_authenticated_with_valid_data()
    {
        $racelap = Racelap::factory()->create();
        $user = User::factory()->create();

        $comment = [
            'text' => 'This is a test comment',
            'racelap_id' => $racelap->id,
            'user_id' => $user->id,
        ];
        $response = $this->actingAs($user)->postJson('/api/comments', $comment);
        
        $response->assertStatus(201)
                 ->assertJsonCount(1)
                 ->assertJsonStructure([
                    'data' => [
                        'id',
                        'text',
                        'user',
                        'likes',
                        'dislikes'
                    ]
                ]);

        $this->assertDatabaseHas(Comment::class, [
            'text' => 'This is a test comment',
            'racelap_id' => $racelap->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_store_comment_authenticated_with_invalid_data()
    {
        $user = User::factory()->create();

        $comment = [
            'text' => '',
            'racelap_id' => '',
            'user_id' => $user->id,
        ];
        $response = $this->actingAs($user)->postJson('/api/comments', $comment);
        
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['text', 'racelap_id']);
    }

    public function test_destroy_comment_unauthenticated()
    {
        $comment = Comment::factory()->create();
        $response = $this->deleteJson('/api/comments/'.$comment->id);
        
        $response->assertStatus(401);
    }

    public function test_destroy_comment_authenticated_own_comment()
    {
        $user = User::factory()->create();
        $comment = Comment::factory()->create(['user_id' => $user->id]);
        
        $response = $this->actingAs($user)->deleteJson('/api/comments/'.$comment->id);
        
        $response->assertStatus(204);
        $this->assertSoftDeleted(Comment::class, ['id' => $comment->id]);
    }

    public function test_destroy_comment_authenticated_other_user()
    {
        $user = User::factory()->create();
        $comment = Comment::factory()->create(['user_id' => $user->id]);
        $otherUser = User::factory()->create();
        
        $response = $this->actingAs($otherUser)->deleteJson('/api/comments/'.$comment->id);
        
        $response->assertStatus(500);
        $this->assertDatabaseHas(Comment::class, ['id' => $comment->id]);
    }

    public function test_destroy_comment_authenticated_admin()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $comment = Comment::factory()->create();
        
        $response = $this->actingAs($admin)->deleteJson('/api/comments/'.$comment->id);
        
        $response->assertStatus(204);
        $this->assertSoftDeleted(Comment::class, ['id' => $comment->id]);
    }

    public function test_update_comment_unauthenticated()
    {
        $comment = Comment::factory()->create();
        $response = $this->putJson('/api/comments/'.$comment->id, ['text' => 'Updated comment']);
        
        $response->assertStatus(401);
    }

    public function test_update_comment_authenticated_with_valid_data(){
        $user = User::factory()->create();
        $comment = Comment::factory()->create(['user_id' => $user->id]);
        
        $response = $this->actingAs($user)->putJson('/api/comments/'.$comment->id, ['text' => 'Updated comment']);
        
        $response->assertStatus(200)
                 ->assertJsonStructure([
                    'data' => [
                        'text',
                    ]
                ])
                ->assertJsonPath('data.text', 'Updated comment');

        $this->assertDatabaseHas(Comment::class, [
            'id' => $comment->id,
            'text' => 'Updated comment',
        ]);
    }

    public function test_update_comment_authenticated_with_invalid_data(){
        $user = User::factory()->create();
        $comment = Comment::factory()->create(['user_id' => $user->id]);
        
        $response = $this->actingAs($user)->putJson('/api/comments/'.$comment->id, ['text' => '']);
        
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['text']);
    }
}
