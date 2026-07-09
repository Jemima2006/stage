<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\ClasseroomController;
use App\Http\Controllers\TuteurController;
use App\Models\User;
/*
Route::view('/', function () {
    return view ('faq');
})->name('faq');

Route::view('/rgpd', 'rgpd')->name('rgpd');

Route::view('/Privacies&policies', 'Privacies')->name('privacies');

Route::view('/Terms&Condition', 'terms')->name('terms');

Route::view('/assistance', 'assistance')->name('assistance');

Route::view('/services', 'services')->name('services');*/

Route::get('/', [PageController::class, 'faq'])->name('faq');

Route::get('/rgpd', [PageController::class, 'rgpd'])->name('rgpd');

Route::get('/Privacies&policies', [PageController::class, 'privacies'])->name('privacies');

Route::get('/Terms&Condition', [PageController::class, 'terms'])->name('terms');

Route::get('/assistance', [PageController::class, 'assistance'])->name('assistance');

Route::get('/services', [PageController::class, 'services'])->name('services');

Route::get('/notion-sql', [PageController::class, 'notionSql'])->name('notion-sql');

Route::get('/notion-eloquent', [PageController::class, 'notionEloquent'])->name('notion-eloquent');

// Formulaires

Route::get('/formulaire', [EleveController::class, 'create'])->name('formulaire');

Route::get('/classe', [ClasseroomController::class, 'create'])->name('ajout-classe');

Route::get('/tuteur', [TuteurController::class, 'create'])->name('ajout-tuteur');

// Listes

Route::get('/liste', [EleveController::class, 'liste'])->name('liste');

Route::get('/listeclasse', [ClasseroomController::class, 'listeclasse'])->name('listeclasse');

Route::get('/listetuteurs', [TuteurController::class, 'listetuteur'])->name('listetuteur');

// CRUD Élèves

Route::post('/eleves', [EleveController::class, 'store'])->name('store');

Route::get('/eleves/{id}', [EleveController::class, 'edit'])->name('edit');

Route::put('/eleves/{id}', [EleveController::class, 'update'])->name('update');

Route::delete('/eleves/{id}', [EleveController::class, 'destroy'])->name('destroy');

// CRUD Classes

Route::post('/classe', [ClasseroomController::class, 'store'])->name('storeclasse');

Route::get('/classe/{id}', [ClasseroomController::class, 'edit'])->name('editclasse');

Route::put('/classe/{id}', [ClasseroomController::class, 'update'])->name('updateclasse');

Route::delete('/classe/{id}', [ClasseroomController::class, 'destroy'])->name('destroyclasse');


// CRUD Tuteurs 
Route::post('/tuteur', [TuteurController::class, 'store'])->name('storetuteur');

Route::get('/tuteur/{id}', [TuteurController::class, 'edit'])->name('edittuteur');

Route::put('/tuteur/{id}', [TuteurController::class, 'update'])->name('updatetuteur');

Route::delete('/tuteur/{id}', [TuteurController::class, 'destroy'])->name('destroytuteur');

// Route::post('/tuteur', [TuteurController::class, 'store'])->name('storetuteur');