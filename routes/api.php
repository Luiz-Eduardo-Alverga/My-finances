<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\GroupUserController;
use App\Http\Controllers\Reports\UserExpensesController;
use App\Http\Controllers\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('users', UserController::class);
Route::apiResource('groups', GroupController::class);
Route::apiResource('group_users', GroupUserController::class);
Route::apiResource('categories', CategoryController::class);
Route::apiResource('accounts', AccountController::class);
Route::apiResource('expenses', ExpenseController::class);

Route::prefix('reports')->group(function () {
    Route::get("/expenses/{groupId}", [UserExpensesController::class,"getUserExpenses" ]);
});
