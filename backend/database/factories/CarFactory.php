<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $makes = ['Toyota', 'Ford', 'BMW', 'Mercedes', 'Audi', 'Volkswagen', 'Honda'];
        $models = ['Corolla', 'Focus', '3 Series', 'C-Class', 'A4', 'Golf', 'Civic'];
        $powerHp = fake()->numberBetween(90, 500);

        return [
            'user_id' => User::factory(),
            'name' => fake()->randomElement($makes).' '.fake()->randomElement($models),
            'weight' => fake()->numberBetween(800, 2500),
            'gearbox' => fake()->randomElement(['Manual', 'Automatic']),
            'power_hp' => $powerHp,
            'power_kw' => (int) round($powerHp * 0.7457),
            'fuel_type' => fake()->randomElement(['Petrol', 'Diesel', 'Electric', 'Hybrid']),
            'drivetrain' => fake()->randomElement(['FWD', 'RWD', 'AWD', '4WD']),
        ];
    }
}
