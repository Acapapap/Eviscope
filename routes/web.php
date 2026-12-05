<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CaseMonitoringController;
use App\Http\Controllers\DetectionRuleController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

    // User Management
Route::get('/user-management', [UserController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('users.index');

Route::get('/user-management/create', [UserController::class, 'create'])
    ->middleware(['auth', 'verified'])
    ->name('users.create');

Route::post('/user-management', [UserController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('users.store');

    // Edit User
Route::get('/user-management/{user}/edit', [UserController::class, 'edit'])
    ->middleware(['auth', 'verified'])
    ->name('users.edit');

// Update User
Route::put('/user-management/{user}', [UserController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('users.update');

// Toggle account status
Route::patch('/user-management/{user}/toggle-status', [UserController::class, 'toggleStatus'])
    ->middleware(['auth', 'verified'])
    ->name('users.toggleStatus');

// Case Monitoring
Route::get('/case-monitoring', [CaseMonitoringController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('cases.index');

Route::get('/case-monitoring/{case}', [CaseMonitoringController::class, 'show'])
    ->middleware(['auth', 'verified'])
    ->name('cases.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/detection-rules', [DetectionRuleController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('detection-rules.index');

Route::patch('/detection-rules/{rule}/toggle-status', [DetectionRuleController::class, 'toggleStatus'])
    ->middleware(['auth', 'verified'])
    ->name('detection-rules.toggleStatus');


require __DIR__.'/auth.php';
