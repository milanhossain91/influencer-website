<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend;
use App\Http\Controllers\Auth;
use App\Http\Controllers\Admin;
use App\Http\Controllers\User;

// Frontend
Route::get('/', [Frontend\HomeController::class, 'index'])->name('home');
Route::get('/about', [Frontend\AboutController::class, 'index'])->name('about');
Route::get('/services', [Frontend\ServiceController::class, 'index'])->name('services');
Route::get('/technology', [Frontend\TechnologyController::class, 'index'])->name('technology');
Route::get('/work', [Frontend\WorkController::class, 'index'])->name('work');
Route::get('/work/{slug}', [Frontend\WorkController::class, 'show'])->name('work.show');
Route::get('/resources', [Frontend\ResourceController::class, 'index'])->name('resources');
Route::get('/resources/{slug}', [Frontend\ResourceController::class, 'show'])->name('resources.show');
Route::get('/careers', [Frontend\CareerController::class, 'index'])->name('careers');
Route::get('/careers/{slug}', [Frontend\CareerController::class, 'show'])->name('careers.show');
Route::get('/contact', [Frontend\ContactController::class, 'index'])->name('contact');
Route::post('/contact', [Frontend\ContactController::class, 'store'])->name('contact.store');
Route::post('/newsletter', [Frontend\ResourceController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('/videos', [Frontend\VideoController::class, 'index'])->name('videos');
Route::get('/videos/{slug}', [Frontend\VideoController::class, 'show'])->name('videos.show');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [Auth\LoginController::class, 'login']);
    Route::get('/register', [Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [Auth\RegisterController::class, 'register']);
    Route::get('/password/reset', [Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/password/email', [Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/password/reset/{token}', [Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset', [Auth\ResetPasswordController::class, 'reset'])->name('password.update');
});
Route::post('/logout', [Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('services', Admin\ServiceController::class);
    Route::resource('case-studies', Admin\CaseStudyController::class);
    Route::resource('team-members', Admin\TeamMemberController::class);
    Route::resource('blog-posts', Admin\BlogPostController::class);
    Route::resource('youtube-videos', Admin\YoutubeVideoController::class);
    Route::resource('job-listings', Admin\JobListingController::class);
    Route::resource('stats', Admin\StatController::class);
    Route::resource('offices', Admin\OfficeLocationController::class);
    Route::resource('brand-logos', Admin\BrandLogoController::class);
    Route::resource('tags', Admin\TagController::class);
    Route::resource('users', Admin\UserController::class);
    Route::resource('pages', Admin\PageController::class)->only(['index', 'edit', 'update']);

    Route::get('contact-submissions', [Admin\ContactSubmissionController::class, 'index'])->name('contact-submissions.index');
    Route::get('contact-submissions/{id}', [Admin\ContactSubmissionController::class, 'show'])->name('contact-submissions.show');
    Route::patch('contact-submissions/{id}/toggle-read', [Admin\ContactSubmissionController::class, 'toggleRead'])->name('contact-submissions.toggle-read');
    Route::delete('contact-submissions/{id}', [Admin\ContactSubmissionController::class, 'destroy'])->name('contact-submissions.destroy');

    Route::get('settings', [Admin\SiteSettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [Admin\SiteSettingController::class, 'update'])->name('settings.update');

    Route::get('newsletters', [Admin\NewsletterController::class, 'index'])->name('newsletters.index');
    Route::delete('newsletters/{id}', [Admin\NewsletterController::class, 'destroy'])->name('newsletters.destroy');
});

// User
Route::prefix('user')->name('user.')->middleware(['auth'])->group(function () {
    Route::get('dashboard', [User\DashboardController::class, 'index'])->name('dashboard');
});
