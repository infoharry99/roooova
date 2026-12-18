<?php

use App\Http\Controllers\Admin\AdminAnalyticsController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// Public Website Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('how-it-works');
Route::get('/solution', [PageController::class, 'solution'])->name('solution');
Route::get('/case-study', [PageController::class, 'caseStudy'])->name('case-study');
Route::get('/benefits', [PageController::class, 'benefits'])->name('benefits');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// SEO, Sitemap & LLM Discovery Routes
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/llms.txt', [SeoController::class, 'llms'])->name('llms.txt');
Route::get('/llms-full.txt', [SeoController::class, 'llmsFull'])->name('llms-full.txt');

// Public Lead & Booking Endpoints
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/slots', [BookingController::class, 'availableSlots'])->name('slots.available');
Route::post('/book-call', [BookingController::class, 'store'])->name('booking.store');
Route::post('/ai-chat', [ChatbotController::class, 'ask'])->name('ai.chat');

// Admin Authentication
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Protected Admin Panel
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/leads', [AdminController::class, 'leads'])->name('leads');
    Route::patch('/leads/{lead}', [AdminController::class, 'updateLead'])->name('leads.update');
    Route::patch('/bookings/{booking}', [AdminController::class, 'updateBooking'])->name('bookings.update');

    Route::get('/slots', [AdminController::class, 'slots'])->name('slots');
    Route::post('/slots', [AdminController::class, 'storeSlot'])->name('slots.store');
    Route::patch('/slots/{slot}/toggle', [AdminController::class, 'toggleSlot'])->name('slots.toggle');
    Route::patch('/slots/{slot}/release', [AdminController::class, 'releaseSlot'])->name('slots.release');
    Route::delete('/slots/{slot}', [AdminController::class, 'destroySlot'])->name('slots.destroy');

    Route::resource('blogs', AdminBlogController::class)->except(['show']);
    Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('analytics');
});

// Shared-hosting migration & seed helper (protected by APP_MIGRATE_KEY)
Route::get('/migrate', function (Request $request) {
    $expectedKey = (string) env('APP_MIGRATE_KEY', 'rova-migrate-2026');
    $providedKey = (string) $request->query('key', '');

    if ($expectedKey === '' || !hash_equals($expectedKey, $providedKey)) {
        abort(403, 'Invalid migration key.');
    }

    Artisan::call('migrate', ['--force' => true]);
    $migrateOutput = Artisan::output();

    $seedOutput = null;
    if ($request->boolean('seed', true)) {
        Artisan::call('db:seed', ['--force' => true]);
        $seedOutput = Artisan::output();
    }

    return response()->json([
        'ok' => true,
        'migrate' => trim($migrateOutput),
        'seed' => $seedOutput ? trim($seedOutput) : null,
    ]);
})->withoutMiddleware([
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
    \App\Http\Middleware\CaptureVisitorSession::class,
])->name('system.migrate');
