<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UnitController;
use App\Models\Banner;
use App\Models\Item;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::fallback(function() {
    return view('404');
});

Route::get('/', function () {
    return view('home', [
        'route' => Request::route()->getName(),
        'title' => 'E-KATALOG',
        'items' => DB::table('items')->where('soft_delete',0)->where('stock','>',0)->paginate(12),
        'category' => \App\Models\Categories::with('items')->where('soft_delete',0)->orderBy('title')->get(),
        'banners' => Banner::where('soft_delete',0)->get(),
    ]);
})->name('home');

Route::get('/products', function() {
    return view('products', [
        'items' => DB::table('items')->where('soft_delete',0)->get(),
        'param' => ''
    ]);
});
Route::get('/products/{params}', function(string $params) {
    $category = DB::table('categories')->where('title', $params)->first();
    $items = DB::table('items')->where('soft_delete',0)->where('category_id', $category->id)->get();
    if (!sizeof($items)) {
        return redirect('/');
    }
    return view('products', [
        'items' => $items,
        'param' => $params,
    ]);
});
Route::get('/products/show/{id}', [ItemController::class, 'detail'])->name('review.detail');
Route::post('/products/review', [ReviewController::class, 'store'])->name('review.store');

Route::controller(AuthController::class)->prefix('/auth')->group(function (){
    Route::post('/register', 'register');
    Route::post('/login', 'login');
    Route::get('/logout', 'logout');
});


// Bagian User
Route::middleware(['auth', 'authorization:customer'])->group(function() {
    Route::get('/profile', [UserController::class, 'userProfile']);
    Route::get('/setting', [UserController::class, 'userSetting']);
    Route::post('/update', [UserController::class, 'userUpdate']);

    Route::get('/orders', [OrderController::class, 'userShow']);
    Route::get('/orders/{id}', [OrderController::class, 'orderShow'])->name('order.cust.show');
    Route::get('/orders/changeStatus/{id}/{status}', [OrderController::class, 'changeStatus'])->name('order.cust.changeStatus');
    Route::post('/orders/{id}/payment', [OrderController::class, 'paymentOrder'])->name('order.cust.payment');

    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/carts/add', [CartController::class, 'addToCart']);
    Route::post('/carts/update', [CartController::class, 'updateCart']);
    Route::get('/carts/delete', [CartController::class, 'deleteCart']);
    Route::post('/carts/checkout', [CartController::class, 'checkout']);

    Route::get('/wishlist', [WishlistController::class, 'index']);
    Route::post('/wishlists/add', [WishlistController::class, 'addToWishlist']);
    Route::post('/wishlists/update', [WishlistController::class, 'updateWishlist']);
    Route::delete('/wishlists/delete/{id}', [WishlistController::class, 'destroy'])->name('delete')->middleware('auth');
});


Route::middleware(['auth', 'authorization:admin'])->prefix('/admin')->group(function (){
    Route::get('/', function () {
        return redirect('/admin/dashboard');
    });
    Route::controller(ItemController::class)->prefix('/products')->group(function() {
        Route::get('/', 'index');
        Route::get('/show/{id}', 'show');
        Route::get('/create', 'create');
        Route::get('/edit/{id}', 'edit');
        Route::post('/update', 'update');
        Route::post('/store', 'store');
        Route::get('/delete/{id}', 'delete');
    });
    Route::controller(UserController::class)->prefix('/users')->group(function() {
        Route::get('/', 'index');
        Route::get('/show/{id}', 'show');
        Route::get('/create', 'create');
        Route::get('/edit/{id}', 'edit');
        Route::post('/update', 'update');
        Route::post('/store', 'store');
        Route::get('/delete/{id}', 'delete');
    });
    Route::controller(OrderController::class)->prefix('/orders')->group(function() {
        Route::get('/', 'index');
        Route::get('/{id}', [OrderController::class, 'orderShow'])->name('order.admin.show');
        Route::get('/changeStatus/{id}/{status}', 'changeStatus')->name('order.admin.changeStatus');
        Route::get('/items/{id}/outOfStock', 'outOfStock')->name('order.admin.outOfStock');
    });
    Route::controller(CategoriesController::class)->prefix('/categories')->group(function() {
        Route::get('/', 'index');
        Route::get('/show/{id}', 'show');
        Route::get('/create', 'create');
        Route::get('/edit/{id}', 'edit');
        Route::post('/update', 'update');
        Route::post('/store', 'store');
        Route::get('/delete/{id}', 'delete');
    });

    Route::resource('unit', UnitController::class);

    // Route::controller(CategoriesController::class)->prefix('/categories')->group(function() {
    //     Route::get('/', 'index');
    // });
    Route::get('/dashboard', function () {
        return view(
            'admin.dashboard.index',
            [
                'countPendingOrders' => OrderController::pendingOrders(),
            ]
        );
    });
});
