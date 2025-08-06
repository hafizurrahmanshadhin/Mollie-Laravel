<?php

use App\Http\Controllers\API\Auth\LoginController;
use App\Http\Controllers\API\Auth\LogoutController;
use App\Http\Controllers\API\Auth\ProfileController;
use App\Http\Controllers\API\Auth\RegisterController;
use App\Http\Controllers\API\Auth\ResetPasswordController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\CategoryTypeController;
use App\Http\Controllers\API\FavouriteController;
use App\Http\Controllers\API\PersonalQuoteController;
use App\Http\Controllers\API\QuoteController;
use App\Http\Controllers\API\ReminderController;
use App\Http\Controllers\API\RevenueCatWebhookController;
use App\Http\Controllers\API\ThemeController;
use App\Http\Controllers\FirebaseTokenController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

//Guest Routes
Route::middleware(['guest:api'])->group(function () {
    //! Auth Routes
    Route::post('/register', [RegisterController::class, 'register']);
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/forget-password',[ResetPasswordController::class,'forgotPassword']);
    Route::post('/verify-otp', [ResetPasswordController::class, 'verifyOTP']);
    Route::post('/reset-password', [ResetPasswordController::class, 'resetPassword']);

//    Route::post('/resend-email-verification-otp', [RegisterController::class, 'resendOTPEmailVerification']);
//    Route::post('/verify-email', [RegisterController::class, 'verifyEmail']);
});


//Authenticated Routes
Route::middleware('auth:api')->group(function () {
    Route::get('/refresh-token', [LoginController::class, 'refreshToken']);
    Route::post('/logout', [LogoutController::class, 'logout']);
});

Route::middleware(['auth:api'])->group(function () {
    //verified routes
    Route::post('/profile/delete', [ProfileController::class, 'destroy']);
    Route::get('/profile/details', [ProfileController::class, 'details']);
    Route::post('/profile/update', [ProfileController::class, 'update']);


    Route::apiResource('/reminder',ReminderController::class);
    Route::post('/reminder/status/{id}',[ReminderController::class,'status']);

    //category
    Route::get('/category',[CategoryController::class,'index']);
    Route::get('/category/{id}',[CategoryController::class,'show']);
    //category type routes
    Route::get('/category-type',[CategoryTypeController::class,'index']);
    Route::get('/category-type/{id}',[CategoryTypeController::class,'show']);
    //quote
    Route::get('/quote',[QuoteController::class,'index']);
    Route::get('/quote/{id}',[QuoteController::class,'show']);

    //favourite routes
    Route::get('/favourite/quote',[FavouriteController::class,'index']);
    Route::post('/favourite/quote',[FavouriteController::class,'store']);
    Route::post('/favourite/quote/remove',[FavouriteController::class,'remove']);


    Route::get('/theme',[ThemeController::class,'index']);
    Route::get('/theme/{id}',[ThemeController::class,'show']);

    Route::apiResource('/personal-quote',PersonalQuoteController::class);
});
//! Notification Routes
Route::get('/notifications', [NotificationController::class, 'getNotifications']);

//! Token
Route::post('/firebase/token/store', [FirebaseTokenController::class, 'store']);
Route::post('/firebase/token/get', [FirebaseTokenController::class, 'getToken']);
Route::post('/firebase/token/delete', [FirebaseTokenController::class, 'deleteToken']);


//webhook
Route::post('/revenue-cat/webhook', [RevenueCatWebhookController::class, 'handle']);
