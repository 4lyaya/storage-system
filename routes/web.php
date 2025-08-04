<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Super Admin Controllers
use App\Http\Controllers\SuperAdmin\InventoryController as SuperAdminInventoryController;
use App\Http\Controllers\SuperAdmin\ItemController as SuperAdminItemController;
use App\Http\Controllers\SuperAdmin\LocationController as SuperAdminLocationController;
use App\Http\Controllers\SuperAdmin\CategoryController as SuperAdminCategoryController;

// Admin Controllers
use App\Http\Controllers\Admin\InventoryController as AdminInventoryController;
use App\Http\Controllers\Admin\ItemController as AdminItemController;

// User Controllers
use App\Http\Controllers\User\InventoryController as UserInventoryController;
use App\Http\Controllers\User\ItemController as UserItemController;

// Authentication Routes
Route::controller(AuthController::class)->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/', 'showLoginForm')->name('login');
        Route::post('/login', 'login');
        Route::get('/register', 'showRegistrationForm')->name('register');
        Route::post('/register', 'register');
    });
    Route::post('/logout', 'logout')->middleware('auth')->name('logout');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {

    // Super Admin Routes
    Route::middleware('role:super_admin')->prefix('super-admin')->name('super-admin.')->group(function () {
        Route::get('/', [SuperAdminInventoryController::class, 'index'])->name('dashboard');
        Route::resource('items', SuperAdminItemController::class);
        Route::resource('locations', SuperAdminLocationController::class);
        Route::resource('categories', SuperAdminCategoryController::class);
    });

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminInventoryController::class, 'index'])->name('dashboard');
        Route::resource('items', AdminItemController::class)->except(['destroy']);
    });

    // User Routes
    Route::middleware('role:user')->prefix('user')->name('user.')->group(function () {
        Route::get('/', [UserInventoryController::class, 'index'])->name('dashboard');
        Route::resource('items', UserItemController::class)->only(['show']);
    });
});

// Route::get('/', function () {
//     return view('user.inventory.index');
// });

// Route::get('/', [AdminInventory::class, 'index'])->name('dashboard');
