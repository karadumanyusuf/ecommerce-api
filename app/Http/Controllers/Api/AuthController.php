<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\UpdateProfileRequest;
class AuthController extends Controller
{
    use ApiResponse;

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
        ]);

        $token = auth('api')->login($user);

        return $this->success([
            'user'=>$user,
            'token'=>$token,
            'token_type'=>'Bearer'
        ],'User registered successfully',201);
    }

    public function login(LoginRequest $request)
    {
        if(!$token=auth('api')->attempt($request->validated()))
        {
            return $this->error('Invalid credentials',[],401);
        }

        return $this->success([
            'user'=>auth('api')->user(),
            'token'=>$token,
            'token_type'=>'Bearer'
        ],'Login successful');
    }

    public function profile()
    {
        return $this->success(auth('api')->user(),'Profile');
    }

    public function updateProfile(UpdateProfileRequest $request)
{
    $user = auth('api')->user();

    $user->update($request->validated());

    return $this->success(
        $user,
        'Profile updated successfully.'
    );
}

    public function logout()
    {
        auth('api')->logout();

        return $this->success(null,'Logout successful');
    }
}
