<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Admin\Auth\AdminLoginController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\AdminController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

Route::post('/generate-qr', [WelcomeController::class, 'generateQr'])
    ->name('qr.generate');

Route::get('/scan/{qr_uid}', [WelcomeController::class, 'scan'])
    ->name('qr.scan');

/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])
        ->name('admin.login');

    Route::post('/login', [AdminLoginController::class, 'login'])
        ->name('admin.login.submit');

    Route::post('/logout', [AdminLoginController::class, 'logout'])
        ->name('admin.logout');

    /*
    |--------------------------------------------------------------------------
    | ADMIN PROTECTED ROUTES
    |--------------------------------------------------------------------------
    */
    Route::middleware('auth:admin')->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::get('/students', [StudentController::class, 'index'])
            ->name('admin.students');
    });
});

Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('/items', [ItemController::class, 'index'])->name('admin.items');
    Route::post('/items/{id}/update-status', [ItemController::class, 'updateStatus'])->name('admin.items.updateStatus');
});

Route::prefix('admin')->group(function () {

    Route::middleware('auth:admin')->group(function () {

        Route::get('/admins', [AdminController::class, 'index'])
            ->name('admin.admins');

        Route::post('/admins/store', [AdminController::class, 'store'])
            ->name('admin.admins.store');

        Route::post('/admins/{id}/toggle-status', [AdminController::class, 'toggleStatus'])
            ->name('admin.admins.toggle');

        Route::post('/admins/{id}/reset-password', [AdminController::class, 'resetPassword'])
            ->name('admin.admins.reset');

    });

});
