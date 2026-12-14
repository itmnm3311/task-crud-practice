<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/hello', function () {
    return response()->json(['message' => 'Hello, API!']);
});

Route::apiResource('tasks', TaskController::class);


