<?php

use App\Http\Controllers\BlogCommentManagementController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogManagementController;
use App\Http\Controllers\CertificatesController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PortfolioManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/education', EducationController::class)->name('education');
Route::get('/certificates', CertificatesController::class)->name('certificates');
Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store');
Route::get('/projects', [PortfolioController::class, 'index'])->name('projects.index');
Route::get('/projects/{portfolio:slug}', [PortfolioController::class, 'show'])->name('projects.show');
Route::get('/blog', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blog/{blog:slug}', [BlogController::class, 'show'])->name('blogs.show');

if (app()->environment('local', 'testing')) {
    Route::post('/projects', [PortfolioManagementController::class, 'store'])->name('projects.store');
    Route::put('/projects/{portfolio:slug}', [PortfolioManagementController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{portfolio:slug}', [PortfolioManagementController::class, 'destroy'])->name('projects.destroy');

    Route::post('/blog', [BlogManagementController::class, 'store'])->name('blogs.store');
    Route::put('/blog/{blog:slug}', [BlogManagementController::class, 'update'])->name('blogs.update');
    Route::delete('/blog/{blog:slug}', [BlogManagementController::class, 'destroy'])->name('blogs.destroy');

    Route::post('/blog/{blog:slug}/comments', [BlogCommentManagementController::class, 'store'])
        ->name('blogs.comments.store');
    Route::put('/blog/{blog:slug}/comments/{comment}', [BlogCommentManagementController::class, 'update'])
        ->scopeBindings()
        ->name('blogs.comments.update');
    Route::delete('/blog/{blog:slug}/comments/{comment}', [BlogCommentManagementController::class, 'destroy'])
        ->scopeBindings()
        ->name('blogs.comments.destroy');

    Route::post('/experiences', [ExperienceController::class, 'store'])->name('experiences.store');
    Route::put('/experiences/{experience}', [ExperienceController::class, 'update'])->name('experiences.update');
    Route::delete('/experiences/{experience}', [ExperienceController::class, 'destroy'])->name('experiences.destroy');
}
