<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('home');
Route::get('/gallery/{slug}', [MainController::class, 'gallery'])->name('gallery');

Route::get('/about', fn () => view('pages.about'))->name('about');
Route::get('/contacts', function () {
    return view('pages.contacts', [
        'contacts' => [
            ['label' => 'Email', 'value' => 'news@mospolytech.ru'],
            ['label' => 'Телефон', 'value' => '+7 (495) 000-00-00'],
            ['label' => 'Адрес', 'value' => 'Москва, ул. Большая Семеновская, 38'],
        ],
    ]);
})->name('contacts');

Route::get('/signin', [AuthController::class, 'create'])->name('signin.create');
Route::post('/signin', [AuthController::class, 'registration'])->name('signin.registration');

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
Route::match(['put', 'patch'], '/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
