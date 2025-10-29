<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filePath = __DIR__ . '/Data/users.json';
        $data = json_decode(file_get_contents($filePath), true);
        foreach ($data as $value) {
            User::create([
                "id" => $value["id"],
                "name" => $value["name"],
                "username" => $value["username"],
                "email" => $value["email"],
                "phone" => $value["phone"],
                "birth" => $value["birth"],
                "email_verified_at" => now(),
                "password" => $value["password"],
                "role" => $value["role"],
            ]);
        }
    }
}
