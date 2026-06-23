<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
/*
Route::view('/', function () {
    return view ('faq');
})->name('faq');

Route::view('/rgpd', 'rgpd')->name('rgpd');

Route::view('/Privacies&policies', 'Privacies')->name('privacies');

Route::view('/Terms&Condition', 'terms')->name('terms');

Route::view('/assistance', 'assistance')->name('assistance');

Route::view('/services', 'services')->name('services');*/


Route::get('/', [UserController::class, 'faq'])->name('faq');

Route::get('/rgpd', [UserController::class, 'rgpd'])->name('rgpd');

Route::get('/Privacies&policies', [UserController::class, 'privacies'])->name('privacies');

Route::get('/Terms&Condition', [UserController::class, 'terms'])->name('terms');

Route::get('/assistance', [UserController::class, 'assistance'])->name('assistance');

Route::get('/services', [UserController::class, 'services'])->name('services');