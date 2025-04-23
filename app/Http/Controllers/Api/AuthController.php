<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends BaseController
{
    public function login(Request $request): JsonResponse
    {
        // Authentifier l'utilisateur
        if (!Auth::attempt($request->only('email', 'password'))) {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }


        // Récupérer l'utilisateur authentifié
        $user = Auth::user();


        // Générer le token d'authentification
        $success['token'] = $user->createToken('auth_token')->plainTextToken; // L'erreur se produit ici
        $success['token_type'] = 'Bearer';

        // Retourner la réponse avec le token
        return $this->sendResponse($success, 'User login successfully.');
    }
}
