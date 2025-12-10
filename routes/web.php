<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestimoniController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('testimoni', TestimoniController::class);
Route::get('/welcome', [TestimoniController::class, 'welcome'])->name('welcome');

