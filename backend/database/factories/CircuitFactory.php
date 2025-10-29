<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Circuit>
 */
class CircuitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    
    public function definition(): array
    {
        $generatedName = fake()->city() . " " . fake()->randomElement([
            "Circuit", "Parklands", "Raceway", "Track", "Park"
        ]);
        return [
            'name' => $generatedName,
            'length' => fake()->numberBetween(2000, 6000),
            'country' => fake()->country(),
            'opening_date' => intval(fake()->year())
        ];
    }
}
