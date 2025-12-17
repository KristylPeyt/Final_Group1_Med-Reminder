<?php

use Illuminate\Support\Facades\Route;

// Auth Controllers
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;

// User Controllers
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserMedicationController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotesController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminMedicationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RecordController;
use App\Http\Controllers\Admin\MedicationController;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\AdminRegisterController;

/*
|--------------------------------------------------------------------------
| Public / Welcome Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
// Login
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

// Logout
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Registration
Route::get('/register', [RegisteredUserController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

// Password Reset
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/today-medications', [DashboardController::class, 'todayMedications']);
    Route::get('/dashboard/reminders', [DashboardController::class, 'getReminders']);
    Route::get('/dashboard/medications', [UserMedicationController::class, 'getMedications']);

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/data', [ProfileController::class, 'getProfile']);
    Route::post('/profile/update', [ProfileController::class, 'updateProfile']);
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar']);
    Route::post('/profile/emergency/add', [ProfileController::class, 'addEmergencyContact']);
    Route::delete('/profile/emergency/delete/{index}', [ProfileController::class, 'deleteEmergencyContact']);

    // Notes API
    Route::prefix('api')->group(function () {
        Route::get('/notes', [NotesController::class, 'index']);
        Route::post('/notes', [NotesController::class, 'store']);
        Route::put('/notes/{id}', [NotesController::class, 'update']);
        Route::delete('/notes/{id}', [NotesController::class, 'destroy']);
    });

    /* // Medications Module (User)
   Route::middleware('auth')->group(function () {
    Route::prefix('medications')->name('medications')->group(function () {
        Route::get('/', [UserMedicationController::class, 'index'])->name('index');
        Route::get('/list', [UserMedicationController::class, 'list']);
        Route::post('/', [UserMedicationController::class, 'store']);
        Route::get('/{id}', [UserMedicationController::class, 'show']);
        Route::put('/{id}', [UserMedicationController::class, 'update']);
        Route::delete('/{id}', [UserMedicationController::class, 'destroy']);
        Route::get('/filter', [UserMedicationController::class, 'filteredMedications']);
    });
}); */

    
    //Medication
    Route::middleware('auth')->prefix('medications')->name('medications.')->group(function () {
    Route::get('/', [UserMedicationController::class, 'index'])->name('index');
    Route::get('/list', [UserMedicationController::class, 'list'])->name('list');
    Route::post('/', [UserMedicationController::class, 'store'])->name('store');
    Route::get('/{id}', [UserMedicationController::class, 'show'])->name('show');
    Route::put('/{id}', [UserMedicationController::class, 'update'])->name('update');
    Route::delete('/{id}', [UserMedicationController::class, 'destroy'])->name('destroy');
    Route::get('/filter', [UserMedicationController::class, 'filteredMedications'])->name('filter');
    Route::get('/today', [UserMedicationController::class, 'todayMedications'])->name('today');
});



    // Schedule
    Route::get('/schedule', [ScheduleController::class, 'index'])->name('layouts.schedule');
    Route::get('/schedules', [ScheduleController::class, 'index'])->name('layout.schedule');
    Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
    Route::put('/schedules/{schedule}', [ScheduleController::class, 'update'])->name('schedules.update');
    Route::delete('/schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');

    // Reminders
    // Route::get('/reminders', [ReminderController::class, 'index'])->name('reminder.index');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
/* Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {
          
        //Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        //Medication
        Route::resource('medications', MedicationController::class);
        Route::resources([
            'users' => UserController::class,
            'record' => RecordController::class,
        ]);

        //Pending
        Route::get('record/pending', [RecordController::class, 'pending'])
            ->name('record.pending'); // full route name: admin.record. */

        /* Route::prefix('admin')
            ->middleware(['auth', 'admin']) // or your middleware
            ->name('admin.')
            ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Medications
         Route::get('medications', [AdminMedicationController::class, 'index'])->name('admin.medications');
         Route::delete('medications/{id}', [AdminMedicationController::class, 'destroy'])->name('admin.medications.destroy');

        // Optional AJAX route for live updates
        Route::get('medications/list', [AdminMedicationController::class, 'list'])->name('admin.medications.list');

        // Users
        Route::resource('users', UserController::class);

        // Pending records
        Route::get('record/pending', [RecordController::class, 'pending'])
            ->name('record.pending');

        // Records
        Route::resource('record', RecordController::class);

}); */

// ------------------
// Admin Public Routes (login & register)
// ------------------
Route::prefix('admin')->name('admin.')->group(function () {
    // Login
    Route::get('login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminLoginController::class, 'login'])->name('login.submit');
    Route::post('logout', [AdminLoginController::class, 'logout'])->name('logout');

    // Register
    Route::get('register', [AdminRegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [AdminRegisterController::class, 'register'])->name('register.submit');
});

// ------------------
// Protected Admin Routes
// ------------------
Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {

    // Dashboard
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Medications Module
    Route::prefix('medications')->name('medications.')->group(function () {
    Route::get('/', [AdminMedicationController::class, 'index'])->name('index');
    Route::get('/list', [AdminMedicationController::class, 'list'])->name('list');
    
    // Resource routes for edit, update, destroy
    Route::get('/{medication}/edit', [AdminMedicationController::class, 'edit'])->name('edit');
    Route::put('/{medication}', [AdminMedicationController::class, 'update'])->name('update');
    Route::delete('/{medication}', [AdminMedicationController::class, 'destroy'])->name('destroy');
    });

    // Users Module
    Route::resource('users', UserController::class);

    // Records Module
    Route::get('record/pending', [RecordController::class, 'pending'])->name('record.pending');
    Route::resource('record', RecordController::class);
});








