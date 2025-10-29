<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\StoreAddUserRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('cars');

        
        $sortBy = $request->query('sort_by', 'name'); 
        $sortOrder = $request->query('sort_order', 'asc'); 

        if (in_array($sortBy, ['name', 'email', 'role', 'birth']) && in_array($sortOrder, ['asc', 'desc'])) {
            $users->orderBy($sortBy, $sortOrder);
        }

        return UserResource::collection($users->get());
    }

    public function show(int $id)
    {
        $user = User::with('image')->findOrFail($id);
        return new UserResource($user);
    }

    public function destroy($id)
    {
        return User::findOrFail($id)->delete() ? response()->noContent() : abort(500);
    }

    public function AddUser(StoreAddUserRequest $registerRequest){
        User::create([
            'name' => "{$registerRequest->firstname} {$registerRequest->lastname}",
            'username' => $registerRequest->username,
            'birth' => $registerRequest->birth,
            'phone' => $registerRequest->phone,
            'email' => $registerRequest->email,
            'role' => $registerRequest->role,
            'password' => Hash::make($registerRequest->password),
        ]);

        return response()->json([
            'message' => 'Successful registration'
        ], 201);
    }

    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::findOrFail($id);
        $validated = $request->validated();

        if ($request->has('image.0.file') && $request->file('image.0.file')) {
            $imageFile = $request->file('image.0.file');

            $imageData = [
                'name' => $request->input('image.0.name'),
                'type' => $imageFile->getMimeType(),
                'image' => file_get_contents($imageFile),
            ];

            if ($user->image) {
                $user->image->update($imageData);
            } else {
                $user->image()->create($imageData);
            }
        }

        unset($validated['image']);
        $user->update($validated);

        return new UserResource($user->load('image'));
    }


    public function changePassword(ChangePasswordRequest $request, int $id)
    {
        $user = User::findOrFail($id);

        if(!$user || !Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'errors' => [
                    'current_password' => ['Current password is incorrect.']
                ],
            ], 401);
        }

        if(!$user || Hash::check($request->password, $user->password)) {
            return response()->json([
                'errors' => [
                    'password' => ['The new password is the same as the current password.'],
                    'password_confirm' => ['The new password is the same as the current password.']
                ],
            ], 401);
        }


        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'message' => 'Password updated successfully.',
        ]);
    }
}
