<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TodolistController;
use App\Http\Controllers\TaskController;

Route::get('/', fn() => redirect('/login'));

Route::get('/login',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'login']);
Route::get('/register',[AuthController::class,'showRegister']);
Route::post('/register',[AuthController::class,'register']);
Route::post('/logout',[AuthController::class,'logout']);

Route::middleware('auth')->group(function () {

    // Todolist
    Route::get('/todolists',[TodolistController::class,'index']);
    Route::get('/todolists/create',[TodolistController::class,'create']);
    Route::post('/todolists',[TodolistController::class,'store']);
    Route::get('/todolists/{todolist}',[TodolistController::class,'show']);
    Route::get('/todolists/{todolist}/edit',[TodolistController::class,'edit']);
    Route::put('/todolists/{todolist}',[TodolistController::class,'update']);
    Route::delete('/todolists/{todolist}',[TodolistController::class,'destroy']);

    // Task
    Route::post('/todolists/{todolist}/tasks',[TaskController::class,'store']);
    Route::get('/tasks/{task}/edit',[TaskController::class,'edit']);
    Route::put('/tasks/{task}',[TaskController::class,'update']);
    Route::delete('/tasks/{task}',[TaskController::class,'destroy']);
    Route::put('/tasks/{task}/toggle',[TaskController::class,'toggle']);
});
