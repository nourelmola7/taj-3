<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\WorkforceController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\SiteController as AdminSiteController;
use App\Http\Controllers\Admin\ToolController as AdminToolController;
use App\Http\Controllers\Admin\InventoryController as AdminInventoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [AuthController::class, 'showLogin'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.pin'])->group(function () {

    // Site Selection
    Route::get('/sites', [SiteController::class, 'select'])->name('sites.select');
    Route::post('/sites/{site}/choose', [SiteController::class, 'choose'])->name('sites.choose');

    // Routes requiring site selection
    Route::middleware(['site.selected'])->group(function () {

        // Dashboard
        Route::get('/dashboard', [SiteController::class, 'dashboard'])->name('dashboard');

        // Workforce
        Route::get('/workforce', [WorkforceController::class, 'index'])->name('workforce.index');
        Route::post('/workforce', [WorkforceController::class, 'store'])->name('workforce.store');

        // Tools (read-only for managers)
        Route::get('/tools', [ToolController::class, 'index'])->name('tools.index');

        // Transfers
        Route::get('/transfers', [TransferController::class, 'index'])->name('transfers.index');
        Route::get('/transfers/create', [TransferController::class, 'create'])->name('transfers.create');
        Route::post('/transfers', [TransferController::class, 'store'])->name('transfers.store');
        Route::post('/transfers/{transfer}/receive', [TransferController::class, 'receive'])->name('transfers.receive');
    });

    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Users Management
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::post('/users/{user}/reset-pin', [AdminUserController::class, 'resetPin'])->name('users.resetPin');

        // Sites Management
        Route::get('/sites', [AdminSiteController::class, 'index'])->name('sites.index');
        Route::get('/sites/create', [AdminSiteController::class, 'create'])->name('sites.create');
        Route::post('/sites', [AdminSiteController::class, 'store'])->name('sites.store');
        Route::get('/sites/{site}/edit', [AdminSiteController::class, 'edit'])->name('sites.edit');
        Route::put('/sites/{site}', [AdminSiteController::class, 'update'])->name('sites.update');
        Route::delete('/sites/{site}', [AdminSiteController::class, 'destroy'])->name('sites.destroy');

        // Tools Management
        Route::get('/tools', [AdminToolController::class, 'index'])->name('tools.index');
        Route::get('/tools/create', [AdminToolController::class, 'create'])->name('tools.create');
        Route::post('/tools', [AdminToolController::class, 'store'])->name('tools.store');
        Route::get('/tools/{tool}/edit', [AdminToolController::class, 'edit'])->name('tools.edit');
        Route::put('/tools/{tool}', [AdminToolController::class, 'update'])->name('tools.update');
        Route::delete('/tools/{tool}', [AdminToolController::class, 'destroy'])->name('tools.destroy');

        // Inventory Management
        Route::get('/inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
        Route::post('/inventory', [AdminInventoryController::class, 'update'])->name('inventory.update');

        // Reports
        Route::get('/reports/workforce', [AdminDashboardController::class, 'workforceReport'])->name('reports.workforce');
        Route::get('/reports/transfers', [AdminDashboardController::class, 'transfersReport'])->name('reports.transfers');
    });
});
