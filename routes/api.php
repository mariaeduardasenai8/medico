<?php

use App\Http\Controllers\MedicoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/Medico', [MedicoController::class, 'index']);
Route::post('/Medico', [MedicoController::class, 'store']);
Route::get('/Medico/{id}', [MedicoController::class, 'show']);
Route::put('/Medico', [MedicoController::class, 'update']);
Route::delete('/Medico/{id}', [MedicoController::class, 'delete']);
