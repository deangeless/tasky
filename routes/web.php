<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;


Route::get('/', [TaskController::class, 'index']);

//CRUD
Route::post('/tasks', [TaskController::class, 'store']);
Route::get('/tasks/create', [TaskController::class, 'create']);
Route::get('/tasks/{task}/edit', [TaskController::class, 'edit']);
Route::put('/tasks/{task}', [TaskController::class, 'update']);
Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);

//No se hace uso de Routes:resource por cuestiones de aprendizaje


