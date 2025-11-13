<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\TransactionController;

// ========================================
// PUBLIC ROUTES (NO AUTH)
// ========================================

 #CATEGORY ROUTES
Route::prefix('categories')->name('categories.')->group(function () {
    Route::get('/', [CategoryController::class, 'showAllCategories'])->name('list');
    Route::get('/create', [CategoryController::class, 'showAddCategoryForm'])->name('create');
    Route::post('/store', [CategoryController::class, 'saveNewCategory'])->name('store');
    Route::get('/{id}/edit', [CategoryController::class, 'showEditCategoryForm'])->name('edit');
    Route::post('/{id}/update', [CategoryController::class, 'updateCategoryDetails'])->name('update');
    Route::post('/{id}/delete', [CategoryController::class, 'removeCategory'])->name('delete');
});


 #MATERIAL ROUTES
Route::prefix('materials')->name('materials.')->group(function () {
    Route::get('/', [MaterialController::class, 'showAllMaterials'])->name('list');
    Route::get('/create', [MaterialController::class, 'showAddMaterialForm'])->name('create');
    Route::post('/store', [MaterialController::class, 'saveNewMaterial'])->name('store');
    Route::get('/{id}/edit', [MaterialController::class, 'showEditMaterialForm'])->name('edit');
    Route::post('/{id}/update', [MaterialController::class, 'updateMaterialDetails'])->name('update');
    Route::post('/{id}/delete', [MaterialController::class, 'removeMaterial'])->name('delete');
    Route::get('/{id}/restore', [MaterialController::class, 'restoreDeletedMaterial'])->name('restore');
    Route::get('/{id}/balance', [MaterialController::class, 'getBalance'])->name('balance');
});

#TRANSACTION ROUTES
Route::prefix('transactions')->name('transactions.')->group(function () {
    Route::get('/create', [TransactionController::class, 'showTransactionForm'])->name('create');
    Route::post('/store', [TransactionController::class, 'saveNewTransaction'])->name('store');
});


#AJAX API ROUTES
Route::get('/api/materials/by-category/{categoryId}', [MaterialController::class, 'getMaterialsByCategory'])->name('api.materials.by-category');


# HOME / DASHBOARD
Route::get('/', fn() => redirect()->route('materials.list'))->name('home');