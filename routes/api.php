<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Users
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{id}', [UserController::class, 'show']);
Route::get('/users/{id}/subscriptions', [UserController::class, 'subscriptionHistory']);

// Subscriptions
Route::get('/subscriptions', [SubscriptionController::class, 'index']);
Route::post('/subscriptions/purchase', [PaymentController::class, 'purchase']);

// Dashboard
Route::get('/dashboard/{user_id}', [DashboardController::class, 'show']);
