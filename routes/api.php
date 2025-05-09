<?php

use App\Http\Controllers\Api\GarantieController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AgenceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategorieController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\OptionController;
use App\Http\Controllers\Api\VoitureController;
use App\Http\Controllers\Api\ClientController;

// Auth public
Route::post('/login', [AuthController::class, 'login']);

// Clients publics (listing & création sans compte)
Route::post('/clients', [ClientController::class, 'store']);
Route::get('/clients', [ClientController::class, 'index']);

// Données publiques
Route::get('/agences', [AgenceController::class, 'index']);
Route::get('/voitures', [VoitureController::class, 'index']);
Route::get('/voitures/agence/{id}', [VoitureController::class, 'indexByAgence']);
Route::get('/categories', [CategorieController::class, 'index']);
Route::get('/options', [OptionController::class, 'index']);
Route::get('/garanties', [GarantieController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);

    // Retourne l'utilisateur connecté avec son client et les réservations du client
    Route::get('/me', function(Request $request) {
        return $request->user()
            ->load([
                'client.locations.voiture',
                'client.user'
            ]);
    });

    // Retourne uniquement le client métier lié à l'utilisateur connecté
    Route::get('/client', [ClientController::class, 'showAuthenticatedClient']);

    // Reservations
    Route::post('/reservations', [LocationController::class, 'store'])->middleware('role:Agent|Admin');
    Route::get('/reservations', [LocationController::class, 'index']);
    Route::get('/reservations/client/{id}', [LocationController::class, 'indexByClient'])->middleware('role:Agent|Admin');
    Route::get('/reservations/agence/{id}', [LocationController::class, 'indexByAgence'])->middleware('role:Agent|Admin');
    Route::get('/reservations/voiture/{id}', [LocationController::class, 'indexByVoiture'])->middleware('role:Agent|Admin');
    Route::get('/reservations/{id}', [LocationController::class, 'show'])->middleware('role:Agent|Admin');
    Route::put('/reservations/{id}', [LocationController::class, 'update'])->middleware('role:Agent|Admin');
    Route::post('/reservations/{id}/retour', [LocationController::class, 'retourVoiture'])->middleware('role:Client|Agent|Admin');
    Route::delete('/reservations/{id}', [LocationController::class, 'destroy']);
    Route::post('/reservations/{id}/retrait', [LocationController::class, 'withdraw'])->middleware('role:Agent|Admin');
    Route::post('/reservations/{id}/retour', [LocationController::class, 'retourVoiture'])->middleware('role:Client|Agent|Admin');

    // Détail, modification et suppression des clients (auth + rôles)
    Route::get('/clients/{id}', [ClientController::class, 'show']);
    Route::put('/clients/{id}', [ClientController::class, 'update'])->middleware('role:Admin');
    Route::delete('/clients/{id}', [ClientController::class, 'destroy'])->middleware('role:Admin');
    Route::post('/reservations/annule/{id}', [LocationController::class, 'cancel']);

    // Création du user lié au client
    Route::post('/clients/{id}/conducteur', [ClientController::class, 'updateConductorInfo']);
    Route::post('/clients/{id}/facturation', [ClientController::class, 'updateFactureInfo']);
});
