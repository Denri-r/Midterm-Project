<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Root route redirects to login for unauthenticated users, dashboard for authenticated
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
})->name('home');
Route::middleware('auth')->group(function () {
    // All project routes are now protected
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/portfolio', [ProjectController::class, 'index'])->name('projects.list');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    // Breeze profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Optional welcome page for authenticated users
    Route::get('/welcome', function () {
        return view('welcome');
    })->name('welcome');
});

// Optional dashboard for authenticated users
Route::get('/dashboard', function () {
    $user = auth()->user();
    $projects = $user->projects()->latest()->take(6)->get();
    $projectCount = $user->projects()->count();
    $projectMonthCount = $user->projects()->whereYear('created_at', now()->year)
        ->whereMonth('created_at', now()->month)
        ->count();
    return view('dashboard', compact('projects', 'projectCount', 'projectMonthCount'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Public "goodbye" page after logout
Route::get('/goodbye', function () {
    return view('goodbye');
})->name('goodbye');

// Test route to check login view
Route::get('/test-login', function () {
    return view('auth.login');
})->name('test-login');

// New modern login page
Route::get('/modern-login', function () {
    return view('auth.login-new');
})->name('modern-login');

require __DIR__.'/auth.php';

// Database viewer (REMOVE IN PRODUCTION)
Route::get('/view-database', function () {
    $users = DB::table('users')->get();
    $projects = DB::table('projects')->get();
    
    return view('database-viewer', compact('users', 'projects'));
});
