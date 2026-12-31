<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Doctor;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Patient;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Medical Prescription Record Management System
|--------------------------------------------------------------------------
*/

// Home Landing Page (Unified Login)
Route::get('/', [AuthController::class, 'home'])->name('home');

// Unified Login Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'loginUnified'])->middleware('guest')->name('login.post');

// Authentication Routes
Route::middleware('guest')->group(function () {
    // Patient Authentication
    Route::get('/patient/login', [AuthController::class, 'showPatientLogin'])->name('patient.login');
    Route::post('/patient/login', [AuthController::class, 'loginPatient'])->name('patient.login.post');
    Route::get('/patient/register', [AuthController::class, 'showPatientRegister'])->name('patient.register');
    Route::post('/patient/register', [AuthController::class, 'registerPatient'])->name('patient.register.post');

    // Doctor Authentication
    Route::get('/doctor/login', [AuthController::class, 'showDoctorLogin'])->name('doctor.login');
    Route::post('/doctor/login', [AuthController::class, 'loginDoctor'])->name('doctor.login.post');
    Route::get('/doctor/register', [AuthController::class, 'showDoctorRegister'])->name('doctor.register');
    Route::post('/doctor/register', [AuthController::class, 'registerDoctor'])->name('doctor.register.post');

    // Admin Authentication (Registration disabled)
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'loginAdmin'])->name('admin.login.post');

    // Forgot Password Flow
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
});

// Logout for all authenticated users
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Shared Authenticated Routes (Notifications)
Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
});

/*
|--------------------------------------------------------------------------
| Admin Role Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // 1. Dashboard
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // 2. Patients Management
    Route::resource('patients', Admin\PatientController::class);

    // 3. Medical Categories Management
    Route::post('/categories/{id}/toggle-status', [Admin\CategoryController::class, 'toggleStatus'])->name('categories.toggleStatus');
    Route::resource('categories', Admin\CategoryController::class);

    // 4. Doctors Management & Approvals
    Route::get('/doctors/approvals', [Admin\DoctorController::class, 'approvals'])->name('doctors.approvals');
    Route::post('/doctors/{id}/approve', [Admin\DoctorController::class, 'approve'])->name('doctors.approve');
    Route::post('/doctors/{id}/reject', [Admin\DoctorController::class, 'reject'])->name('doctors.reject');
    Route::post('/doctors/{id}/toggle-status', [Admin\DoctorController::class, 'toggleStatus'])->name('doctors.toggleStatus');
    Route::resource('doctors', Admin\DoctorController::class);

    // 4. Appointments Management
    Route::get('/appointments', [Admin\AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{id}', [Admin\AppointmentController::class, 'show'])->name('appointments.show');
    Route::post('/appointments/{id}/cancel', [Admin\AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::delete('/appointments/{id}', [Admin\AppointmentController::class, 'destroy'])->name('appointments.destroy');

    // 5. Prescriptions Management
    Route::get('/prescriptions', [Admin\PrescriptionController::class, 'index'])->name('prescriptions.index');
    Route::get('/prescriptions/{id}', [Admin\PrescriptionController::class, 'show'])->name('prescriptions.show');
    Route::get('/prescriptions/{id}/print', [Admin\PrescriptionController::class, 'print'])->name('prescriptions.print');
    Route::delete('/prescriptions/{id}', [Admin\PrescriptionController::class, 'destroy'])->name('prescriptions.destroy');

    // 6. Follow-up Schedule
    Route::get('/follow-ups', [Admin\FollowUpController::class, 'index'])->name('follow-ups.index');
    Route::post('/follow-ups/{id}/complete', [Admin\FollowUpController::class, 'markCompleted'])->name('follow-ups.complete');

    // 7. Reports & Analytics
    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [Admin\ReportController::class, 'exportCsv'])->name('reports.export');

    // 8. User Accounts Management
    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::post('/users/{id}/toggle-status', [Admin\UserController::class, 'toggleStatus'])->name('users.toggleStatus');

    // 9. Admin Settings
    Route::get('/settings', [Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/profile', [Admin\SettingController::class, 'updateProfile'])->name('settings.profile');
    Route::post('/settings/password', [Admin\SettingController::class, 'updatePassword'])->name('settings.password');
});

/*
|--------------------------------------------------------------------------
| Doctor Role Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    // 1. Dashboard
    Route::get('/dashboard', [Doctor\DashboardController::class, 'index'])->name('dashboard');

    // 2. Medical Categories Directory
    Route::get('/categories', [Doctor\CategoryController::class, 'index'])->name('categories.index');

    // 3. Appointment Requests & My Appointments
    Route::get('/requests', [Doctor\AppointmentController::class, 'requests'])->name('appointments.requests');
    Route::get('/appointments', [Doctor\AppointmentController::class, 'myAppointments'])->name('appointments.my');
    Route::post('/appointments/{id}/accept', [Doctor\AppointmentController::class, 'accept'])->name('appointments.accept');
    Route::post('/appointments/{id}/reject', [Doctor\AppointmentController::class, 'reject'])->name('appointments.reject');
    Route::post('/appointments/{id}/complete', [Doctor\AppointmentController::class, 'complete'])->name('appointments.complete');

    // 3. My Patients
    Route::get('/patients', [Doctor\PatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/{id}', [Doctor\PatientController::class, 'show'])->name('patients.show');

    // 4. Prescriptions Management
    Route::get('/prescriptions', [Doctor\PrescriptionController::class, 'index'])->name('prescriptions.index');
    Route::get('/prescriptions/create', [Doctor\PrescriptionController::class, 'create'])->name('prescriptions.create');
    Route::post('/prescriptions', [Doctor\PrescriptionController::class, 'store'])->name('prescriptions.store');
    Route::get('/prescriptions/{id}', [Doctor\PrescriptionController::class, 'show'])->name('prescriptions.show');
    Route::get('/prescriptions/{id}/print', [Doctor\PrescriptionController::class, 'print'])->name('prescriptions.print');
    Route::get('/prescriptions/{id}/edit', [Doctor\PrescriptionController::class, 'edit'])->name('prescriptions.edit');
    Route::put('/prescriptions/{id}', [Doctor\PrescriptionController::class, 'update'])->name('prescriptions.update');

    // 5. Follow-up Schedule
    Route::get('/follow-ups', [Doctor\FollowUpController::class, 'index'])->name('follow-ups.index');
    Route::post('/follow-ups/{id}/complete', [Doctor\FollowUpController::class, 'markCompleted'])->name('follow-ups.complete');

    // 6. Doctor Profile & Settings
    Route::get('/profile', [Doctor\ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [Doctor\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [Doctor\ProfileController::class, 'changePassword'])->name('profile.password');
});

/*
|--------------------------------------------------------------------------
| Patient Role Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:patient'])->prefix('patient')->name('patient.')->group(function () {
    // 1. Dashboard
    Route::get('/dashboard', [Patient\DashboardController::class, 'index'])->name('dashboard');

    // 2. Medical Categories Directory
    Route::get('/categories', [Patient\CategoryController::class, 'index'])->name('categories.index');

    // 3. Doctor Directory & Profiles
    Route::get('/doctors', [Patient\DoctorDirectoryController::class, 'index'])->name('doctors.index');
    Route::get('/doctors/{id}', [Patient\DoctorDirectoryController::class, 'show'])->name('doctors.show');

    // 3. Book & View Appointments
    Route::get('/appointments', [Patient\AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/book-appointment', [Patient\AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/book-appointment', [Patient\AppointmentController::class, 'store'])->name('appointments.store');
    Route::post('/appointments/{id}/cancel', [Patient\AppointmentController::class, 'cancel'])->name('appointments.cancel');

    // 4. Prescriptions & Prescription History
    Route::get('/prescriptions', [Patient\PrescriptionController::class, 'index'])->name('prescriptions.index');
    Route::get('/prescriptions/{id}', [Patient\PrescriptionController::class, 'show'])->name('prescriptions.show');
    Route::get('/prescriptions/{id}/print', [Patient\PrescriptionController::class, 'print'])->name('prescriptions.print');
    Route::get('/prescription-history', [Patient\PrescriptionController::class, 'history'])->name('prescriptions.history');

    // 5. Follow-up Schedule
    Route::get('/follow-ups', [Patient\FollowUpController::class, 'index'])->name('follow-ups.index');

    // 6. Profile & Settings
    Route::get('/profile', [Patient\ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [Patient\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [Patient\ProfileController::class, 'changePassword'])->name('profile.password');
});
