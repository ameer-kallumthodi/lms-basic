<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home/Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Batch routes
    Route::get('/get-batch-by-course-branch', [AdminController::class, 'getBatchByCourseBranch'])->name('get-batch-by-course-branch');
    Route::get('/get-course-branch', [AdminController::class, 'getCourseBranch'])->name('get-course-branch');
    
    // Batch Lesson routes
    Route::get('/batch-lesson', [AdminController::class, 'batchLesson'])->name('batch-lesson');
    Route::post('/ajax-change-batch-lesson-status', [AdminController::class, 'ajaxChangeBatchLessonStatus'])->name('ajax-change-batch-lesson-status');
    
    // Attendance
    Route::match(['get', 'post'], '/attendance', [AdminController::class, 'attendance'])->name('attendance');
});
