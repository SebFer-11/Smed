<?php

use App\Http\Controllers\PacienteController;
use Illuminate\Support\Facades\Route;

Route::post('/pacientes', [PacienteController::class, 'store']);
Route::get('/pacientes/{dni}', [PacienteController::class, 'show']);