<?php

namespace Database\Seeders;

use App\Models\Circuit;
use App\Models\Racelap;
use App\Models\RacelapWeather;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            "id" => 99,
            "name" => "Admin User",
            "username" => "admin",
            "email" => "admin@example.com",
            "phone" => "123456789",
            "birth" => "1990-01-01",
            "email_verified_at" => now(),
            "password" => "admin123",
            "role" => "admin",
            "remember_token" => 'admin100',
        ]);


        // Circuit::create(
        //     [
        //         "id" => 1,
        //         "name" => "Balaton Park Circuit",
        //         "length" => 4115,
        //         "country" => "Hungary",
        //         "opening_date" => 2023
        //     ]
        // );

        // Circuit::create(
        //     [
        //         "id" => 2,
        //         "name" => "Hungaroring",
        //         "length" => 4381,
        //         "country" => "Hungary",
        //         "opening_date" => 1986
        //     ]
        // );

        // Circuit::create(
        //     [
        //         "id" => 3,
        //         "name" => "Euro-Ring",
        //         "length" => 2750,
        //         "country" => "Hungary",
        //         "opening_date" => 2004
        //     ]
        // );

        // Circuit::create(
        //     [
        //         "id" => 4,
        //         "name" => "Pannónia-Ring",
        //         "length" => 4740,
        //         "country" => "Hungary",
        //         "opening_date" => 1996
        //     ]
        // );

        // Circuit::factory(count: 50)->create();

        // Racelap::factory(count: 100)->create();

        // RacelapWeather::create(
        //     [
        //         "id" => 1,
        //         "racelap_id" => 1,
        //         "daytime" => "Afternoon",
        //         "wind_speed" => 9.5,
        //         "humidity" => 50,
        //         "precipitation" => 'snow' 
        //     ]
        // );

            $this->call([
                UsersSeeder::class,
                CircuitsSeeder::class,
                CarsSeeder::class,
                RacelapsSeeder::class,
            ]);
        
    }
}
