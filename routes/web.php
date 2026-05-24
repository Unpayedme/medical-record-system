<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('unlock.form');
});

use App\Http\Middleware\CheckSystemPassword;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\UnlockController;

// Unlock / password gate
Route::get('/unlock', [UnlockController::class, 'show'])->name('unlock.form');
Route::post('/unlock', [UnlockController::class, 'unlock'])->name('unlock.post');

// route root to unlock
Route::get('/', [UnlockController::class, 'show'])->name('home');

// logout
Route::post('/logout', [UnlockController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware([CheckSystemPassword::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('patients', PatientController::class);
    
    // medical records nested routes
    Route::get('patients/{patient}/medical-records/create', [MedicalRecordController::class, 'create'])->name('medical_records.create');
    Route::post('patients/{patient}/medical-records', [MedicalRecordController::class, 'store'])->name('medical_records.store');
    Route::get('patients/{patient}/medical-records/{medical_record}/edit', [MedicalRecordController::class, 'edit'])->name('medical_records.edit');
    Route::put('patients/{patient}/medical-records/{medical_record}', [MedicalRecordController::class, 'update'])->name('medical_records.update');
    Route::delete('patients/{patient}/medical-records/{medical_record}', [MedicalRecordController::class, 'destroy'])->name('medical_records.destroy');
});
