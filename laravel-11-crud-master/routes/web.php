<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\AccessCrudController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\RoleMiddleware;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', RoleMiddleware::class.':admin'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('products', ProductController::class);
});

Route::middleware(['auth', RoleMiddleware::class.':beheerder'])->prefix('beheer')->name('beheer.')->group(function () {
    Route::get('/permissions/create', [AccessCrudController::class, 'create'])->defaults('type', 'permissions')->name('access.permissions.create');
    Route::get('/roles/create', [AccessCrudController::class, 'create'])->defaults('type', 'roles')->name('access.roles.create');
    Route::post('/permissions', [AccessCrudController::class, 'store'])->defaults('type', 'permissions')->name('access.permissions.store');
    Route::post('/roles', [AccessCrudController::class, 'store'])->defaults('type', 'roles')->name('access.roles.store');
    Route::get('/{type}', [AccessCrudController::class, 'index'])->whereIn('type', ['permissions', 'roles'])->name('access.index');
    Route::post('/{type}', [AccessCrudController::class, 'store'])->whereIn('type', ['permissions', 'roles'])->name('access.store');
    Route::get('/{type}/{id}/edit', [AccessCrudController::class, 'edit'])->whereIn('type', ['permissions', 'roles'])->whereNumber('id')->name('access.edit');
    Route::get('/{type}/{id}', [AccessCrudController::class, 'show'])->whereIn('type', ['permissions', 'roles'])->whereNumber('id')->name('access.show');
    Route::put('/{type}/{id}', [AccessCrudController::class, 'update'])->whereIn('type', ['permissions', 'roles'])->whereNumber('id')->name('access.update');
    Route::delete('/{type}/{id}', [AccessCrudController::class, 'destroy'])->whereIn('type', ['permissions', 'roles'])->whereNumber('id')->name('access.destroy');
    Route::get('/{type}/create', [ManagementController::class, 'create'])->whereIn('type', ['role-permissions', 'user-roles'])->name('create');
    Route::get('/role-permissions', [ManagementController::class, 'rolePermissions'])->name('role-permissions');
    Route::get('/user-roles', [ManagementController::class, 'userRoles'])->name('user-roles');
    Route::post('/{type}', [ManagementController::class, 'store'])->whereIn('type', ['role-permissions', 'user-roles'])->name('store');
    Route::delete('/{type}', [ManagementController::class, 'destroy'])->whereIn('type', ['role-permissions', 'user-roles'])->name('destroy');
});

require __DIR__.'/auth.php';
