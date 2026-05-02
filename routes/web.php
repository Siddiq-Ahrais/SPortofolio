<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ExperienceController;

/*
|--------------------------------------------------------------------------
| Public Routes (No Auth Required)
|--------------------------------------------------------------------------
| Halaman publik yang bisa diakses oleh siapapun tanpa login.
*/

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/projects', [PublicController::class, 'projects'])->name('projects');
Route::get('/projects/{project}', [PublicController::class, 'projectShow'])->name('projects.show');

/*
|--------------------------------------------------------------------------
| Hidden Admin Authentication
|--------------------------------------------------------------------------
| Login endpoint tersembunyi — URL sengaja disamarkan.
| Tidak ada link "Login" di halaman publik.
*/

Route::get('/loualph1', [AuthController::class, 'showLogin'])->name('login');
Route::post('/loualph1', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Panel Routes (Auth Required)
|--------------------------------------------------------------------------
| Semua route admin dilindungi oleh middleware 'auth'.
*/

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Projects CRUD
    Route::resource('projects', ProjectController::class)->except(['show']);

    // Experiences CRUD
    Route::resource('experiences', ExperienceController::class)->except(['show']);
});
