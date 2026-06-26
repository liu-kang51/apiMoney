<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TargetController;
use App\Http\Controllers\TransactionsController;

Route::GET('/targets', [TargetController::class, 'index']);
Route::post('/targets', [TargetController::class, 'store']);
Route::put('/targets/{id}', [TargetController::class, 'update']);
Route::delete('/targets/{id}', [TargetController::class, 'destroy']);

Route::GET('/transactions', [TransactionsController::class, 'index']); 
Route::POST('/transactions', [TransactionsController::class, 'store']);
