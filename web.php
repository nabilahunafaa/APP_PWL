<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\NotificationController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('user');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // USER
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/create', [UserController::class, 'create_lecturer'])->name('user.create');
    Route::post('/user/store/lecturer', [UserController::class, 'store_lecturer'])->name('user.store.lecturer');

    // NOTIFICATION
    Route::get('/notification', [NotificationController::class, 'index'])->name('notification.index');

    Route::get('/notification/read/{id}', [NotificationController::class, 'read'])->name('notification.read');

});

require __DIR__.'/auth.php';

// TEST CONTROLLER
Route::get('/test', [TestController::class, 'index']);