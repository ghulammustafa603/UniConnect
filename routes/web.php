<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminUniversityController;
use App\Http\Controllers\Admin\AdminScholarshipController;
use App\Http\Controllers\Admin\AdminApplicationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShortlistController;

use App\Models\University;
use App\Models\Scholarship;
use App\Models\User;

Route::get('/', function () {
    $stats = [
        'universities' => University::count(),
        'scholarships' => Scholarship::count(),
        'users' => User::count(),
    ];
    return view('welcome', compact('stats'));
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Password Reset Routes
    Route::get('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Shortlist Feature
    Route::post('/shortlist/toggle', [ShortlistController::class, 'toggle'])->name('shortlist.toggle');
    Route::get('/my-shortlist', [ShortlistController::class, 'index'])->name('shortlist.index');

    Route::get('/universities', [UniversityController::class, 'index'])->name('universities.index');
    Route::get('/eligibility', [ScholarshipController::class, 'eligibility'])->name('scholarships.eligibility');
    Route::get('/scholarships', [ScholarshipController::class, 'index'])->name('scholarships.index');
    Route::get('/scholarships/{id}', [ScholarshipController::class, 'show'])->name('scholarships.show');

    // Applications Tracking
    Route::middleware('role:Student')->group(function () {
        Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
        Route::post('/applications/store', [ApplicationController::class, 'store'])->name('applications.store');
    });

    // Phase 5: Community Forum Module
    Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
    Route::get('/forum/create', [ForumController::class, 'create'])->name('forum.create');
    Route::post('/forum', [ForumController::class, 'store'])->name('forum.store');
    Route::get('/forum/{id}', [ForumController::class, 'show'])->name('forum.show');
    Route::put('/forum/{id}', [ForumController::class, 'update'])->name('forum.update');
    Route::delete('/forum/{id}', [ForumController::class, 'destroy'])->name('forum.destroy');
    Route::post('/forum/{postId}/reply', [ForumController::class, 'storeReply'])->name('forum.reply.store');
    Route::delete('/forum/reply/{id}', [ForumController::class, 'destroyReply'])->name('forum.reply.destroy');

    // Chatbot Agent
    Route::post('/chatbot/send', [ChatbotController::class, 'message'])->name('chatbot.message');

    // Phase 7: Protected Admin Panel Routes
    Route::middleware('role:Admin')->prefix('admin')->name('admin.')->group(function () {
        Route::post('/universities/sync', [UniversityController::class, 'syncApi'])->name('universities.sync');
        
        // Admin CRUD Controllers
        Route::resource('users', AdminUserController::class)->only(['index', 'update', 'destroy']);
        Route::resource('universities', AdminUniversityController::class)->except(['show', 'edit', 'create']);
        
        Route::get('/applications', [AdminApplicationController::class, 'index'])->name('applications.index');
        Route::patch('/applications/{id}/approve', [AdminApplicationController::class, 'approve'])->name('applications.approve');
        Route::patch('/applications/{id}/reject', [AdminApplicationController::class, 'reject'])->name('applications.reject');

        Route::post('/scholarships/sync', [AdminScholarshipController::class, 'sync'])->name('scholarships.sync');
        Route::resource('scholarships', AdminScholarshipController::class)->except(['show', 'edit', 'create']);
    });
});
