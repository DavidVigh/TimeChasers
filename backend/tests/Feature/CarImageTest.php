<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\CarImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CarImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_car_image_destroy_unauthorized()
    {
        $car = Car::factory()->create();
        $image = CarImage::create([
            'car_id' => $car->id,
            'name' => 'test.jpg',
            'type' => 'image/jpeg',
            'image' => UploadedFile::fake()->image('test.jpg')
        ]);
        
        $response = $this->deleteJson('/api/carimages/' . $car->id);

        $response->assertStatus(401);
        $this->assertDatabaseHas(CarImage::class, ['id' => $image->id]);
    }

    public function test_car_image_destroy_own_car_owner()
    {
        $car = Car::factory()->create();
        $carImage = CarImage::create([
            'car_id' => $car->id,
            'name' => 'test.jpg',
            'type' => 'image/jpeg',
            'image' => UploadedFile::fake()->image('test.jpg')
        ]);
        
        $response = $this->actingAs($car->user)->deleteJson('/api/carimages/' . $carImage->id);

        $response->assertStatus(204);
        $this->assertDatabaseMissing(CarImage::class, ['id' => $carImage->id]);
    }

    public function test_car_image_destroy_admin()
    {
        $car = Car::factory()->create();
        $carImage = CarImage::create([
            'car_id' => $car->id,
            'name' => 'test.jpg',
            'type' => 'image/jpeg',
            'image' => UploadedFile::fake()->image('test.jpg')
        ]);

        $admin = User::factory()->create(['role' => 'admin']);
        
        $response = $this->actingAs($admin)->deleteJson('/api/carimages/' . $carImage->id);

        $response->assertStatus(204);
        $this->assertDatabaseMissing(CarImage::class, ['id' => $carImage->id]);
    }

    public function test_car_image_destroy_other_user()
    {
        $car = Car::factory()->create();
        $carImage = CarImage::create([
            'car_id' => $car->id,
            'name' => 'test.jpg',
            'type' => 'image/jpeg',
            'image' => UploadedFile::fake()->image('test.jpg')
        ]);
        
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->deleteJson('/api/carimages/' . $carImage->id);

        $response->assertStatus(500);
        $this->assertDatabaseHas(CarImage::class, ['id' => $carImage->id]);
    }
}
