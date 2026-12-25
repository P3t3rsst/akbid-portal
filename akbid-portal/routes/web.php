<?php

use App\Http\Controllers\Admin\CommunityServiceController as AdminCommunityServiceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommunityServiceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Public Portal
Route::get('/', HomeController::class)->name('home');

Route::get('/berita', [PostController::class, 'indexBerita'])->name('posts.index');
Route::get('/berita/{post:slug}', [PostController::class, 'showBerita'])->name('posts.show');

Route::get('/pengumuman', [PostController::class, 'indexPengumuman'])->name('announcements.index');
Route::get('/pengumuman/{post:slug}', [PostController::class, 'showPengumuman'])->name('announcements.show');

Route::get('/pengabdian-masyarakat', [CommunityServiceController::class, 'index'])->name('community_services.index');
Route::get('/pengabdian-masyarakat/{communityService:slug}', [CommunityServiceController::class, 'show'])->name('community_services.show');

// Authentication
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin / Editor Area
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,editor'])->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('community-services', AdminCommunityServiceController::class)
        ->names('community_services')
        ->parameters(['community-services' => 'communityService'])
        ->except(['show']);

    Route::resource('posts', AdminPostController::class)
        ->except(['show']);

    Route::resource('study-programs', AdminStudyProgramController::class)
        ->names('study_programs')
        ->parameters(['study-programs' => 'studyProgram'])
        ->except(['show']);

    Route::resource('facilities', AdminFacilityController::class)
        ->except(['show']);

    Route::middleware('role:admin')->group(function (): void {
        Route::resource('users', UserController::class)->except(['show']);
    });
});
