<?php

use App\Http\Controllers\Api\V1\ArticleController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CatalogController;
use App\Http\Controllers\Api\V1\SellerProductController;
use App\Http\Controllers\Api\V1\ShopController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('health', fn () => response()->json([
        'success' => true,
        'application' => 'GabaCloud API',
        'version' => '1.0.0',
    ]));

    Route::get('languages', [CatalogController::class, 'languages']);
    Route::get('categories', [CatalogController::class, 'categories']);
    Route::get('products', [CatalogController::class, 'products']);
    Route::get('products/{slug}', [CatalogController::class, 'product']);
    Route::get('shops/{slug}', [CatalogController::class, 'shop']);

    Route::get('articles', [ArticleController::class, 'index']);
    Route::get('articles/{slug}', [ArticleController::class, 'show'])->name('api.article');
    Route::post('articles/{slug}/view', [ArticleController::class, 'view'])->middleware('throttle:reading');
    Route::post('articles/{slug}/summary', [ArticleController::class, 'summary'])->middleware('throttle:summary');
    Route::get('pages/{slug}', [ArticleController::class, 'page'])->name('api.page');

    Route::middleware('throttle:auth')->group(function () {
        Route::post('auth/register', [AuthController::class, 'register']);
        Route::post('auth/login', [AuthController::class, 'login']);
    });

    Route::middleware(['auth:sanctum', 'active'])->group(function () {
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::post('auth/logout', [AuthController::class, 'logout']);

        Route::get('shop', [ShopController::class, 'show']);
        Route::post('shop', [ShopController::class, 'store']);
        Route::patch('shop', [ShopController::class, 'update']);

        Route::get('seller/products', [SellerProductController::class, 'index']);
        Route::post('seller/products', [SellerProductController::class, 'store']);
        Route::get('seller/products/{product}', [SellerProductController::class, 'show']);
        // POST, not PATCH: PHP only reads file uploads from POST requests.
        Route::post('seller/products/{product}', [SellerProductController::class, 'update']);
        Route::post('seller/products/{product}/submit', [SellerProductController::class, 'submit']);
    });
});
