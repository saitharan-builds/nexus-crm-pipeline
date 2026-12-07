<?php

use App\Http\Controllers\LeadController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LeadController::class, 'index']);
Route::post('/leads', [LeadController::class, 'store']);
Route::post('/leads/{lead}/stage', [LeadController::class, 'updateStage']);
Route::post('/leads/{lead}/notes', [LeadController::class, 'addNote']);
Route::delete('/leads/{lead}', [LeadController::class, 'destroy']);
Route::get('/enquire', [LeadController::class, 'enquire']);

Route::post('/reps', [LeadController::class, 'storeRep']);
Route::delete('/reps/{rep}', [LeadController::class, 'destroyRep']);