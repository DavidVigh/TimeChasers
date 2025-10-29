<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_cannot_add_user_with_missing_fields(): void
    {
        $userData = [
            "firstname" => "Nagy",
            "lastname" => "Ferenc",
        ];
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->postJson('/api/register', $userData);

        $response->assertStatus(422) // Unprocessable Entity
                 ->assertJsonValidationErrors(['username', 'email', 'password']);
    }
}
