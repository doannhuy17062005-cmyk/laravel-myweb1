<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemoController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PostController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/demo', [DemoController::class, 'index']);
Route::get('/demo2', [DemoController::class, 'index2']);
Route::get('/demo3', [DemoController::class, 'index3']);
Route::get('/demo4/{id}', [DemoController::class, 'index4']);
Route::get('/demo5/{id?}', [DemoController::class, 'index5']);
Route::get('/demo6/{param1}/{param2}', [DemoController::class, 'index6']);

Route::prefix('admin')->name('admin.')->group(function () {

    // Authentication
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'postLogin'])
        ->name('login.post');

    Route::get('/forgotpass', [AuthController::class, 'forgotPassword'])
        ->name('forgotpass');

    Route::post('/forgotpass', [AuthController::class, 'postForgotPassword'])
        ->name('forgotpass.post');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/change-password', [AuthController::class, 'changePassword'])
            ->name('password.change');

        Route::put('/change-password', [AuthController::class, 'updatePassword'])
            ->name('password.update');

        // role 1 và role 2 đều được xem danh sách sản phẩm
        Route::get('products', [ProductController::class, 'index'])
            ->name('products.index')
            ->middleware('roles:1,2');

        // role 1 được quản trị toàn hệ thống
        Route::middleware('roles:1')->group(function () {
            // Hiển thị danh sách dữ liệu đã xóa mềm Soft Delete (Thùng rác)
            Route::get('trash/categories', [CategoryController::class, 'trash'])
                ->name('categories.trash');

            // Khôi phục
            Route::patch('categories/{id}/restore', [CategoryController::class, 'restore'])
                ->name('categories.restore');

            // Xóa vĩnh viễn
            Route::delete('categories/{id}/forcedelete', [CategoryController::class, 'forceDelete'])
                ->name('categories.forceDelete');

            Route::resource('categories', CategoryController::class);
            Route::resource('categories', CategoryController::class);
            Route::resource('brands', BrandController::class);
            Route::resource('users', UserController::class);

            Route::resource('products', ProductController::class)
                ->except(['index']);

            Route::delete('products/images/{id}', [ProductController::class, 'destroyImage'])
                ->name('products.images.destroy');

            Route::resource('posts', PostController::class);
        });
    });
});

Route::get('/test1', [ProductController::class, 'test1']);
Route::get('/test2', [ProductController::class, 'test2']);
