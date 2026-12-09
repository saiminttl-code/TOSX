<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ContainerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GateController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VesselController;
use App\Http\Controllers\VoyageController;
use App\Http\Controllers\YardController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    // Semua peran
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/kontainer', [ContainerController::class, 'index'])->name('containers.index');
    Route::get('/kontainer/{number}', [ContainerController::class, 'show'])->name('containers.show');
    Route::get('/yard', [YardController::class, 'index'])->name('yard.index');
    Route::get('/yard/block/{block}', [YardController::class, 'show'])->name('yard.show');
    Route::get('/yard/block/{block}/saran', [YardController::class, 'suggest'])->name('yard.suggest');
    Route::get('/kapal', [VesselController::class, 'index'])->name('vessels.index');
    Route::get('/voyage', [VoyageController::class, 'index'])->name('voyages.index');

    // Perencana: kapal, voyage, block yard
    Route::middleware('role:planner')->group(function () {
        Route::post('/kapal', [VesselController::class, 'store'])->name('vessels.store');
        Route::get('/kapal/{vessel}/ubah', [VesselController::class, 'edit'])->name('vessels.edit');
        Route::put('/kapal/{vessel}', [VesselController::class, 'update'])->name('vessels.update');
        Route::post('/voyage', [VoyageController::class, 'store'])->name('voyages.store');
        Route::get('/voyage/{voyage}/ubah', [VoyageController::class, 'edit'])->name('voyages.edit');
        Route::put('/voyage/{voyage}', [VoyageController::class, 'update'])->name('voyages.update');
        Route::post('/yard/block', [YardController::class, 'storeBlock'])->name('yard.blocks.store');
    });

    // Petugas gate
    Route::middleware('role:gate')->group(function () {
        Route::get('/gate', [GateController::class, 'index'])->name('gate.index');
        Route::get('/gate/masuk', [GateController::class, 'createIn'])->name('gate.in');
        Route::post('/gate/masuk', [GateController::class, 'storeIn'])->name('gate.in.store');
        Route::get('/gate/keluar', [GateController::class, 'createOut'])->name('gate.out');
        Route::post('/gate/keluar', [GateController::class, 'storeOut'])->name('gate.out.store');
    });

    // Operator yard
    Route::post('/yard/tempatkan', [YardController::class, 'place'])->middleware('role:yard')->name('yard.place');

    // Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
        Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
    });
});
