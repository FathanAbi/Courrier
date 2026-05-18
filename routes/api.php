<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourrierController;



Route::apiResource('courriers', CourrierController::class);