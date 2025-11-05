<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DbCreateController;
use App\Http\Controllers\DbManagerController;
Route::get('/dbcreate', [DbCreateController::class, 'index'])->name('dbcreate.index');
Route::post('/dbcreate', [DbCreateController::class, 'store'])->name('dbcreate.store');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dbmanager', [DbManagerController::class, 'index'])->name('dbmanager.index');
Route::post('/dbmanager', [DbManagerController::class, 'createDatabase'])->name('dbmanager.create');
Route::delete('/dbmanager/{dbName}', [DbManagerController::class, 'deleteDatabase'])->name('dbmanager.delete');
