<?php

use App\Models\Doctor;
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

Route::get('/forgot-password', [ForgotPasswordController::class, 'requestForm'])
     ->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])
     ->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'resetForm'])
     ->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'updatePassword'])
     ->name('password.update');



Route::get('/home', function () {
     $doctors = Doctor::take(6)->get();
     return view('home', compact('doctors'));
})->name('home')->middleware('auth');



Route::get('/doctor/{id}', [DoctorController::class, 'show'])->name('doctor.details');

// Keep old URL working: redirect /doctor-details/{id} to the new controller route
Route::get('/doctor-details/{id}', function ($id) {
     return redirect()->route('doctor.details', ['id' => $id]);
});

Route::get('/doctor', [DoctorController::class, 'index'])->name('doctor.index');

Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');

Route::middleware(['auth'])->group(function () {
    Route::get('/my-today-appointments', [AppointmentController::class, 'todayAppointments'])->name('today.appointments');
    Route::post('/cancel-appointment/{id}', [AppointmentController::class, 'cancel'])->name('cancel.appointment');
});

Route::middleware(['auth', 'doctor'])->group(function () {
    Route::get('/doctor/my-today-appointments', [DoctorController::class, 'myTodayAppointments'])
        ->name('today.appointments');
});
 

// Public API endpoint for the live fees chart (no auth required)
Route::get('/api/doctors/fees', [DoctorController::class, 'feesJson'])->name('api.doctors.fees');

