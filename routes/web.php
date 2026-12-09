<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorsController;
use App\Http\Controllers\AppointmentController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| PROFILE ROUTES
|--------------------------------------------------------------------------
| Auth removed temporarily to avoid login route errors
*/

Route::get('/profile', [ProfileController::class, 'edit'])
    ->name('profile.edit');

Route::patch('/profile', [ProfileController::class, 'update'])
    ->name('profile.update');

Route::delete('/profile', [ProfileController::class, 'destroy'])
    ->name('profile.destroy');

/*
|--------------------------------------------------------------------------
| 🏥 PATIENTS MODULE
|--------------------------------------------------------------------------
*/

Route::resource('patients', PatientController::class);

/*
|--------------------------------------------------------------------------
| 🏥 DOCTORS MODULE
|--------------------------------------------------------------------------
*/

Route::resource('doctors', DoctorsController::class);

/*
|--------------------------------------------------------------------------
| 👨‍💼 ADMIN DASHBOARD
|--------------------------------------------------------------------------
| Auth + role middleware removed temporarily
*/

Route::get('/admin/dashboard', function () {
})->name('admin.dashboard');
/*
|--------------------------------------------------------------------------
| 🏥 APPOINTMENTS  MODULE
|--------------------------------------------------------------------------
*/
Route::resource('appointments', AppointmentController::class);