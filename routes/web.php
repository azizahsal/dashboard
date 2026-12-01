<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\MachineDetailController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\DailyController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\RoleAccessController;
use App\Http\Controllers\AccessSyncController;
use App\Http\Controllers\ExpenseController;

/*
|--------------------------------------------------------------------------
| Authentication Routes (Public)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Protected Routes (Require Authentication)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // ========== DASHBOARD ==========
    Route::middleware(['check.menu.access:dashboard'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::get('/dashboard/data', [DashboardController::class, 'getData'])->name('dashboard.data');
    });

    // ========== SALES ==========
    Route::middleware(['check.menu.access:sales'])->group(function () {
        Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
        Route::get('/sales/data', [SalesController::class, 'getData'])->name('sales.data');
        Route::get('/sales/classes', [SalesController::class, 'getClasses'])->name('sales.classes');
        Route::get('/sales/categories', [SalesController::class, 'getCategories'])->name('sales.categories');
        Route::get('/sales/categories-by-class', [SalesController::class, 'getCategoriesByClass'])->name('sales.categories-by-class');
    });

    // ========== EXPENSE ==========
    Route::middleware(['check.menu.access:expense'])->group(function () {
        Route::get('/expense', [ExpenseController::class, 'index'])->name('expense.index');
        Route::get('/expense/data', [ExpenseController::class, 'getData'])->name('expense.data');
    });

    // ========== PRODUCTION ==========
    Route::middleware(['check.menu.access:production'])->group(function () {
        Route::get('/production', [ProductionController::class, 'index'])->name('production.index');
        Route::get('/production/data', [ProductionController::class, 'getData'])->name('production.data');
        Route::get('/production/machines', [ProductionController::class, 'getMachines'])->name('production.machines');
        Route::get('/production/types', [ProductionController::class, 'getTypes'])->name('production.types');
        Route::get('/production/factories', [ProductionController::class, 'getFactories'])->name('production.factories');

        // Submenu Machine Detail
        Route::get('/production/machine-detail', [MachineDetailController::class, 'index'])->name('production.machine-detail');
        Route::get('/production/machine-detail/data', [MachineDetailController::class, 'data'])->name('production.machine-detail.data');
    });

    // ========== INVENTORY ==========
    Route::middleware(['check.menu.access:inventory'])->group(function () {
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::get('/inventory/data', [InventoryController::class, 'getData'])->name('inventory.data');
        Route::get('/inventory/types', [InventoryController::class, 'getTypes'])->name('inventory.types');
        Route::get('/inventory/types-by-form', [InventoryController::class, 'getTypesByForm']);
        Route::get('/inventory/forms', [InventoryController::class, 'getForms']);
        Route::get('/inventory/debug-table', [InventoryController::class, 'debugTable']);
        Route::get('/inventory/slocs', [InventoryController::class, 'getSlocs']);
    });

    // ========== DAILY ==========
    Route::middleware(['check.menu.access:daily'])->group(function () {
        Route::get('/daily', [DailyController::class, 'index'])->name('daily.index');
        Route::get('/daily/data', [DailyController::class, 'getData'])->name('daily.data');
        Route::get('/daily/types', [DailyController::class, 'getTypes'])->name('daily.types');
        Route::get('/rmlevel/filters', [DailyController::class, 'getRmLevelFilters'])->name('rmlevel.filters');
        Route::get('/rmlevel/data', [DailyController::class, 'getRmLevelData'])->name('rmlevel.data');
    });

    // ========== IMPORT EXCEL ==========
    Route::middleware(['check.can.upload'])->group(function () {
        Route::get('/import', [ImportController::class, 'index'])->name('import.index');
        Route::post('/import', [ImportController::class, 'import'])->name('import.upload');
        Route::post('/import/all', [ImportController::class, 'importAll'])->name('import.all');
        Route::get('/import/progress', [ImportController::class, 'getProgress'])->name('import.progress');
    });

});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/role-access', [RoleAccessController::class, 'index'])->name('role-access');
    Route::post('/role-access/{id}', [RoleAccessController::class, 'updateAccess'])->name('role-access.update');
    Route::get('/role-access/{id}/get', [RoleAccessController::class, 'getAccess'])->name('role-access.get');

    Route::post('/roles', [RoleAccessController::class, 'storeRole'])->name('admin.role.store');
    Route::delete('/roles/{id}', [RoleAccessController::class, 'deleteRole'])->name('admin.role.delete');

    Route::post('/users', [RoleAccessController::class, 'storeUser'])->name('admin.user.store');
    Route::put('/users/{id}/role', [RoleAccessController::class, 'updateUserRole'])->name('admin.user.update-role');
    Route::put('/users/{id}/password', [RoleAccessController::class, 'resetPassword'])->name('admin.user.reset-password');
    Route::delete('/users/{id}', [RoleAccessController::class, 'deleteUser'])->name('admin.user.delete');
    Route::put('/users/{id}/status', [RoleAccessController::class, 'toggleUserStatus'])->name('admin.user.toggle-status');

});

/*
|--------------------------------------------------------------------------
| Sync Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'check.menu.access:sync'])->prefix('sync')->group(function () {
    Route::get('/test', [AccessSyncController::class, 'testConnection']);
    Route::post('/all', [AccessSyncController::class, 'syncAll']);
    Route::post('/table', [AccessSyncController::class, 'syncTable']);
});