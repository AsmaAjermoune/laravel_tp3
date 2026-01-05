<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArrondissementController;

Route::resource('arrondissements', ArrondissementController::class);