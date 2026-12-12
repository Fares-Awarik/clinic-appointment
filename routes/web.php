<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


Route::resource('doctors', DoctorController::class)
    ->middlewareFor('destroy', 'can:delete doctors');
Route::resource('patients', PatientController::class)
    ->middlewareFor('destroy', 'can:delete patients');

Route::get('/appointments/today', [AppointmentController::class, 'index'])->name('appointments.today');
Route::resource('appointments', AppointmentController::class)
    ->only(['index', 'create', 'store'])
    ->middlewareFor(['create', 'store'], 'can:create appointments');
    Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])
    ->middleware('can:change appointment status')
    ->name('appointments.update-status');
});

require __DIR__.'/auth.php';
