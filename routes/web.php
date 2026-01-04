<?php

use App\Http\Controllers\Master\MasterController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home.index');
})->name('home');

Route::get('/event', function () {
    return view('pages.event.index');
})->name('event');

Route::get('/ranking', function () {
    return view('pages.ranking.index');
})->name('ranking');

Route::get('/merchandise', function () {
    return view('pages.merchandise.index');
})->name('merchandise');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('role:superadmin')->group(function () {
        // Master Data
        Route::controller(MasterController::class)->name('master.')->group(function () {
            Route::get('/{type}', 'index')->name('index');
            Route::get('/{type}/data', 'datatable')->name('data');
            Route::get('/{type}/{id}/edit', 'edit')->name('edit');
            Route::post('/{type}/add-data', 'newData')->name('add-data');
            Route::put('/{type}/update-data', 'updateData')->name('update-data');
            Route::delete('/{type}/{id}/delete-data', 'deleteData')->name('delete-data');
        });
    });
});

require __DIR__ . '/auth.php';
