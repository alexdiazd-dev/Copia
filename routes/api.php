<?php

use App\Http\Controllers\GenerarImagenPersonalizadaController;
use Illuminate\Support\Facades\Route;

Route::post('/generar-imagen-personalizada', GenerarImagenPersonalizadaController::class);
