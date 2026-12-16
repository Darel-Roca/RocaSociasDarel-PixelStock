<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::get('/productes', [App\Http\Controllers\ProducteController::class, 'index'])->name('productes.index');
Route::get('/productes/create', [App\Http\Controllers\ProducteController::class, 'create'])->name('productes.create');
Route::post('/productes', [App\Http\Controllers\ProducteController::class, 'store'])->name('productes.store');
Route::get('/productes/plataforma/{plataforma}', [App\Http\Controllers\ProducteController::class, 'perPlataforma'])->name('productes.perPlataforma');
Route::get('/categories', [App\Http\Controllers\CategoriaController::class, 'index'])->name('categories.index');
