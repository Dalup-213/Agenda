<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    redirect()->route('groups.index');
});
Route::get('/groups', [GroupController::class, 'index'])->name('groups.index');
Route::get('/groups/create', [GroupController::class, 'create'])->name('groups.create');
Route::post('/groups/store', [GroupController::class, 'store'])->name('groups.store');
Route::get('/groups/edit/{id}', [GroupController::class, 'edit'])->name('groups.edit');
Route::put('/groups/update/{id}', [GroupController::class, 'update'])->name('groups.update');
Route::delete('groups/delete/{id}', [GroupController::class, 'delete'])->name('groups.delete');

Route::get('/contacts', [ContactController::class, 'index'])-> name('contacts.index');
Route::get('/contacts/create', [ContactController::class,'create'])->name('contacts.create');
Route::post('/contacts/store', [ContactController::class,'store'])->name('contacts.store');
Route::get('/contacts/edit/{id}', [ContactController::class,'edit'])->name('contacts.edit');
Route::put('/contacts/update/{id}', [ContactController::class,'update'])->name('contacts.update');
Route::delete('/contacts/delete/{id}', [ContactController::class,'delete'])->name('contacts.delete');

Route::get('/contacts/{id}', [ContactController::class, 'show'])-> name('contacts.show');