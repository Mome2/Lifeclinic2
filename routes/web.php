<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;

Route::middleware('guest')->group(function () {
    Route::view('/', 'auth.login');
    Route::post('/', LoginController::class)->name('login');
});
Route::middleware(['auth'])->prefix('dashboard')->group(function () {
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('employees', function () {
        return view('Employees.employees');
    })->name('employees');
    Route::get('reports', function () {
        return view('Reports.reports');
    })->name('reports');

    // Patient CRUD
    Route::resource('patients', PatientController::class);

    // Additional patient actions
    Route::patch('patients/{patient}/toggle-status', [PatientController::class, 'toggleStatus'])
        ->name('patients.toggle-status');

    //Route::delete('patients/{patient}', [PatientController::class, 'destroy'])
    //         ->name('patients.destroy');

    Route::view('/change-password', 'auth.change-password')->name('password.change');
    Route::post('/change-password', [ProfileController::class, 'UpdatePassword'])->name('password.update');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
