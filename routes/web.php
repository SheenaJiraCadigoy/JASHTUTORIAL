<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/add_user', [UserController::class, 'create'])->name('add_user');
Route::post('/store_user', [UserController::class, 'store'])->name('store_user');
Route::get('/edit-user/{user}', function (User $user) {
    $users = User::all();
    $editUser = $user;
    return view('add_user', compact('users', 'editUser'));
})->name('edit_user');
Route::post('/update-user/{user}', [UserController::class, 'update'])->name('update_user');
Route::post('/delete-user/{user}', [UserController::class, 'destroy'])->name('delete_user');
