<?php

use App\Http\Controllers\AdminstratorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CoachController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TreningProgramController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot-password');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth.gym')
    ->name('logout');

Route::middleware('auth.gym')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [UserController::class, 'index'])
        ->middleware('role:admin,coach')
        ->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])
        ->middleware('role:admin,coach,user')
        ->name('users.show');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])
        ->middleware('role:admin,coach,user')
        ->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])
        ->middleware('role:admin,coach,user')
        ->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('users.destroy');

    Route::get('/coaches', [CoachController::class, 'index'])
        ->middleware('role:admin,coach,user')
        ->name('coaches.index');
    Route::get('/coaches/{coach}', [CoachController::class, 'show'])
        ->middleware('role:admin,coach')
        ->name('coaches.show');
    Route::get('/coaches/{coach}/edit', [CoachController::class, 'edit'])
        ->middleware('role:admin,coach')
        ->name('coaches.edit');
    Route::put('/coaches/{coach}', [CoachController::class, 'update'])
        ->middleware('role:admin,coach')
        ->name('coaches.update');
    Route::delete('/coaches/{coach}', [CoachController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('coaches.destroy');

    Route::get('/admins', [AdminstratorController::class, 'index'])
        ->middleware('role:admin')
        ->name('admins.index');
    Route::get('/admins/create', [AdminstratorController::class, 'create'])
        ->middleware('role:admin')
        ->name('admins.create');
    Route::post('/admins', [AdminstratorController::class, 'store'])
        ->middleware('role:admin')
        ->name('admins.store');
    Route::get('/admins/{admin}', [AdminstratorController::class, 'show'])
        ->middleware('role:admin')
        ->name('admins.show');
    Route::get('/admins/{admin}/edit', [AdminstratorController::class, 'edit'])
        ->middleware('role:admin')
        ->name('admins.edit');
    Route::put('/admins/{admin}', [AdminstratorController::class, 'update'])
        ->middleware('role:admin')
        ->name('admins.update');
    Route::delete('/admins/{admin}', [AdminstratorController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('admins.destroy');

    Route::get('/programs', [TreningProgramController::class, 'index'])
        ->middleware('role:admin,coach,user')
        ->name('programs.index');
    Route::get('/programs/create', [TreningProgramController::class, 'create'])
        ->middleware('role:admin,coach')
        ->name('programs.create');
    Route::post('/programs', [TreningProgramController::class, 'store'])
        ->middleware('role:admin,coach')
        ->name('programs.store');
    Route::get('/programs/{program}', [TreningProgramController::class, 'show'])
        ->middleware('role:admin,coach,user')
        ->name('programs.show');
    Route::delete('/programs/{program}', [TreningProgramController::class, 'destroy'])
        ->middleware('role:admin,coach')
        ->name('programs.destroy');

    Route::get('/membership', [PaymentController::class, 'create'])
        ->middleware('role:user')
        ->name('payments.create');
    Route::post('/membership', [PaymentController::class, 'store'])
        ->middleware('role:user')
        ->name('payments.store');
});
