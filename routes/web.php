<?php

use App\Http\Controllers\ZonaController;
use App\Http\Controllers\PropiedadesController;
use Illuminate\Support\Facades\Route;

Route::resource('propiedades', PropiedadesController::class);
Route::resource('zonas', ZonaController::class);

