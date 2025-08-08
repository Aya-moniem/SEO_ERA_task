<?php

namespace App\Http\Controllers\Api;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;


class AuthController extends Controller
{
    public function register(StoreUserRequest $request)
    {
        $user = User::create([
            'username'     => $request->username,
            'email'    => $request->email,
            'mobile'    => $request->mobile,
            'password' => Hash::make($request->password),
        ]);

        $token = JWTAuth::fromUser($user);
         
        return response()->json([
            'status'=> 'success',
            'message' => 'User created successfully!',
            'user' => $user,
            'token' => $token,
        ],201);
    }
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $token = JWTAuth::attempt($credentials);
        if (!$token) {

            return response()->json([
            'status'=> 'error',
            'message' => 'Unauthorized',
            ],401
            );
        }
        $user = Auth::user();
        return response()->json([
            'status'=> 'success',
            'message' => 'successfully logged in',
            'user' => $user,
            'authorization'=>[
                'token' => $token,
                'token_type' => 'bearer',
            ]
                ]);
    }
    public function logout(){
        Auth::logout();
        return response()->json([
            'status'=> 'success',
            'message' => 'successfully logged out',
        ]);
    }

}
