<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadsController;

Route::get('/', function () {
    return redirect()->route('leads.create');
});

Route::resource('leads', LeadsController::class);
