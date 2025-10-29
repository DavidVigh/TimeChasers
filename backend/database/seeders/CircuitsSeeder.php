<?php

namespace Database\Seeders;

use App\Models\Circuit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CircuitsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filePath = __DIR__ . '/Data/circuits.json';
        $data = json_decode(file_get_contents($filePath), true);
        foreach ($data as $value) {
            Circuit::create([
                "id" => $value["id"],
                "name" => $value["name"],
                "length" => $value["length"],
                "country" => $value["country"],
                "opening_date" => $value["opening_date"]
            ]);
        }
    }
}
