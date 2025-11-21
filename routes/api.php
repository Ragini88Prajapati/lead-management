<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LeadApiController;

Route::get('/leads', [LeadApiController::class, 'index']);
Route::post('/leads', [LeadApiController::class, 'store']);
Route::put('/leads/{id}', [LeadApiController::class, 'update']);
Route::delete('/leads/{id}', [LeadApiController::class, 'destroy']);
