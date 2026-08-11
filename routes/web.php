<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ActualiteController;

/*Route::get('/', function () {
    return view('welcome');
});*/



Route::get('/', [ActualiteController::class, 'index'])->name('actu');

Route::get('/liste', [ActualiteController::class, 'liste'])->name('liste');



Route::get('/formulaire', [ActualiteController::class, 'create'])->name('formulaire');

Route::post('/actualite', [ActualiteController::class, 'store'])->name('store');

Route::get('/actualite/{id}', [ActualiteController::class, 'edit'])->name('edit');

Route::put('/actualite/{id}', [ActualiteController::class, 'update'])->name('update');

Route::delete('/actualite/{id}', [ActualiteController::class, 'destroy'])->name('destroy');