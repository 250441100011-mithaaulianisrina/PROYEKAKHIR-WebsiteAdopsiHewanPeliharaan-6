<?php

use App\Http\Controllers\Api\AnimalApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| RESTful API Routes - AnimalFriends Platform
|--------------------------------------------------------------------------
| Memenuhi kebutuhan integrasi Modul 4 & Modul 7:
| Menyediakan resource API satwa adopsi, kategori, dan metrik publik.
*/

Route::prefix('v1')->group(function () {

    // Katalog & Pencarian Satwa
    Route::get('/animals', [AnimalApiController::class, 'index'])->name('api.animals.index');
    Route::get('/animals/{slug}', [AnimalApiController::class, 'show'])->name('api.animals.show');

    // Master Kategori & Taksonomi
    Route::get('/categories', [AnimalApiController::class, 'categories'])->name('api.categories');

    // Statistik Platform
    Route::get('/statistics', [AnimalApiController::class, 'statistics'])->name('api.statistics');

});
