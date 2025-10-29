<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CarTest extends TestCase
{
    use RefreshDatabase;

    public function test_cars_index()
    {
        $n = 5;
        $cars = Car::factory($n)->create();

        $firstCar = $cars->first();

        $response = $this->getJson('/api/cars');
        $response->assertStatus(200)
                 ->assertJsonCount($n, 'data')
                 ->assertJsonStructure([
                     'data' => [
                         '*' => [
                            'id',
                            'name',
                            'user',
                            'weight',
                            'gearbox',
                            'power_hp',
                            'power_kw',
                            'fuel_type',
                            'drivetrain',
                         ]
                     ]
                 ])
                 ->assertJsonPath('data.0.id', $firstCar->id)
                 ->assertJsonPath('data.0.name', $firstCar->name);    
    }

    public function test_cars_index_with_filters()
    {
        $n = 5;
        $cars = Car::factory($n)->create();
        $firstCar = $cars->first();

        $responseWithID = $this->getJson('/api/cars?id=' . $firstCar->id);
        $responseWithID->assertStatus(200)
                       ->assertJsonCount(1, 'data')
                       ->assertJsonPath('data.0.id', $firstCar->id)
                       ->assertJsonPath('data.0.name', $firstCar->name)
                       ->assertJsonStructure([
                        'data' => [
                            '*' => [
                               'id',
                               'name',
                               'user',
                               'weight',
                               'gearbox',
                               'power_hp',
                               'power_kw',
                               'fuel_type',
                               'drivetrain',
                            ]
                        ]]);

        $responseWithName = $this->getJson('/api/cars?name=' . $firstCar->name);
        $responseWithName->assertStatus(200)
                         ->assertJsonPath('data.0.id', $firstCar->id)
                         ->assertJsonPath('data.0.name', $firstCar->name)
                         ->assertJsonStructure([
                            'data' => [
                                '*' => [
                                   'id',
                                   'name',
                                   'user',
                                   'weight',
                                   'gearbox',
                                   'power_hp',
                                   'power_kw',
                                   'fuel_type',
                                   'drivetrain',
                                ]
                            ]]);
        
        $responseWithOwnerName = $this->getJson('/api/cars?owner_name=' . $firstCar->user->name);
        $responseWithOwnerName->assertStatus(200)
                              ->assertJsonPath('data.0.id', $firstCar->id)
                              ->assertJsonPath('data.0.user.name', $firstCar->user->name)
                              ->assertJsonStructure([
                                'data' => [
                                    '*' => [
                                       'id',
                                       'name',
                                       'user',
                                       'weight',
                                       'gearbox',
                                       'power_hp',
                                       'power_kw',
                                       'fuel_type',
                                       'drivetrain',
                                    ]
                                ]]);
    }

    public function test_cars_show()
    {
        $cars = Car::factory(5)->create();
        $car = $cars->last();
        $response = $this->getJson('/api/cars/' . $car->id);
        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonStructure([
                    'data' => [
                        'id',
                        'name',
                        'user',
                        'weight',
                        'gearbox',
                        'power_hp',
                        'power_kw',
                        'fuel_type',
                        'drivetrain',
                        'images'
                 ]])
                 ->assertJsonPath('data.id', $car->id)
                 ->assertJsonPath('data.name', $car->name);
    }

    public function test_get_user_cars(){
        $user = User::factory()->create();
        $cars = Car::factory(5)->create(['user_id' => $user->id]);
        $response = $this->getJson('/api/users/' . $user->id . '/cars');
        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonCount(5, 'data.cars')
                 ->assertJsonStructure([
                    'data' => [
                        'id',
                        'name',
                        'username',
                        'email',
                        'phone',
                        'birth',
                        'role',
                        'description',
                        'cars' => [
                            '*' => [
                                'id',
                                'name',
                                'weight',
                                'gearbox',
                                'power_hp',
                                'power_kw',
                                'fuel_type',
                                'drivetrain',
                                'images'
                            ]
                        ]
                    ]
                 ])
                 ->assertJsonPath('data.id', $user->id)
                 ->assertJsonPath('data.name', $user->name)
                 ->assertJsonPath('data.cars.0.id', $cars->first()->id)
                 ->assertJsonPath('data.cars.0.name', $cars->first()->name);
    }

    public function test_car_destroy_own_car()
    {
        $cars = Car::factory(5)->create();

        $carLast = $cars->last();
        $carOwner = $carLast->user;

        $response = $this->actingAs($carOwner)->deleteJson('/api/cars/' . $carLast->id);
        $response->assertStatus(204);

        $this->assertSoftDeleted(Car::class, ["id" => $carLast->id]);
    }

    public function test_car_destroy_other_user_car()
    {
        $cars = Car::factory(5)->create();
        $carLast = $cars->last();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($otherUser)->deleteJson('/api/cars/' . $carLast->id);
        $response->assertStatus(500);
        $this->assertDatabaseHas(Car::class, ["id" => $carLast->id]);
    }

    public function test_car_destroy_admin(){
        $cars = Car::factory(5)->create();
        $carLast = $cars->last();
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->deleteJson('/api/cars/' . $carLast->id);
        $response->assertStatus(204);

        $this->assertSoftDeleted(Car::class, ["id" => $carLast->id]);
    }
    
    public function test_car_store_authenticated_with_valid_data()
    {
        $user = User::factory()->create();
        $carData = [
            'user_id' => $user->id,
            'name' => 'BMW M5 Competition',
            'weight' => 2000,
            'gearbox' => 'Automatic',
            'power_hp' => 600,
            'power_kw' => 441,
            'fuel_type' => 'Petrol',
            'drivetrain' => 'AWD',
            'images' => [
                [
                    'file' => UploadedFile::fake()->image('car.jpg')
                ]
            ]
        ];

        $response = $this->actingAs($user)->postJson('/api/cars', $carData);
        $response->assertStatus(201)
                 ->assertJsonCount(1)
                 ->assertJsonStructure([
                    'data' => [
                        'id',
                        'name',
                        'weight',
                        'gearbox',
                        'power_hp',
                        'power_kw',
                        'fuel_type',
                        'drivetrain',
                        'images'
                    ]
                 ])
                 ->assertJsonPath('data.name', $carData['name'])
                 ->assertJsonPath('data.weight', $carData['weight']);
        
        $this->assertDatabaseHas(Car::class, [
            'name' => $carData['name'],
            'weight' => $carData['weight'],
            'user_id' => $user->id,
        ]);
    }

    public function test_car_store_authenticated_with_invalid_data()
    {
        $user = User::factory()->create();
        $carData = [
            'user_id' => $user->id,
            'name' => '',
            'weight' => 2000,
            'gearbox' => 'Automatic',
            'power_hp' => 600000,
            'power_kw' => 441,
            'fuel_type' => 'Petrol',
            'drivetrain' => 'AWD',
            'images' => [
                [
                    'file' => UploadedFile::fake()->image('car.jpg')
                ],
                [
                    'file' => UploadedFile::fake()->image('car2.jpg')
                ],
                [
                    'file' => UploadedFile::fake()->image('car3.jpg')
                ],
                [
                    'file' => UploadedFile::fake()->image('car4.jpg')
                ],
                [
                    'file' => UploadedFile::fake()->image('car5.jpg')
                ],
                [
                    'file' => UploadedFile::fake()->image('car6.jpg')
                ],
                [
                    'file' => UploadedFile::fake()->image('car7.jpg')
                ]
            ]
        ];

        $response = $this->actingAs($user)->postJson('/api/cars', $carData);
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['name', "power_hp", "images"]);
    }

    public function test_car_store_unauthenticated(){
        $user = User::factory()->create();
        $carData = [
            'user_id' => $user->id,
            'name' => 'BMW M5 Competition',
            'weight' => 2000,
            'gearbox' => 'Automatic',
            'power_hp' => 600,
            'power_kw' => 441,
            'fuel_type' => 'Petrol',
            'drivetrain' => 'AWD',
            'images' => [
                [
                    'file' => UploadedFile::fake()->image('car.jpg')
                ]
            ]
        ];

        $response = $this->postJson('/api/cars', $carData);
        $response->assertStatus(401);
    }

    public function test_car_update_own_car_with_valid_data()
    {
        $cars = Car::factory(5)->create();
        $carLast = $cars->last();
        $carLast->name = "Unknown";

        $response = $this->actingAs($carLast->user)->putJson('/api/cars/' . $carLast->id, $carLast->toArray());

        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonStructure([
                    'data' => [
                        'id',
                        'name',
                        'weight',
                        'gearbox',
                        'power_hp',
                        'power_kw',
                        'fuel_type',
                        'drivetrain',
                        'images',
                        'user'
                    ]
                 ])
                 ->assertJsonPath('data.name', "Unknown");
                
        $this->assertDatabaseHas(Car::class, ["name" => "Unknown"]);
    }

    public function test_car_update_own_car_with_invalid_data()
    {
        $cars = Car::factory(5)->create();
        $carLast = $cars->last();
        $carLast->name = "Unknown";
        $carLast->power_hp = 600000;
        $carLast->images = [
            [
                'file' => UploadedFile::fake()->image('car.jpg')
            ],
            [
                'file' => UploadedFile::fake()->image('car2.jpg')
            ],
            [
                'file' => UploadedFile::fake()->image('car3.jpg')
            ],
            [
                'file' => UploadedFile::fake()->image('car4.jpg')
            ],
            [
                'file' => UploadedFile::fake()->image('car5.jpg')
            ],
            [
                'file' => UploadedFile::fake()->image('car6.jpg')
            ],
            [
                'file' => UploadedFile::fake()->image('car7.jpg')
            ]
        ];

        $response = $this->actingAs($carLast->user)->putJson('/api/cars/' . $carLast->id, $carLast->toArray());
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['power_hp', "images"]);
    }

    public function test_car_update_other_user_car()
    {
        $cars = Car::factory(5)->create();
        $carLast = $cars->last();
        $carLast->name = "Unknown";
        $otherUser = User::factory()->create();

        $response = $this->actingAs($otherUser)->putJson('/api/cars/' . $carLast->id, $carLast->toArray());
        $response->assertStatus(500);
    }

    public function test_car_update_admin()
    {
        $cars = Car::factory(5)->create();
        $carLast = $cars->last();
        $carLast->name = "Unknown";
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->putJson('/api/cars/' . $carLast->id, $carLast->toArray());
        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonStructure([
                    'data' => [
                        'id',
                        'name',
                        'weight',
                        'gearbox',
                        'power_hp',
                        'power_kw',
                        'fuel_type',
                        'drivetrain',
                        'images',
                        'user'
                    ]
                 ])
                 ->assertJsonPath('data.name', "Unknown");
                
        $this->assertDatabaseHas(Car::class, ["name" => "Unknown"]);
    }
}