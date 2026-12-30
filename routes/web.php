<?php

use App\Http\Controllers\Admin\AdminApplicationController;
use App\Http\Controllers\Admin\AdminPassController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\BusRouteController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PassTypeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Applicant\BusPassController as ApplicantPassController;
use App\Http\Controllers\Applicant\DashboardController as ApplicantDashboardController;
use App\Http\Controllers\Applicant\PassApplicationController as ApplicantApplicationController;
use App\Http\Controllers\Applicant\ProfileController as ApplicantProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/routes-and-types', [HomeController::class, 'routesAndTypes'])->name('routes.and.types');
Route::get('/verify-pass/{token}', [HomeController::class, 'verifyPass'])->name('verify.pass');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])
    ->middleware('prevent.back.history')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated File Serving Route (Protected with Policies)
|--------------------------------------------------------------------------
*/
Route::get('/documents/{id}/{type?}', [DocumentController::class, 'show'])
    ->middleware(['auth', 'prevent.back.history'])
    ->name('documents.show');
Route::get('/documents/{id}/{type}/download', [DocumentController::class, 'download'])
    ->middleware(['auth', 'prevent.back.history'])
    ->name('documents.download');

/*
|--------------------------------------------------------------------------
| Applicant Routes (Protected: role.applicant)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role.applicant', 'prevent.back.history'])->prefix('applicant')->name('applicant.')->group(function () {
    Route::get('/dashboard', [ApplicantDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ApplicantProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ApplicantProfileController::class, 'update'])->name('profile.update');

    // Bus Pass Applications
    Route::get('/applications', [ApplicantApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/create', [ApplicantApplicationController::class, 'create'])->name('applications.create');
    Route::post('/applications', [ApplicantApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications/{id}', [ApplicantApplicationController::class, 'show'])->name('applications.show');
    Route::get('/applications/{id}/edit', [ApplicantApplicationController::class, 'edit'])->name('applications.edit');
    Route::put('/applications/{id}', [ApplicantApplicationController::class, 'update'])->name('applications.update');
    Route::delete('/applications/{id}', [ApplicantApplicationController::class, 'destroy'])->name('applications.destroy');

    // Digital Bus Pass & Renewal
    Route::get('/passes/{id}', [ApplicantPassController::class, 'show'])->name('passes.show');
    Route::get('/passes/{id}/renew', [ApplicantPassController::class, 'showRenewForm'])->name('passes.renew');
    Route::post('/passes/{id}/renew', [ApplicantPassController::class, 'processRenewal'])->name('passes.renew.submit');
});

/*
|--------------------------------------------------------------------------
| Administrator Routes (Protected: role.admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role.admin', 'prevent.back.history'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [AdminProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');

    // Applications Management
    Route::get('/applications', [AdminApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{id}', [AdminApplicationController::class, 'show'])->name('applications.show');
    Route::post('/applications/{id}/approve', [AdminApplicationController::class, 'approve'])->name('applications.approve');
    Route::post('/applications/{id}/reject', [AdminApplicationController::class, 'reject'])->name('applications.reject');
    Route::delete('/applications/{id}', [AdminApplicationController::class, 'destroy'])->name('applications.destroy');

    // Bus Passes CRUD & Special Views
    Route::get('/passes', [AdminPassController::class, 'index'])->name('passes.index');
    Route::get('/passes/create', [AdminPassController::class, 'create'])->name('passes.create');
    Route::post('/passes', [AdminPassController::class, 'store'])->name('passes.store');
    Route::get('/passes/expired', [AdminPassController::class, 'expired'])->name('passes.expired');
    Route::get('/passes/renewals', [AdminPassController::class, 'renewals'])->name('passes.renewals');
    Route::post('/passes/renewals/{id}/approve', [AdminPassController::class, 'approveRenewal'])->name('passes.renewals.approve');
    Route::post('/passes/renewals/{id}/reject', [AdminPassController::class, 'rejectRenewal'])->name('passes.renewals.reject');
    Route::get('/passes/{id}', [AdminPassController::class, 'show'])->name('passes.show');
    Route::get('/passes/{id}/edit', [AdminPassController::class, 'edit'])->name('passes.edit');
    Route::put('/passes/{id}', [AdminPassController::class, 'update'])->name('passes.update');
    Route::delete('/passes/{id}', [AdminPassController::class, 'destroy'])->name('passes.destroy');

    // Bus Routes Management
    Route::resource('routes', BusRouteController::class);

    // Pass Types Management
    Route::post('pass-types/{id}/toggle', [PassTypeController::class, 'toggleStatus'])->name('pass-types.toggle');
    Route::resource('pass-types', PassTypeController::class);

    // User Management
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});

if (app()->environment('local')) {
    Route::get('/docs-auth/{userId}/{path}', function ($userId, $path) {
        $user = \App\Models\User::findOrFail($userId);
        \Illuminate\Support\Facades\Auth::login($user);
        return redirect('/' . str_replace('-', '/', $path));
    });
}
