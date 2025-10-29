<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;
    public function test_user_registration_with_valid_data(){
        $user = [
            "firstname" => "Nagy",
            "lastname" => "Ferenc",
            "username" => "feri11",
            "email" => "NagyFerenc@gmail.com",
            "phone" => "+44 7911 123456",
            "birth" => "1990-01-01",
            "password" => "Ferenc1188",
            "password_confirmation" => "Ferenc1188"
        ];
        $response = $this->postJson("/api/register", $user);
        $response->assertStatus(201)
                 ->assertJson([
                    'message' => 'Successful registration'
                 ]);

        $this->assertDatabaseHas(User::class,["username" => $user["username"]]);
        $this->assertDatabaseHas(User::class,["email" => $user["email"]]);
    }
    public function test_user_registration_with_invalid_data()
    {
        $user = [
            "firstname"             => "",
            "lastname"              => "",
            "username"              => "ab",
            "email"                 => "invalid-email",
            "phone"                 => "123",
            "birth"                 => "2050-01-01",
            "password"              => "short",
            "password_confirmation" => "mismatch"
        ];

        $response = $this->postJson("/api/register", $user);

        $response->assertStatus(422)
                ->assertJsonValidationErrors([
                    'firstname',
                    'lastname',
                    'username',
                    'email',
                    'phone',
                    'birth',
                    'password'
                ]);
        $this->assertDatabaseMissing(User::class, ["username" => $user["username"]]);
    }

    public function test_registration_with_duplicate_email()
    {
        User::create([
            "name" => "Nagy Ferenc",
            "username" => "feri11",
            "email" => "NagyFerenc@gmail.com",
            "phone" => "+44 7911 123456",
            "birth" => "1990-01-01",
            "password" => "Ferenc1188",
        ]);
        $user = [
            "firstname" => "Nagy",
            "lastname" => "Ferenc",
            "username" => "feri11",
            "email" => "NagyFerenc@gmail.com",
            "phone" => "+44 7911 123456",
            "birth" => "1990-01-01",
            "password" => "Ferenc1188",
            "password_confirmation" => "Ferenc1188"
        ];

        $response = $this->postJson("/api/register", $user);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['email']);
    }

    public function test_registration_with_duplicate_username()
    {
        User::create([
            "name" => "Nagy Ferenc",
            "username" => "feri11",
            "email" => "NagyFerenc@gmail.com",
            "phone" => "+44 7911 123456",
            "birth" => "1990-01-01",
            "password" => "Ferenc1188",
        ]);
        $user = [
            "firstname" => "Nagy",
            "lastname" => "Ferenc",
            "username" => "feri11",
            "email" => "NagyFerenc@gmail.com",
            "phone" => "+44 7911 123456",
            "birth" => "1990-01-01",
            "password" => "Ferenc1188",
            "password_confirmation" => "Ferenc1188"
        ];

        $response = $this->postJson("/api/register", $user);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['username']);
    }

    public function test_successful_login_with_correct_credentials()
    {
        $user = User::create([
            "name" => "Nagy Ferenc",
            "username" => "feri11",
            "email" => "NagyFerenc@gmail.com",
            "phone" => "+44 7911 123456",
            "birth" => "1990-01-01",
            "password" => "Ferenc1188",
        ]);

        $response = $this->postJson('/api/login', ["username" => $user->username, "password" => "Ferenc1188"]);

        $response->assertStatus(200)
                 ->assertJson([
                    'message' => 'Successful login'
                 ])
                 ->assertJsonStructure([
                    'data',
                    'message',
                    'token'
                 ]);
    }

    public function test_successful_login_with_incorrect_password()
    {
        $user = User::create([
            "name" => "Nagy Ferenc",
            "username" => "feri11",
            "email" => "NagyFerenc@gmail.com",
            "phone" => "+44 7911 123456",
            "birth" => "1990-01-01",
            "password" => "Ferenc1188",
        ]);

        $response = $this->postJson('/api/login', ["username" => $user->username, "password" => "ferike"]);

        $response->assertStatus(401)
                 ->assertJson([
                    'errors' => [
                        'password' => ['Password incorrect.']
                    ]
                 ])
                 ->assertJsonStructure([
                    'errors' => [
                        "password"
                    ],
                 ]);
    }

    public function test_successful_login_with_incorrect_username()
    {
        $user = User::create([
            "name" => "Nagy Ferenc",
            "username" => "feri11",
            "email" => "NagyFerenc@gmail.com",
            "phone" => "+44 7911 123456",
            "birth" => "1990-01-01",
            "password" => "Ferenc1188",
        ]);

        $response = $this->postJson('/api/login', ["username" => "ferr", "password" => "Ferenc1188"]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors([
                    'username',
                ])
                ->assertJson([
                    'errors' => [
                        'username' => [
                            0 => 'The selected username is invalid.']
                    ]
                 ]);
    }
}
