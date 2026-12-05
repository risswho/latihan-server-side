<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
            'full_name' => $data['full_name'],
            'username' => $data['username'],
            'password' => Hash::make('name'),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'register berhasil',
            'status' => true,
            'user' => [$user,
                        $token],
        ], 201);
    }

    public function login(LoginRequest $request) 
    {
        $data = $request->validated();

        $user = User::where('username', $data['username'])->first();
        
        if($user == null) {
            return response()->json([
                'message' => 'username tidak ditemukan',
            ]);
        }
        if (Hash::check($data['password'], $user['password'])) {
            return response()->json([
                'message' => 'password salah',
                'status' => false,
            ], 400);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'login berhasil',
            'status' => true,
            'user' => [$user,$token],
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'logout berhasil',
            'status' => true,
        ],  200);
    }
}
