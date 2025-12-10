<?php

use App\Http\Controllers\StudentsController;

Route::get('/', [StudentsController::class, 'index'])->name('students.index');
Route::get('/create', [StudentsController::class, 'create'])->name('students.create');
Route::post('/store', [StudentsController::class, 'store'])->name('students.store');
Route::get('/edit/{id}', [StudentsController::class, 'edit'])->name('students.edit');
Route::put('/update/{id}', [StudentsController::class, 'update'])->name('students.update');
Route::delete('/delete/{id}', [StudentsController::class, 'destroy'])->name('students.destroy');
Route::patch('/students/{id}', [StudentsController::class, 'updatePart'])->name('students.updatePart');


