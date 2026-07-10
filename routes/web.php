<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CountryController;

Route::get('/', [CountryController::class, 'welcome'])->name('welcome');
Route::resource('countries', CountryController::class);
Route::get('/countries/search', [CountryController::class, 'search'])->name('countries.search');