<?php

use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

// Root
Route::get('/', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/course-counts', [DashboardController::class, 'getCourseCounts']);
    Route::get('/get-organization-types-count', [DashboardController::class, 'getOrganizationTypesCount']);


    // Users
    Route::prefix('/users')->group(function () {
        Route::get('/{type}', [UsersController::class, 'index'])->name('users.index');
        Route::get('/{type}/create', [UsersController::class, 'create'])->name('users.create');
        Route::post('/{type}/store', [UsersController::class, 'store'])->name('users.store');
        Route::get('/{type}/view/{id}', [UsersController::class, 'view'])->name('users.view');
        Route::get('/{type}/view/{id}/results/{course_id}', [UsersController::class, 'resultView'])->name('users.results.view');
        Route::get('/{type}/edit/{id}', [UsersController::class, 'edit'])->name('users.edit');
        Route::put('/{type}/update/{id}', [UsersController::class, 'update'])->name('users.update');
        Route::put('/{type}/reset/password/{id}', [UsersController::class, 'resetPassword'])->name('users.reset.password');
        Route::delete('/{type}/destroy/{id}', [UsersController::class, 'destroy'])->name('users.destroy');
        Route::get('/courses/view/view_course_students/{type}/{id}', [UsersController::class, 'getCourseStudents'])->name('user.courses.view');
    });

    Route::prefix('/change_password')->group(function () {
        Route::get('/', [DashboardController::class, 'passwordChange'])->name('change.password.index');
        Route::put('/update', [DashboardController::class, 'passwordUpdate'])->name('change.password.update');
    });

    // Courses
    Route::prefix('/courses')->group(function () {
        Route::get('/', [CoursesController::class, 'index'])->name('courses.index');
        Route::get('/create', [CoursesController::class, 'create'])->name('courses.create');
        Route::post('/store', [CoursesController::class, 'store'])->name('courses.store');
        Route::get('/view/{id}', [CoursesController::class, 'view'])->name('courses.view');
        Route::get('/edit/{id}', [CoursesController::class, 'edit'])->name('courses.edit');
        Route::put('/update/{id}', [CoursesController::class, 'update'])->name('courses.update');
        Route::delete('/destroy/{id}', [CoursesController::class, 'destroy'])->name('courses.destroy');
    });

    // Assessments
    Route::prefix('/assessments')->group(function () {
        Route::get('/', [AssessmentController::class, 'index'])->name('assessments.index');
        Route::get('/create', [AssessmentController::class, 'create'])->name('assessments.create');
        Route::post('/store', [AssessmentController::class, 'store'])->name('assessments.store');
        Route::post('/result/store/{id}', [AssessmentController::class, 'resultStore'])->name('assessments.results.store');
        Route::get('/view/{id}', [AssessmentController::class, 'view'])->name('assessments.view');
        Route::get('/edit/{id}', [AssessmentController::class, 'edit'])->name('assessments.edit');
        Route::put('/update/{id}', [AssessmentController::class, 'update'])->name('assessments.update');
        Route::delete('/destroy/{id}', [AssessmentController::class, 'destroy'])->name('assessments.destroy');
    });

    // Organization
    Route::prefix('/organization')->group(function () {
        Route::get('/', [OrganizationController::class, 'index'])->name('organization.index');
        Route::get('/create', [OrganizationController::class, 'create'])->name('organization.create');
        Route::post('/store', [OrganizationController::class, 'store'])->name('organization.store');
        Route::get('/view/{id}', [OrganizationController::class, 'view'])->name('organization.view');
        Route::get('/edit/{id}', [OrganizationController::class, 'edit'])->name('organization.edit');
        Route::put('/update/{id}', [OrganizationController::class, 'update'])->name('organization.update');
        Route::delete('/destroy/{id}', [OrganizationController::class, 'destroy'])->name('organization.destroy');
    });

    // Organization
    Route::prefix('/projects')->group(function () {
        Route::get('/', [ProjectsController::class, 'index'])->name('projects.index');
        Route::get('/create', [ProjectsController::class, 'create'])->name('projects.create');
        Route::post('/store', [ProjectsController::class, 'store'])->name('projects.store');
        Route::get('/view/{id}', [ProjectsController::class, 'view'])->name('projects.view');
        Route::get('/edit/{id}', [ProjectsController::class, 'edit'])->name('projects.edit');
        Route::put('/update/{id}', [ProjectsController::class, 'update'])->name('projects.update');
        Route::delete('/destroy/{id}', [ProjectsController::class, 'destroy'])->name('projects.destroy');
    });

    // Error handling
    Route::prefix('/errors')->group(function () {

        Route::get('/access_denied', function () {
            return view('errors.access_denied');
        })->name('errors.access_denied');
    });
});

require __DIR__ . '/auth.php';
