<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\UserResource;
use App\Mail\RegistrationSuccess;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;


class AuthController extends Controller
{
    public function register(StoreUserRequest $registerRequest){
        $user = User::create([
            'name' => "{$registerRequest->firstname} {$registerRequest->lastname}",
            'username' => $registerRequest->username,
            'birth' => $registerRequest->birth,
            'phone' => $registerRequest->phone,
            'email' => $registerRequest->email,
            'password' => Hash::make($registerRequest->password),
        ]);

        Mail::to($user->email)->send(new RegistrationSuccess($user));

        return response()->json([
            'message' => 'Successful registration'
        ], 201);
    }

    public function login(LoginRequest $loginRequest){
        $user = User::where('username', $loginRequest->username)->first();

        if(!$user || !Hash::check($loginRequest->password, $user->password)){
            return response()->json([
                'errors' => [
                    'password' => ['Password incorrect.']
                ],
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'data' => new UserResource($user),
            'message' => 'Successful login',
            'token' => $token
        ], 200);
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        
        return response()->json(
        [
            'message' => 'Logged out successfully'
        ], 200);
    }

    public function show(Request $request) {
        return $request->user();
    }
}
