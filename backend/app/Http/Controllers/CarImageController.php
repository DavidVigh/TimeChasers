<?php

namespace App\Http\Controllers;

use App\Models\CarImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CarImageController extends Controller
{
    public function destroy(int $id){
        $carImage = CarImage::findOrFail($id);
        Gate::authorize('delete', $carImage);
        return $carImage->delete() ? response()->noContent() : abort(500); 
    }
}
