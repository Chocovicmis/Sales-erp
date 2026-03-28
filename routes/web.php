<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalesDashboardController;
use App\Http\Controllers\SalesLeadController;
use App\Http\Controllers\LeadFollowupController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\UserManagementController;
Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware(['auth'])->group(function () {

    // Main Dashboard + Visiting Card OCR
    Route::get('/dashboard', [CardController::class, 'dashboard'])->name('dashboard');
    Route::get('/ocr-form', [CardController::class, 'index'])->name('ocr.form');
    Route::post('/upload', [CardController::class, 'upload'])->name('card.upload');
    Route::post('/save-card', [CardController::class, 'store'])->name('card.store');
    Route::get('/cards', [CardController::class, 'list'])->name('cards.list');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin
    Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserManagementController::class, 'create'])->name('users.create');
    Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');

    Route::get('/masters', [MasterController::class, 'index'])->name('masters.index');
    Route::post('/masters', [MasterController::class, 'store'])->name('masters.store');
    Route::delete('/masters/{master}', [MasterController::class, 'destroy'])->name('masters.destroy');

    Route::get('/roles', function () {
        return view('admin.roles.index');
    })->name('roles.index');
});

    // Sales CRM
    Route::middleware(['auth'])->group(function () {

    Route::middleware(['role:super_admin,admin,ocr_user'])->group(function () {
        Route::get('/dashboard', [CardController::class, 'dashboard'])->name('dashboard');
        Route::get('/ocr-form', [CardController::class, 'index'])->name('ocr.form');
        Route::post('/upload', [CardController::class, 'upload'])->name('card.upload');
        Route::post('/save-card', [CardController::class, 'store'])->name('card.store');
        Route::get('/cards', [CardController::class, 'list'])->name('cards.list');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')->name('admin.')->middleware(['role:super_admin,admin'])->group(function () {
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserManagementController::class, 'create'])->name('users.create');
    Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');

    Route::get('/masters', [MasterController::class, 'index'])->name('masters.index');
    Route::post('/masters', [MasterController::class, 'store'])->name('masters.store');
    Route::delete('/masters/{master}', [MasterController::class, 'destroy'])->name('masters.destroy');

    Route::get('/roles', function () {
        return view('admin.roles.index');
    })->name('roles.index');
});

    Route::prefix('sales')->name('sales.')->group(function () {
        Route::get('/dashboard', [SalesDashboardController::class, 'index'])->name('dashboard');
        Route::get('/leads', [SalesLeadController::class, 'index'])->name('leads.index');
        Route::get('/leads/create', [SalesLeadController::class, 'create'])->name('leads.create');
        Route::post('/leads', [SalesLeadController::class, 'store'])->name('leads.store');
        Route::get('/leads/{lead}', [SalesLeadController::class, 'show'])->name('leads.show');
        Route::get('/followups', [LeadFollowupController::class, 'index'])->name('followups.index');
        Route::post('/leads/{lead}/followups', [LeadFollowupController::class, 'store'])->name('followups.store');
        Route::get('/pipeline', [SalesLeadController::class, 'pipeline'])->name('pipeline');
    });

});

});

require __DIR__.'/auth.php';