<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use App\Http\Resources\CarResource;
use App\Http\Resources\UserResource;
use App\Models\Car;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CarController extends Controller
{

    public function index(Request $request){
        $cars = Car::with("user");
        if($request->has("id") && $request->input("id") != null){
            $cars = $cars->where("id", $request->id);
        }
        if($request->has("name") && $request->input("name") != null){
            $cars = $cars->where("name", "like", "%".$request->name."%");
        }
        if($request->has("owner_name") && $request->input("owner_name") != null){
            $cars = $cars->whereHas("user", function($query) use ($request){
                $query->where("name", "like", "%".$request->owner_name."%");
            });
        }
        return CarResource::collection($cars->get());
    }

    public function show($id){
        $car = Car::with("images", "user")->findOrFail($id);
        return new CarResource($car);
    }

    public function getUserCars($id){
        $userWithCars = User::with("cars", "cars.images")->findOrFail($id);
        return new UserResource($userWithCars);
    }

    public function destroy($id){
        $car = Car::findOrFail($id);
        Gate::authorize('delete', $car);
        return $car->delete() ? response()->noContent() : abort(500);
    }

    public function store(StoreCarRequest $request){

        $validated = $request->validated();
        unset($validated['images']);
        $car = Car::create($validated);
        if($request->has('images')){
            foreach ($request->images as $image) {
                $imagefile = $image['file'];
                $data = [
                    "name" => $imagefile->getClientOriginalName(),
                    "type" => $imagefile->getMimeType(),
                    "image" => $imagefile->get(),
                ];
                $car->images()->create($data);
            }
        }


        return new CarResource($car->load("images"));
    }

    public function update(UpdateCarRequest $request, $id){
        $car = Car::findOrFail($id);
        $validated = $request->validated();
        unset($validated['images']);
        $car->update($validated);
        if($request->has('images')){
            if(($car->images()->count() + count($request->images)) <= 6){
                foreach ($request->images as $image) {
                    $imagefile = $image['file'];
                    $data = [
                        "name" => $imagefile->getClientOriginalName(),
                        "type" => $imagefile->getMimeType(),
                        "image" => $imagefile->get(),
                    ];
                    $car->images()->create($data);
                }
            } else {
                return response()->json([
                    'errors' => [
                        'images' => ['You cannot upload more than 6 images.']
                    ]
                ], 422);
            }
            
        }
        return new CarResource($car->load("images", "user"));
    }
}
