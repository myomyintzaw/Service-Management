<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceTeamController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\ServiceTypeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminRequestController;
use App\Http\Controllers\ApiDocumentationController;

// Authentication Routes (Guest Only with Full Middleware Stack)
Route::middleware(['guest', 'auth.pre', 'login.pre'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout Route (Authenticated Users Only)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Profile Routes (Protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});

// Service Management Routes (Role-Based Access Control)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::resource('services', ServiceController::class);
    Route::post('services/{service}/status', [ServiceController::class, 'updateStatus'])->name('services.update.status');
    Route::post('services/{service}/assign-team', [ServiceController::class, 'assignTeam'])->name('services.assign.team');
    
    // Admin Request Routes (for users to request admin access)
    Route::get('/admin-requests/create', [AdminRequestController::class, 'create'])->name('admin-requests.create');
    Route::post('/admin-requests', [AdminRequestController::class, 'store'])->name('admin-requests.store');
});

// Admin Only Routes (Admin Privileges Required)
Route::middleware(['admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
});

// Resource Management Routes (Admin Only)
Route::middleware(['admin'])->group(function () {
    Route::resource('service-teams', ServiceTeamController::class);
    Route::resource('statuses', StatusController::class);
    Route::resource('service-types', ServiceTypeController::class);
    
    // Admin Request Management Routes (for admins to manage requests)
    Route::get('/admin-requests', [AdminRequestController::class, 'index'])->name('admin-requests.index');
    Route::post('/admin-requests/{adminRequest}/approve', [AdminRequestController::class, 'approve'])->name('admin-requests.approve');
    Route::post('/admin-requests/{adminRequest}/reject', [AdminRequestController::class, 'reject'])->name('admin-requests.reject');
    Route::delete('/admin-requests/{adminRequest}', [AdminRequestController::class, 'destroy'])->name('admin-requests.destroy');
});

// API Routes
Route::get('/api/auth-check', function() {
    return response()->json([
        'authenticated' => auth()->check(),
        'user' => auth()->check() ? [
            'id' => auth()->id(),
            'name' => auth()->user()->name,
            'email' => auth()->user()->email,
            'role' => auth()->user()->role,
        ] : null
    ]);
});

Route::post('/api/clear-logout-session', function() {
    session()->forget('logout');
    return response()->json(['success' => true]);
});

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');

// API Documentation Route
Route::get('/api/documentation', [ApiDocumentationController::class, 'index'])->name('api.documentation');
