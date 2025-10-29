<?php

namespace App\Http\Controllers;

use App\Models\ProfilePicture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProfilePictureController extends Controller
{
    public function destroy(int $id){
        $pfp = ProfilePicture::findOrFail($id);
        Gate::authorize('delete', $pfp);
        return $pfp->delete() ? response()->noContent() : abort(500); 
    }
}
