<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemoController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\ProductController as ClientProductController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\PageController;
use App\Http\Controllers\Client\PostController as ClientPostController;

// CLIENT ROUTES
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/cua-hang', [ClientProductController::class, 'index'])
    ->name('shop.index');

Route::get('/chinh-sach/{slug}', [PageController::class, 'show'])->name('page.show');
Route::get('/huong-dan/{slug}', [PageController::class, 'show']); // map both to same method

Route::get('/posts', [ClientPostController::class, 'index'])->name('posts.index');
Route::get('/posts/{slug}', [ClientPostController::class, 'show'])->name('posts.show');

Route::get('/product/{slug}', [ClientProductController::class, 'show'])
    ->name('products.show');

Route::get('/category/{slug}', [ClientProductController::class, 'category'])
    ->name('products.category');

Route::get('/brand/{slug}', [ClientProductController::class, 'brand'])
    ->name('products.brand');

Route::get('/search', [ClientProductController::class, 'search'])
    ->name('products.search');

Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/add/{id}', [CartController::class, 'add'])
    ->name('cart.add');
Route::post('/cart/buy-now/{id}', [CartController::class, 'buyNow'])
    ->name('cart.buyNow');

Route::post('/cart/update', [CartController::class, 'updateAjax'])
    ->name('cart.updateAjax');

Route::post('/cart/remove', [CartController::class, 'removeAjax'])
    ->name('cart.removeAjax');

Route::get('/checkout', [CartController::class, 'checkout'])
    ->name('cart.checkout');

Route::post('/checkout', [CartController::class, 'postCheckout'])
    ->name('cart.postCheckout');


// DEMO ROUTES
Route::get('/demo', [DemoController::class, 'index']);
Route::get('/demo2', [DemoController::class, 'index2']);
Route::get('/demo3', [DemoController::class, 'index3']);
Route::get('/demo4/{id}', [DemoController::class, 'index4']);
Route::get('/demo5/{id?}', [DemoController::class, 'index5']);
Route::get('/demo6/{param1}/{param2}', [DemoController::class, 'index6']);


// ADMIN ROUTES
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
        Route::get('products', [AdminProductController::class, 'index'])
            ->name('products.index')
            ->middleware('roles:1,2');

        // role 1 được quản trị toàn hệ thống
        Route::middleware('roles:1')->group(function () {

            // Hiển thị danh sách dữ liệu đã xóa mềm Soft Delete
            Route::get('trash/categories', [CategoryController::class, 'trash'])
                ->name('categories.trash');

            // Khôi phục
            Route::patch('categories/{id}/restore', [CategoryController::class, 'restore'])
                ->name('categories.restore');

            // Xóa vĩnh viễn
            Route::delete('categories/{id}/forcedelete', [CategoryController::class, 'forceDelete'])
                ->name('categories.forceDelete');

            Route::resource('categories', CategoryController::class);
            Route::resource('brands', BrandController::class);
            Route::resource('users', UserController::class);

            Route::resource('products', AdminProductController::class)
                ->except(['index']);

            Route::delete('products/images/{id}', [AdminProductController::class, 'destroyImage'])
                ->name('products.images.destroy');

            Route::resource('posts', PostController::class);
            Route::resource('customers', CustomerController::class);
            Route::resource('orders', OrderController::class);
            Route::resource('pages', AdminPageController::class);
            Route::resource('banners', BannerController::class);
        });
    });
});


// TEST ROUTES
Route::get('/test1', [AdminProductController::class, 'test1']);
Route::get('/test2', [AdminProductController::class, 'test2']);
