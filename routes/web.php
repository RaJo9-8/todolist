<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TasksController;

Route::get('/test-recurring', function () {
    Artisan::call('tasks:generate-recurring');
    return 'Recurring tasks generated: ' . Artisan::output();
});

Route::get('/tasks', [TasksController::class, 'index'])->name('tasks.index');
Route::get('/tasks/tambah', [TasksController::class, 'tambah'])->name('tasks.tambah');
Route::post('/tasks', [TasksController::class, 'store'])->name('tasks.store');
Route::get('/tasks/{task}/edit', [TasksController::class, 'edit'])->name('tasks.edit');
Route::put('/tasks/{task}', [TasksController::class, 'update'])->name('tasks.update');
Route::patch('/tasks/{task}/complete', [TasksController::class, 'complete'])->name('tasks.complete');
Route::delete('/tasks/{task}', [TasksController::class, 'destroy'])->name('tasks.destroy');
Route::get('/tasks/completed', [TasksController::class, 'completed'])->name('tasks.completed');
