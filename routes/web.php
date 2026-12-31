<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\PlannerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TopicController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $user = request()->user();

    return $user !== null
        ? redirect()->route($user->dashboardRoute())
        : view('landing');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store'])->middleware('throttle:register');
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::middleware(['auth', 'active', 'role.user'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('subjects', [SubjectController::class, 'index'])->name('subjects.index');
    Route::get('mata-kuliah/buat', [SubjectController::class, 'create'])->name('subjects.create');
    Route::post('subjects', [SubjectController::class, 'store'])->name('subjects.store');
    Route::get('subjects/{subject}', [SubjectController::class, 'show'])->name('subjects.show');
    Route::get('subjects/{subject}/edit', [SubjectController::class, 'edit'])->name('subjects.edit');
    Route::patch('subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
    Route::delete('subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');

    Route::post('subjects/{subject}/topics', [TopicController::class, 'store'])->name('topics.store');
    Route::patch('topics/{topic}', [TopicController::class, 'update'])->name('topics.update');
    Route::patch('topics/{topic}/status', [TopicController::class, 'updateStatus'])->name('topics.status');
    Route::delete('topics/{topic}', [TopicController::class, 'destroy'])->name('topics.destroy');

    Route::post('subjects/{subject}/materials', [MaterialController::class, 'store'])->name('materials.store');
    Route::patch('materials/{material}', [MaterialController::class, 'update'])->name('materials.update');
    Route::get('materials/{material}/download', [MaterialController::class, 'download'])->name('materials.download');
    Route::delete('materials/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');

    Route::get('materials', [MaterialController::class, 'index'])->name('materials.index');

    Route::get('assignments', [AssignmentController::class, 'index'])->name('assignments.index');
    Route::post('subjects/{subject}/assignments', [AssignmentController::class, 'store'])->name('assignments.store');
    Route::patch('assignments/{assignment}', [AssignmentController::class, 'update'])->name('assignments.update');
    Route::patch('assignments/{assignment}/status', [AssignmentController::class, 'updateStatus'])->name('assignments.status');
    Route::delete('assignments/{assignment}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');

    Route::get('progress', [ProgressController::class, 'index'])->name('progress.index');

    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');

    Route::get('planner', [PlannerController::class, 'index'])->name('planner.index');
    Route::post('planner', [PlannerController::class, 'store'])->name('planner.store');
    Route::patch('planner/{plan}', [PlannerController::class, 'update'])->name('planner.update');
    Route::patch('planner/{plan}/status', [PlannerController::class, 'updateStatus'])->name('planner.status');
    Route::delete('planner/{plan}', [PlannerController::class, 'destroy'])->name('planner.destroy');
});

Route::middleware(['auth', 'active', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', AdminDashboardController::class)->name('dashboard');
    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}/status', [AdminUserController::class, 'updateStatus'])->name('users.status');
});
