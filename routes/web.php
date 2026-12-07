<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdvisoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\HouseholdController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ReliefResourceController;
use App\Http\Controllers\ResponderController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return Auth::check()
        ? redirect()->to(EnsureRole::homeFor(Auth::user()))
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------------- ADMIN ----------------
Route::middleware(['auth', EnsureRole::class . ':admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/advisories', [AdvisoryController::class, 'store'])->name('advisories.store');
    Route::delete('/advisories/{advisory}', [AdvisoryController::class, 'destroy'])->name('advisories.destroy');

    Route::get('/map', [MapController::class, 'index'])->name('map.index');
    Route::get('/map/zones/{zone}', [MapController::class, 'show'])->name('map.zone');

        Route::put('/accounts/{account}', [AccountController::class, 'update'])->name('accounts.update');
    Route::delete('/accounts/{account}', [AccountController::class, 'destroy'])->name('accounts.destroy');

    Route::get('/households/{household}/edit', [HouseholdController::class, 'edit'])->name('households.edit');
    Route::put('/households/{household}', [HouseholdController::class, 'update'])->name('households.update');
    Route::delete('/households/{household}', [HouseholdController::class, 'destroy'])->name('households.destroy');

    Route::get('/directory', [DirectoryController::class, 'index'])->name('directory.index');
    Route::post('/directory/households', [DirectoryController::class, 'storeHousehold'])->name('directory.households.store');

    Route::get('/households/{household}', [HouseholdController::class, 'show'])->name('households.show');

    Route::get('/incidents', [IncidentController::class, 'index'])->name('incidents.index');
    Route::post('/incidents/{incident}/resolve', [IncidentController::class, 'resolve'])->name('incidents.resolve');

    Route::get('/responders', [ResponderController::class, 'index'])->name('responders.index');
    Route::post('/responders/{responder}/call', [ResponderController::class, 'call'])->name('responders.call');

    // Account registration (admin creates resident accounts)
    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
    Route::post('/accounts', [AccountController::class, 'store'])->name('accounts.store');

    Route::resource('resources', ReliefResourceController::class)->except('show');

});

// ---------------- RESIDENT PORTAL ----------------
Route::middleware(['auth', EnsureRole::class . ':resident'])->prefix('portal')->name('portal.')->group(function () {
    Route::get('/incidents', [PortalController::class, 'incidents'])->name('incidents');
    Route::post('/incidents', [PortalController::class, 'storeIncident'])->middleware('throttle:10,1')->name('incidents.store');
    Route::get('/responders', [PortalController::class, 'responders'])->name('responders');
    Route::get('/profile', [PortalController::class, 'profile'])->name('profile');
    Route::put('/profile/password', [PortalController::class, 'updatePassword'])->name('profile.password');
});