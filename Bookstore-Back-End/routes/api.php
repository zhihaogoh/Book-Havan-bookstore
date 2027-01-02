<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ImageBookController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\userController;
use App\Http\Controllers\WishlistController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//free register for user
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/register', [userController::class, 'Register']);
Route::post('/login', [userController::class, 'Login']);

//public all display
Route::get('books', [BookController::class, 'index']);
Route::post('author', [AuthorController::class, 'store']);
Route::get('books/{id}', [BookController::class, 'show']);
Route::get('books/{book}/image', [ImageBookController::class, 'index']);

//User site
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', [userController::class, 'getUser']);
    Route::post('/logout', [userController::class, 'Logout']);
    Route::put('/user/profile', [userController::class, 'update']);
    Route::put('/user/password', [userController::class, 'updatePassword']);
    Route::get('/address', [AddressController::class, 'index']);
    Route::post('/address', [AddressController::class, 'store']);
    Route::delete('/address/{id}', [AddressController::class, 'destroy']);
    Route::put('/address/{id}', [AddressController::class, 'update']);


    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'store']);
    Route::delete('/cart/{id}', [CartController::class, 'destroy']);
    Route::delete('/cart', [CartController::class, 'clear']);
    Route::post('/cart/{id}', [CartController::class, 'update']);

    Route::get('/wishlist', [WishlistController::class, 'index']);
    Route::post('/wishlist', [WishlistController::class, 'store']);
    Route::delete('/wishlist/{id}', [WishlistController::class, 'clear']);

    Route::get('/order-item', [OrderController::class, 'items']);
    Route::post('/order-item', [OrderController::class, 'storeItems']);
    Route::delete('/order-item/{id}', [OrderController::class, 'destroyItem']);
    Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::post('/orders', [OrderController::class, 'store']);
});


//Admin Site

Route::post('/admin_login', [AdminController::class, "Login"]);
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    // Admin routes
    Route::get('/admin', [AdminController::class, 'getAdmin']);
    Route::post('/edit_admin', [AdminController::class, 'update']);
    Route::post('/edit_admin_password', [AdminController::class, "updatePassword"]);
    Route::post('/admin_logout', [AdminController::class, "Logout"]);

    // for super admin routes
    Route::get('/admin/{id}', [AdminController::class, 'show']);
    Route::post('/admin', [AdminController::class, 'Register']);
    Route::get('/admins', [AdminController::class, 'index']);
    Route::delete('/admin/{id}', [AdminController::class, 'destroy']);
    Route::post('/admin/{id}', [AdminController::class, 'updateMemberAdmin']);

    //for user section
    Route::get('/users', [userController::class, 'index']);
    Route::get('/users/{id}', [userController::class, 'show']);
    Route::get('/addresses', [AddressController::class, 'admin_index']);

    Route::get('/orderall', [OrderController::class, 'all']);
    Route::put('/author/{id}', [AuthorController::class, 'update']);
    Route::delete('/author/{id}', [AuthorController::class, 'destroy']);




    Route::get('/categories', [CategoriesController::class, 'index']);
    Route::get('/categories/{id}', [CategoriesController::class, 'show']);
    Route::post('/categories', [CategoriesController::class, 'store']);
    Route::put('/categories/{id}', [CategoriesController::class, 'update']);
    Route::delete('/categories/{id}', [CategoriesController::class, 'destroy']);

    Route::get('/books/search', [BookController::class, 'search']);
    Route::post('/books', [BookController::class, 'store']);
    Route::put('/books/{id}', [BookController::class, 'update']);
    Route::delete('/books/{id}', [BookController::class, 'destroy']);
    Route::post('/books/{book}/image', [ImageBookController::class, 'store']);
    Route::delete('/books/{book}/image/{id}', [ImageBookController::class, 'destroy']);
});
