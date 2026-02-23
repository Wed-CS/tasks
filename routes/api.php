<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('register', [UserController::class,'register']);
Route::post('login', [UserController::class,'login']);
Route::post('logout', [UserController::class,'logout'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function(){

    Route::apiResource('tasks', TaskController::class);

    Route::prefix('profile')->group(function(){
        Route::post('', [ProfileController::class,'store']);
        Route::get('/{id}', [ProfileController::class,'show']);
    });

    Route::prefix('user')->group(function(){
        Route::get('/{id}/profile', [UserController::class,'getProfile']);
        Route::get('/{id}/tasks', [UserController::class,'getUserTasks']);
    });

    Route::get('task/all', [TaskController::class,'getAllTasks'])->middleware('CheckUser');

    Route::get('task/{id}/user', [TaskController::class,'getTaskUser']);

    Route::post('tasks/{taskId}/categories', [TaskController::class,'addCategoriesToTask']);
    Route::get('tasks/{taskId}/categories', [TaskController::class,'getTaskCategories']);
    Route::get('categories/{categoryId}/tasks', [TaskController::class,'getCategoryTasks']);
});