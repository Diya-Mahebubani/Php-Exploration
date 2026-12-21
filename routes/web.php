<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\PropertyController;

Route::resource(
    'landlords.properties',
    PropertyController::class
);
