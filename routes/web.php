<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\EleveController;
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

Route::get('/formulaire', [PageController::class, 'forms'])->name('formulaire');

Route::get('/liste',[EleveController::class,'liste'])->name('liste');
/*Route::get('/users/{user}', function (User $user) {
    return $user->email;
});*/

//Route::get('/boutonTerminer', [PageController::class, 'ajouter'])->name('ajouter');

Route::get('/add', [EleveController::class, 'create'])->name('add');

Route::post('/eleves', [EleveController::class, 'store'])->name('store');

Route::get('/eleves/{id}', [EleveController::class, 'edit'])->name('edit');

Route::put('/eleves/{id}', [EleveController::class, 'update'])->name('update');

//Route::get('/boutonSupprimer',[EleveController::class,'delete'])->name('delete');

Route::delete('/eleves/{id}', [EleveController::class, 'destroy'])->name('destroy');