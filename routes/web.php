<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Middleware\NoCache;


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', NoCache::class])->group(function () {
    Route::get('/course', [CourseController::class, 'index'])->name('courseGet');
    Route::get('/courseInsert', [CourseController::class, 'courseInsert'])->name('courseInsert');
    Route::post('/courseInsertPost', [CourseController::class, 'courseInsertPost'])->name('courseInsertPost');
    Route::post('/courseUpdatePost/{id}', [CourseController::class, 'courseUpdatePost'])->name('courseUpdatePost');
    Route::get('/courseUpdate/{id}', [CourseController::class, 'courseUpdate'])->name('courseUpdate');
    Route::delete('/courseDelete/{id}', [CourseController::class, 'courseDelete'])->name('courseDelete');
});
require __DIR__.'/auth.php';
