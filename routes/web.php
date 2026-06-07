<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AcademicsController;
use App\Http\Controllers\AdmissionsController;
use App\Http\Controllers\CampusController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NewsletterController;

// ── PUBLIC PAGES ──────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

// About
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/about/history', [AboutController::class, 'history'])->name('about.history');
Route::get('/about/leadership', [AboutController::class, 'leadership'])->name('about.leadership');
Route::get('/about/campus', [AboutController::class, 'campus'])->name('about.campus');

// Academics
Route::get('/academics', [AcademicsController::class, 'index'])->name('academics');
Route::get('/academics/undergraduate', [AcademicsController::class, 'undergraduate'])->name('academics.undergraduate');
Route::get('/academics/graduate', [AcademicsController::class, 'graduate'])->name('academics.graduate');
Route::get('/academics/research', [AcademicsController::class, 'research'])->name('academics.research');

// Admissions
Route::get('/admissions', [AdmissionsController::class, 'index'])->name('admissions');
Route::get('/admissions/requirements', [AdmissionsController::class, 'requirements'])->name('admissions.requirements');
Route::get('/admissions/tuition', [AdmissionsController::class, 'tuition'])->name('admissions.tuition');
Route::get('/admissions/scholarships', [AdmissionsController::class, 'scholarships'])->name('admissions.scholarships');

// Apply
Route::get('/apply', [AdmissionsController::class, 'apply'])->name('apply');
Route::post('/apply', [AdmissionsController::class, 'submitApplication'])->name('apply.submit');

// Campus
Route::get('/campus-life', [CampusController::class, 'index'])->name('campus');

// News & Events
Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Newsletter
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// ── AUTH ──────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.forgot');

// ── PROTECTED (Student Portal) ────────────────────
Route::middleware('auth')->prefix('portal')->name('portal.')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [HomeController::class, 'profile'])->name('profile');
    Route::get('/courses', [HomeController::class, 'courses'])->name('courses');
    Route::get('/grades', [HomeController::class, 'grades'])->name('grades');
});