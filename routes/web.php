<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\ListController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect('/login');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    // Redirect /home ke lists
    Route::get('/home', function () {
        return redirect()->route('lists.index');
    });

    // Lists Routes
    Route::get('/lists', [ListController::class, 'index'])->name('lists.index');
    Route::post('/lists', [ListController::class, 'store'])->name('lists.store');
    Route::get('/lists/{id}', [ListController::class, 'show'])->name('lists.show');
    Route::put('/lists/{id}', [ListController::class, 'update'])->name('lists.update');
    Route::delete('/lists/{id}', [ListController::class, 'destroy'])->name('lists.destroy');

    // Tasks Routes (all tasks must belong to a list)
    Route::post('/tasks', [TaskController::class, 'store'])->name('task.store');
    Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('task.update');
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('task.destroy');
    
    // Legacy route for backward compatibility
    Route::get('/task', function () {
        return redirect()->route('lists.index');
    })->name('task');
});