<?php

namespace Database\Seeders;

use App\Models\Racelap;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RacelapsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filePath = __DIR__ . '/Data/racelaps.json';
        $data = json_decode(file_get_contents($filePath), true);
        foreach ($data as $value) {
            Racelap::create([
                "id" => $value["id"],
                "user_id" => $value["user_id"],
                "circuit_id" => $value["circuit_id"],
                "car_id" => $value["car_id"],
                "time" => $value["time"],
                "date" => $value["date"],
                "video" => $value["video"],
                "status" => $value["status"],
            ]);
        }
    }
}
