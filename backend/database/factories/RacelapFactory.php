<?php

namespace Database\Factories;

use App\Models\Circuit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RaceLap>
 */
class RacelapFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'circuit_id' => Circuit::factory(),
            'car_id' => null,
            'time' => fake()->time(),
            'date' => fake()->dateTime(),
            'status' => 'approved'
        ];
    }
}
