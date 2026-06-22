<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view ('faq');
})->name('faq');

Route::view('/rgpd', 'rgpd')->name('rgpd');

Route::view('/Privacies&policies', 'Privacies')->name('privacies');

Route::view('/Terms&Condition', 'terms')->name('terms');

Route::view('/assistance', 'assistance')->name('assistance');

Route::view('/services', 'services')->name('services');

