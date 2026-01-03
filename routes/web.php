<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::resource('tasks', TaskController::class);

// extra route for mark complete (not part of default resource)
Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete']);
