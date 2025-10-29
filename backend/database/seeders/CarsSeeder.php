<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filePath = __DIR__ . '/Data/cars.json';
        $data = json_decode(file_get_contents($filePath), true);
        foreach ($data as $value) {
            Car::create([
                "id" => $value["id"],
                "user_id" => $value["user_id"],
                "name" => $value["name"],
                "weight" => $value["weight"],
                "gearbox" => $value["gearbox"],
                "power_hp" => $value["power_hp"],
                "power_kw" => $value["power_kw"],
                "fuel_type" => $value["fuel_type"],
                "drivetrain" => $value["drivetrain"],
            ]);
        }
    }
}
