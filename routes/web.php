<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\AssignmentController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\UserController;


Route::get('/', function () {
    return redirect('/admin');
});

Route::prefix('admin')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('courses', CourseController::class);
    Route::resource('lessons', LessonController::class);
    Route::resource('assignments', AssignmentController::class);
    Route::resource('grades', GradeController::class);
    Route::resource('users', UserController::class);

});