<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\LowerthirdController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Email Verification routes
Route::post('/email/verify', [AuthController::class, 'verifyEmail']);
Route::post('/email/resend', [AuthController::class, 'resendVerificationEmail']);

// Password Reset routes
Route::post('/password/email', [PasswordResetController::class, 'sendResetLinkEmail']);
Route::post('/password/reset', [PasswordResetController::class, 'reset']);
Route::post('/password/verify-token', [PasswordResetController::class, 'verifyToken']);

// Google OAuth routes
Route::prefix('auth/google')->group(function () {
    Route::get('/redirect', [SocialAuthController::class, 'redirectToGoogle']);
    Route::get('/callback', [SocialAuthController::class, 'handleGoogleCallback']);
    Route::post('/token', [SocialAuthController::class, 'handleGoogleToken']);
});

// Health check route for monitoring
Route::get('/health-check', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now(),
        'app_name' => config('app.name'),
        'environment' => config('app.env'),
        'url' => config('app.url'),
        'nightwatch_enabled' => config('nightwatch.enabled', false)
    ]);
});

// Protected routes (using JWT auth middleware)
Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'getProfile']);
    Route::put('/profile', [ProfileController::class, 'updateProfile']);
    Route::post('/profile/upload-image', [ProfileController::class, 'uploadProfileImage']);
    Route::delete('/profile/delete-image', [ProfileController::class, 'deleteProfileImage']);
    
    // User route for getting authenticated user details
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Brand CRUD routes
    Route::apiResource('brands', BrandController::class);
    
    // Folder CRUD routes
    Route::apiResource('folders', FolderController::class);
    
    // Lowerthird CRUD routes
    Route::apiResource('lowerthirds', LowerthirdController::class);
    
    // Design CRUD routes
    Route::apiResource('designs', DesignController::class);
});

// Additional folder routes
Route::middleware('auth:api')->get('/folders-paginated', [FolderController::class, 'paginated']);

// Additional design routes
Route::middleware('auth:api')->group(function () {
    Route::get('/folders/{folderId}/designs-paginated', [DesignController::class, 'paginated']);
    Route::get('/folders/{folderId}/designs', [DesignController::class, 'index']);
    Route::post('/designs', [DesignController::class, 'store']);
    Route::get('/designs/{id}', [DesignController::class, 'show']);
    Route::put('/designs/{id}', [DesignController::class, 'update']);
    Route::patch('/designs/{id}', [DesignController::class, 'update']);
    Route::delete('/designs/{id}', [DesignController::class, 'destroy']);
});