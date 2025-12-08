<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Forgot password link page
Route::get('/forgot-password', [ForgotPasswordController::class, 'requestForm'])
     ->name('password.request');

// Send reset email
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])
     ->name('password.email');

// Reset password form
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'resetForm'])
     ->name('password.reset');

// Update password
Route::post('/reset-password', [ResetPasswordController::class, 'updatePassword'])
     ->name('password.update');

Route::get('/home', function () {
    return view('home');
})->name('home')->middleware('auth');

// Route::get('/doctor-details/{id}', function ($id) {
//     return view('doctor-details', compact('id'));
// })->name('doctor.details');

Route::get('/doctor/{id}', [DoctorController::class, 'show'])->name('doctor.details');

// Keep old URL working: redirect /doctor-details/{id} to the new controller route
Route::get('/doctor-details/{id}', function ($id) {
     return redirect()->route('doctor.details', ['id' => $id]);
});

Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');

Route::middleware(['auth'])->group(function () {
    Route::get('/my-today-appointments', [AppointmentController::class, 'todayAppointments'])->name('today.appointments');
    Route::post('/cancel-appointment/{id}', [AppointmentController::class, 'cancel'])->name('cancel.appointment');
});

