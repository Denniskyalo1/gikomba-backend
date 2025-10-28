<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; 
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use App\Http\Controllers\SellerController; 
use App\Http\Controllers\ProductController; 




Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/email/verify/{id}/{hash}', function (Request $request, $id, $hash) {
    $user = User::findOrFail($id);

    if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
        return response()->json([
            'status' => 'error',
            'message' => 'Invalid verification link.'
        ], 403);
    }

    if ($user->hasVerifiedEmail()) {
        return response()->json([
            'status' => 'info',
            'message' => 'Email already verified.'
        ], 200);
    }

    $user->markEmailAsVerified();
    event(new Verified($user));

    return response()->json([
        'status' => 'success',
        'message' => 'Email verified successfully!'
    ], 200);
})->middleware(['signed'])->name('verification.verify');

Route::post('/email/resend', function (Request $request) {
    if ($request->user()->hasVerifiedEmail()) {
        return response()->json([
            'status' => 'info',
            'message' => 'Email already verified.'
        ], 200);
    }

    $request->user()->sendEmailVerificationNotification();

    return response()->json([
        'status' => 'success',
        'message' => 'Verification link sent!'
    ], 200);
})->middleware(['auth:sanctum', 'throttle:6,1'])->name('verification.send');

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/seller', [SellerController::class, 'store']); 
    Route::get('/seller', [SellerController::class, 'show']);   
    Route::get('/sellers', [SellerController::class, 'index']); 

    Route::post('/product', [ProductController::class, 'store']); 
    Route::get('/my-products', [ProductController::class, 'sellerProducts']); 
    Route::delete('/product/{id}', [ProductController::class, 'destroy']); 
    Route::get('/products', [ProductController::class, 'index']);
});

