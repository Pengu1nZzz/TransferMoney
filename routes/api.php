<?php

use App\Http\Controllers\Api\V1\TransferMoneyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::prefix('/v1')
    ->namespace('App\Http\Controllers\Api\V1')
    ->name('api.v1.')
    ->middleware('login')
    ->group(function () {
        Route::prefix('/auth')->group(function () {
            Route::post('/deposit', [TransferMoneyController::class, 'deposit'])
                ->name('deposit');
            Route::post('/withdraw', [TransferMoneyController::class, 'withdraw'])
                ->name('withdraw');
            Route::post('/transfer', [TransferMoneyController::class, 'transfer'])
                ->name('transfer');
            Route::get('/balance/{user_id}', [TransferMoneyController::class, 'getBalance'])
                ->name('balance');
            Route::get('/check', function () {
                return response()->json(['message' => 'Authorized']);
            });
        });
    });
