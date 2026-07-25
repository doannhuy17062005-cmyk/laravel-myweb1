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
use App\Http\Controllers\Client\AuthController as ClientAuthController;
use App\Http\Controllers\Client\ContactController as ClientContactController;

// CLIENT ROUTES
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/cua-hang', [ClientProductController::class, 'index'])
    ->name('shop.index');


Route::get('/chinh-sach/{slug}', [PageController::class, 'show'])->name('page.show');
Route::get('/huong-dan/{slug}', [PageController::class, 'show']); // map both to same method

Route::get('/posts', [ClientPostController::class, 'index'])->name('posts.index');
Route::get('/posts/{slug}', [ClientPostController::class, 'show'])->name('posts.show');

Route::get('/lien-he', [ClientContactController::class, 'index'])->name('contact.index');
Route::post('/lien-he', [ClientContactController::class, 'store'])->name('contact.store');

Route::get('/product/{slug}', [ClientProductController::class, 'show'])
    ->name('products.show');

Route::get('/san-pham-moi', [ClientProductController::class, 'newProducts'])
    ->name('products.new');

Route::get('/category/{slug}', [ClientProductController::class, 'category'])
    ->name('products.category');

Route::get('/brand/{slug}', [ClientProductController::class, 'brand'])
    ->name('products.brand');

Route::get('/search', [ClientProductController::class, 'search'])
    ->name('products.search');

Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/show', [CartController::class, 'index'])->name('cart.show');
Route::post('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::delete('/cart/remove/{id?}', [CartController::class, 'removeCart'])->name('cart.remove');
Route::post('/gio-hang/buy-now/{id}', [CartController::class, 'buyNow'])->name('cart.buyNow');
Route::post('/gio-hang/update-ajax', [CartController::class, 'updateAjax'])->name('cart.updateAjax');
Route::post('/gio-hang/remove-ajax', [CartController::class, 'removeCart'])->name('cart.removeAjax');
Route::get('/thanh-toan', [CartController::class, 'checkout'])->name('cart.checkout');
Route::post('/thanh-toan', [CartController::class, 'postCheckout'])->name('cart.postCheckout');
Route::post('/cart/checkout', [CartController::class, 'postCheckout'])->name('cart.checkout.lab');


// Client Auth Routes
Route::get('/login', [\App\Http\Controllers\Client\AuthController::class, 'login'])->name('client.login');
Route::post('/login', [\App\Http\Controllers\Client\AuthController::class, 'postLogin'])->name('client.login.post');
Route::get('/forgotpass', [\App\Http\Controllers\Client\AuthController::class, 'forgotPassword'])->name('client.forgotpass');
Route::post('/forgotpass', [\App\Http\Controllers\Client\AuthController::class, 'postForgotPassword'])->name('client.forgotpass.post');
Route::get('/register', [\App\Http\Controllers\Client\AuthController::class, 'register'])->name('client.register');
Route::post('/register', [\App\Http\Controllers\Client\AuthController::class, 'postRegister'])->name('client.register.post');
Route::match(['get', 'post'], '/logout', [\App\Http\Controllers\Client\AuthController::class, 'logout'])->name('client.logout');

Route::middleware('auth:customer')->group(function () {
    Route::get('/don-hang', [\App\Http\Controllers\Client\OrderController::class, 'index'])->name('client.orders');
    Route::get('/don-hang/{id}', [\App\Http\Controllers\Client\OrderController::class, 'show'])->name('client.orders.show');
    
    Route::get('/doi-mat-khau', [\App\Http\Controllers\Client\AuthController::class, 'changePassword'])->name('client.password.change');
    Route::put('/doi-mat-khau', [\App\Http\Controllers\Client\AuthController::class, 'updatePassword'])->name('client.password.update');
    
    Route::get('/thong-bao', [\App\Http\Controllers\Client\OrderController::class, 'notifications'])->name('client.notifications');
});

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
        Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])
            ->name('logout');

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/change-password', [AuthController::class, 'changePassword'])
            ->name('password.change');

        Route::put('/change-password', [AuthController::class, 'updatePassword'])
            ->name('password.update');

        // role 1 và role 2 được quản lý hệ thống (nhân viên và admin)
        Route::middleware('roles:1,2')->group(function () {

            // Riêng phần Người dùng (users) chỉ có role 1 (admin) mới được phép
            Route::middleware('roles:1')->group(function () {
                Route::resource('users', UserController::class);
            });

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
            
            Route::resource('products', AdminProductController::class);

            Route::delete('products/images/{id}', [AdminProductController::class, 'destroyImage'])
                ->name('products.images.destroy');

            Route::resource('posts', PostController::class);
            Route::resource('customers', CustomerController::class);
            Route::resource('orders', OrderController::class);
            Route::resource('pages', AdminPageController::class);
            Route::resource('banners', BannerController::class);

            Route::get('contacts', [\App\Http\Controllers\Admin\ContactController::class, 'index'])->name('contacts.index');
            Route::get('contacts/{id}', [\App\Http\Controllers\Admin\ContactController::class, 'show'])->name('contacts.show');
            Route::post('contacts/{id}/reply', [\App\Http\Controllers\Admin\ContactController::class, 'reply'])->name('contacts.reply');
        });
    });
});


// TEST ROUTES
Route::get('/test1', [AdminProductController::class, 'test1']);
Route::get('/test2', [AdminProductController::class, 'test2']);
