<?php

use App\Http\Controllers\Api\{AuthController,AccountController,MoneyTransferController};
use Illuminate\Support\Facades\Route;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::get('accounts/my_accounts', [AccountController::class, 'index']);
    Route::get('accounts/show/{account}', [AccountController::class, 'show']);
    Route::post('accounts/add', [AccountController::class, 'store']);
    Route::post('accounts/update_balance/{id}', [AccountController::class, 'updateBalance']);

    Route::get('transactions/history/{accountId}',[MoneyTransferController::class, 'history']);
    Route::post('transactions/money_transfer',[MoneyTransferController::class, 'transfer']);
});
