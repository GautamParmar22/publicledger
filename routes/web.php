<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CompetitorController;
use App\Http\Controllers\SettingsController;
use App\Livewire\AlertSettings;
use App\Livewire\BillingManager;
use App\Livewire\Dashboard;
use App\Livewire\PersonCompare;
use App\Livewire\PersonList;
use App\Livewire\PersonShow;
use App\Livewire\SourceManager;
use Illuminate\Support\Facades\Route;

// GP - 21-08-2026 code comment - Political data intelligence routing map

// Marketing
Route::get('/', function () {
    return view('welcome');
});

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:10,1');
    
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Scoped SaaS Application Area
Route::middleware(['auth', \App\Http\Middleware\ScopeWorkspace::class])->group(function () {
    // Dashboard
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    
    // People / Politicians CRUD
    Route::get('/people', PersonList::class)->name('people.index');
    Route::get('/people/{id}', PersonShow::class)->name('people.show');
    
    // Comparisons
    Route::get('/compare', PersonCompare::class)->name('compare.index');
    
    // Dedicated Portfolio & Investment Analytics
    Route::get('/portfolio', \App\Livewire\PortfolioManager::class)->name('portfolio.index');
    
    // Sources / Imports Crawler Manager
    Route::get('/sources', SourceManager::class)->name('sources.index');
    
    // Alerts connected channels & webhook registers
    Route::get('/alerts', AlertSettings::class)->name('alerts.index');
    
    // Settings profile
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/settings/workspace', [SettingsController::class, 'updateWorkspace'])->name('settings.workspace');
    
    // Billing meters and subscriptions switcher
    Route::get('/billing', BillingManager::class)->name('billing.index');
});
