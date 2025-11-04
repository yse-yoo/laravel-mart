<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PdfController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pdf', [PdfController::class, 'generate']);

Route::get('/card', [PdfController::class, 'form']);
Route::post('/card', [PdfController::class, 'generate']);

