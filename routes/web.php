<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/create_user', [UserController::class, 'create'])->name('users.create');

Route::post('/store_user', [UserController::class, 'store'])->name('users.store');

Route::get('create_user/users_list', [UserController::class, 'index'])->name('users.index');

Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');

Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');