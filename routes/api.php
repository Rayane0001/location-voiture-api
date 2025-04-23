<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClientController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/clients', [ClientController::class, 'store']);
Route::post('/clients/{id}/conducteur', [ClientController::class, 'updateConductorInfo']);
Route::post('/clients/{id}/facturation', [ClientController::class, 'updateFactureInfo']);


