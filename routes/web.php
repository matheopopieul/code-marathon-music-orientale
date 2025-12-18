<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AvisController;
use App\Http\Controllers\UserController;
use App\Models\User;
use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;


## ==============================
## ROUTE VISITOR
## ==============================

Route::get('/', [HomeController::class, 'index'])->name("accueil");

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');


Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');


Route::get('contributors', [HomeController::class, 'contributors'])->name('contributors');

## ==============================
## ROUTE AUTH
## ==============================
Route::middleware('auth')->group(function () {

    Route::get('/home', [UserController::class, 'me'])
        ->middleware('auth')
        ->name('home');


    Route::post('/users/{user}/follow', [UserController::class, 'toggleFollow'])
        ->middleware('auth')
        ->name('users.follow');


    Route::get('/articles/{article}/avis-create', [AvisController::class, 'create'])
        ->name('articles.avis.create');
    Route::post('/articles/{article}/avis', [AvisController::class, 'store'])
        ->name('articles.avis.store');
    Route::get('/articles/{article}/avis/{avis}/edit', [AvisController::class, 'edit'])
        ->name('articles.avis.edit');
    Route::patch('/articles/{article}/avis/{avis}', [AvisController::class, 'update'])
        ->name('articles.avis.update');
    Route::delete('/articles/{article}/avis/{avis}', [AvisController::class, 'destroy'])
        ->name('articles.avis.destroy');


    Route::post('/articles/{article}/react', [ArticleController::class, 'react'])
        ->middleware('auth')
        ->name('articles.react');
    Route::get('/articles-create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::patch('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::patch('/articles/{article}/activate', [ArticleController::class, 'activate'])->name('articles.activate');
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');

});