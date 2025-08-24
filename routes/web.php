<?php

use Illuminate\Support\Facades\Route;
Use App\Http\Controllers\CrudController;

Route::get('/', function () {
    return view('welcome');
});

 Route::get('/', [CrudController::class, 'index'])->name('crud.index');
 Route::get('/create', [CrudController::class, 'create'])->name('crud.create');
 Route::post('/store', [CrudController::class, 'store'])->name('crud.store');
 Route::delete('/destroy/{id}', [CrudController::class, 'destroy'])->name('crud.destroy');
 Route::get('/edit/{id}', [CrudController::class, 'edit'])->name('crud.edit');
 Route::get('/crud/show/{id}', [CrudController::class, 'show'])->name('crud.show');


