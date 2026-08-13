<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Site;
use Illuminate\Support\Facades\Route;

Route::get('/', Site\HomeController::class)->name('home');
Route::get('/a-propos', Site\AboutController::class)->name('about');
Route::get('/services', [Site\ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [Site\ServiceController::class, 'show'])->name('services.show');
Route::get('/realisations', [Site\ProjectController::class, 'index'])->name('realisations.index');
Route::get('/realisations/{slug}', [Site\ProjectController::class, 'show'])->name('realisations.show');
Route::get('/articles', [Site\ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{slug}', [Site\ArticleController::class, 'show'])->name('articles.show');
Route::get('/contact', [Site\ContactController::class, 'show'])->name('contact');
Route::post('/contact', [Site\ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');
Route::get('/devis', [Site\QuoteController::class, 'show'])->name('devis');
Route::post('/devis', [Site\QuoteController::class, 'store'])
    ->middleware('throttle:quote')
    ->name('devis.store');
Route::post('/commander', [Site\QuoteController::class, 'store'])
    ->middleware('throttle:quote')
    ->name('commande.store');

Route::get('/robots.txt', [Site\SeoController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [Site\SeoController::class, 'sitemap'])->name('sitemap');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'create'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'store'])
            ->middleware('throttle:login')
            ->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'destroy'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::resource('projects', Admin\ProjectController::class)->except('show');
        Route::resource('services', Admin\ServiceController::class)->except('show');
        Route::resource('articles', Admin\ArticleController::class)->except('show');
        Route::resource('partners', Admin\PartnerController::class)->except('show');
        Route::resource('testimonials', Admin\TestimonialController::class)->except('show');

        Route::get('categories', [Admin\CategoryController::class, 'index'])->name('categories.index');
        Route::post('categories', [Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::put('categories/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('technologies', [Admin\TechnologyController::class, 'index'])->name('technologies.index');
        Route::post('technologies', [Admin\TechnologyController::class, 'store'])->name('technologies.store');
        Route::put('technologies/{technology}', [Admin\TechnologyController::class, 'update'])->name('technologies.update');
        Route::delete('technologies/{technology}', [Admin\TechnologyController::class, 'destroy'])->name('technologies.destroy');

        Route::get('media', [Admin\MediaController::class, 'index'])->name('media.index');
        Route::get('media/json', [Admin\MediaController::class, 'json'])->name('media.json');
        Route::post('media', [Admin\MediaController::class, 'store'])
            ->middleware('throttle:uploads')
            ->name('media.store');
        Route::delete('media/{medium}', [Admin\MediaController::class, 'destroy'])->name('media.destroy');

        Route::get('messages', [Admin\MessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{message}', [Admin\MessageController::class, 'show'])->name('messages.show');
        Route::put('messages/{message}', [Admin\MessageController::class, 'update'])->name('messages.update');
        Route::delete('messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('quotes', [Admin\QuoteController::class, 'index'])->name('quotes.index');
        Route::get('quotes/{quote}', [Admin\QuoteController::class, 'show'])->name('quotes.show');
        Route::put('quotes/{quote}', [Admin\QuoteController::class, 'update'])->name('quotes.update');
        Route::delete('quotes/{quote}', [Admin\QuoteController::class, 'destroy'])->name('quotes.destroy');

        Route::get('activity', [Admin\ActivityController::class, 'index'])->name('activity.index');

        Route::get('account', [Admin\AccountController::class, 'edit'])->name('account.edit');
        Route::put('account/password', [Admin\AccountController::class, 'updatePassword'])->name('account.password');
        Route::post('account/sessions', [Admin\AccountController::class, 'destroyOtherSessions'])->name('account.sessions');

        Route::middleware('settings')->group(function () {
            Route::get('settings', [Admin\SettingsController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [Admin\SettingsController::class, 'update'])->name('settings.update');
        });
    });
});
