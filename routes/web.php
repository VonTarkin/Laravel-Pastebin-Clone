<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasteController;

Route::get('/', function () {
    return view('home');
});

Route::post('/paste', [PasteController::class, 'store']);
Route::get('/pastes', [PasteController::class, 'index']);
Route::get('/{slug}', [PasteController::class, 'show']);
