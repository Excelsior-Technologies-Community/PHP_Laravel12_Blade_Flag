<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CountryController;
use App\Models\Country;

Route::get('/', function () {

    $countries = Country::where(
                    'status',
                    1
                 )
                 ->latest()
                 ->get();

    return view(
        'welcome',
        compact('countries')
    );

});



Route::resource('countries', CountryController::class);