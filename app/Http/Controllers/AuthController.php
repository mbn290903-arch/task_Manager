<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Helpers\ApiResponse;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string",
            "email" => "required|email|unique:users,email",
            "password" => "required|min:8"
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        $token = $user->createToken('auth_token')->plainTextToken;

        return ApiResponse::success(
            'Utilisateur créé avec succès',
            [
                'user' => $user,
                'token' => $token
            ],
            201
        );
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            "email" => "required|email",
            "password" => "required",
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated["password"], $user->password)) {
            return ApiResponse::error(
                'Email ou mot de passe incorrect',
                401
            );
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return ApiResponse::success(
            'Connexion réussie',
            [
                'user' => $user,
                'token' => $token
            ]
        );
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return ApiResponse::success(
            'Déconnexion réussie'
        );
    }
}
