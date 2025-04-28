<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AgenceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategorieController;
use App\Http\Controllers\Api\GarantieController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\OptionController;
use App\Http\Controllers\Api\VoitureController;
use App\Http\Controllers\Api\ClientController;

// Auth public
Route::post('/login', [AuthController::class, 'login']);

// Clients public
Route::post('/clients', [ClientController::class, 'store']);
Route::get('/clients', [ClientController::class, 'index']);
Route::get('/clients/{id}', [ClientController::class, 'show']);
Route::post('/clients/{id}/conducteur', [ClientController::class, 'updateConductorInfo']);
Route::post('/clients/{id}/facturation', [ClientController::class, 'updateFactureInfo']);
Route::post('/clients/{id}/auth', [ClientController::class, 'createAuthUser']);

// Données publiques
Route::get('/agences', [AgenceController::class, 'index']);
Route::get('/voitures', [VoitureController::class, 'index']);
Route::get('/voitures/agence/{id}', [VoitureController::class, 'indexByAgence']);
Route::get('/categories', [CategorieController::class, 'index']);
Route::get('/options', [OptionController::class, 'index']);
Route::get('/garanties', [GarantieController::class, 'index']);

// Authenticated routes
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', function (Request $request) {
        return $request->user();
    });

    // Reservations
    Route::post('/reservations', [LocationController::class, 'store'])->middleware('role:Agent|Admin');
    Route::get('/reservations', [LocationController::class, 'index']);
    Route::get('/reservations/client/{id}', [LocationController::class, 'indexByClient'])->middleware('role:Agent|Admin');
    Route::get('/reservations/agence/{id}', [LocationController::class, 'indexByAgence'])->middleware('role:Agent|Admin');
    Route::get('/reservations/voiture/{id}', [LocationController::class, 'indexByVoiture'])->middleware('role:Agent|Admin');
    Route::get('/reservations/{id}', [LocationController::class, 'show'])->middleware('role:Agent|Admin');
    Route::put('/reservations/{id}', [LocationController::class, 'update'])->middleware('role:Agent|Admin');

    // Clients (admin uniquement pour modifier ou supprimer)
    Route::put('/clients/{id}', [ClientController::class, 'update'])->middleware('role:Admin');
    Route::delete('/clients/{id}', [ClientController::class, 'destroy'])->middleware('role:Admin');
});
