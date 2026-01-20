<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\ProfilDesaController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/profil-desa', [ProfilDesaController::class, 'index'])
        ->name('profil-desa.index');

    Route::get('/profil-desa/edit', [ProfilDesaController::class, 'edit'])
        ->name('profil-desa.edit');

    Route::put('/profil-desa', [ProfilDesaController::class, 'update'])
        ->name('profil-desa.update');
});
