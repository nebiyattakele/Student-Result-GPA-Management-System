<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\InstructorController;

// Welcome Page
Route::get('/', function () {
    return view('welcome');
});

// Authenticated and Verified Routes
Route::middleware(['auth', 'verified'])->group(function () {

    /**
     * Shared Routes (Student and Instructor)
     */
    Route::get('students/{student}/results/show', [ResultController::class, 'show'])->name('results.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('password.update');
    Route::view('/logout', 'logout');

    /**
     * Instructor-Only Routes
     */
    Route::middleware(['role:instructor'])->group(function () {
        // Dashboard
        Route::get('/dashboard', [InstructorController::class, 'dashboard'])->name('dashboard');

        // Students CRUD
        Route::resource('students', StudentController::class);

        // Courses
        Route::get('students/{id}/courses', [CourseController::class, 'create'])->name('students.courses.create');
        Route::post('students/{id}/courses', [CourseController::class, 'store']);
        Route::get('students/{student}/courses/edit', [CourseController::class, 'edit'])->name('students.courses.edit');
        Route::put('students/{student}/courses', [CourseController::class, 'update'])->name('students.courses.update');
        Route::delete('students/{student}/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

        // Results
        Route::get('/results', [ResultController::class, 'index'])->name('results.index');
        Route::get('/results/edit-all', [ResultController::class, 'editAll'])->name('results.editAll');
        Route::put('/results/update-all', [ResultController::class, 'updateAll'])->name('results.updateAll');
        Route::get('students/{student}/results/{course}/create', [ResultController::class, 'create'])->name('results.create');
        Route::post('students/{student}/results/{course}', [ResultController::class, 'store'])->name('results.store');
        Route::get('students/{student}/results/{course}/edit', [ResultController::class, 'edit'])->name('results.edit');
        Route::put('students/{student}/results/{course}', [ResultController::class, 'update'])->name('results.update');

        // Course overview
        Route::get('/courses-overview', [CourseController::class, 'overview'])->name('courses.overview');
    });

    /**
     * Student-Only Routes (add if needed in the future)
     */
    // Route::middleware(['role:student'])->group(function () {
    //     // Additional student-only routes can go here
    // });
});

// Breeze Auth
require __DIR__.'/auth.php';
