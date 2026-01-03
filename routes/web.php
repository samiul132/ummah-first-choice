<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\Frontend;

Auth::routes();

/*Frontend*/
Route::group(['middleware' => [Frontend::class]], function () {
    Route::get('/', [App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('home');

    Route::get('shop', [App\Http\Controllers\Frontend\ShopController::class, 'shop'])->name('shop');
    Route::get('shop-details', [App\Http\Controllers\Frontend\ShopDetailsController::class, 'shopDetails'])->name('shop-details');
    Route::post('/bkash/payment', [App\Http\Controllers\Frontend\BkashController::class, 'bkashPayment'])->name('bkash.payment');
    Route::post('/checkout/place-order', [App\Http\Controllers\Frontend\CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');

    Route::get('/pay', [App\Http\Controllers\PaymentController::class, 'pay']);




    /*cart*/
    Route::get('/cart', [App\Http\Controllers\Frontend\CartController::class, 'index'])->name('cart');
    Route::get('/cart/remove/{id}', [App\Http\Controllers\Frontend\CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/add-one', [App\Http\Controllers\Frontend\CartController::class, 'addOne'])->name('cart.addOne');
    Route::post('/cart/remove-one/{id}', [App\Http\Controllers\Frontend\CartController::class, 'removeOne'])->name('cart.removeOne');
    Route::post('/add-to-cart', [App\Http\Controllers\Frontend\CartController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart/data', [App\Http\Controllers\Frontend\CartController::class, 'getCartData'])->name('cart.data');
    Route::post('/cart/update-quantity', [App\Http\Controllers\Frontend\CartController::class, 'updateQuantity'])->name('cart.updateQuantity');


    Route::get('/my-orders', [App\Http\Controllers\Frontend\OrderController::class, 'index'])->name('orders.index');

    /*checkout*/
    Route::get('/checkout', [App\Http\Controllers\Frontend\CheckoutController::class, 'index'])->name('checkout');
    Route::post('/buy-now', [App\Http\Controllers\Frontend\CheckoutController::class, 'buyNow'])->name('buy.now');
    Route::post('/place-order', [App\Http\Controllers\Frontend\CheckoutController::class, 'placeOrder'])->name('place.order');
    Route::post('/checkout/buy-now', [App\Http\Controllers\Frontend\CheckoutController::class, 'buyNow'])->name('checkout.buy-now'); 
    Route::post('checkout', [App\Http\Controllers\Frontend\CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/place-order', [App\Http\Controllers\Frontend\CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');
    Route::get('checkout', [App\Http\Controllers\Frontend\CheckoutController::class, 'index'])->name('checkout');

   /*Route::get('/checkout', [App\Http\Controllers\Frontend\CartController::class, 'checkout'])->name('checkout');*/


    /*wishlist*/
    Route::post('/wishlist/add', [App\Http\Controllers\Frontend\WishlistController::class, 'add'])->name('wishlist.add');
    Route::get('/wishlist/get', [App\Http\Controllers\Frontend\WishlistController::class, 'getWishlist'])->name('wishlist.get');
    Route::delete('/wishlist/remove/{id}', [App\Http\Controllers\Frontend\WishlistController::class, 'remove'])->name('wishlist.remove');

    /*pages*/
    Route::get('contact', [App\Http\Controllers\Frontend\ContactController::class, 'contact'])->name('contact');
    Route::get('/category/{slug}', [App\Http\Controllers\Frontend\CategoryController::class, 'categoryDetails'])->name('category.details');
    Route::get('/product/{slug}', [App\Http\Controllers\Frontend\ProductController::class, 'product_details'])->name('product.product-details');

    /*user_account*/
    Route::post('/frontend-register', [App\Http\Controllers\Frontend\AuthController::class, 'register'])->name('frontend.register');
    Route::post('/frontend-login', [App\Http\Controllers\Frontend\AuthController::class, 'login'])->name('frontend.login');

    Route::post('/frontend-logout', [App\Http\Controllers\Frontend\AuthController::class, 'logout'])->name('frontend.logout');

    Route::get('/search', [App\Http\Controllers\Frontend\ProductSearchController::class, 'searchPage'])->name('search.page');
    Route::get('/api/search', [App\Http\Controllers\Frontend\ProductSearchController::class, 'search'])->name('search.api');

    Route::get('/profile', [App\Http\Controllers\Frontend\ProfileController::class, 'index'])->name('frontend.profile')->middleware('auth:frontend');

    Route::get('/order-history', [App\Http\Controllers\Frontend\OrderController::class, 'trackOrder'])->name('order.history');
    Route::post('/order-history/search', [App\Http\Controllers\Frontend\OrderController::class, 'searchOrder'])->name('order.search');
    Route::get('/product/variants/{id}', [App\Http\Controllers\Frontend\ProductController::class, 'getVariants'])->name('product.variants');
    
    Route::get('auth/google', [App\Http\Controllers\Frontend\GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('auth/google/callback', [App\Http\Controllers\Frontend\GoogleAuthController::class, 'handleGoogleCallback']);

});


    Route::match(['get', 'post'], '/success', [App\Http\Controllers\PaymentController::class, 'success'])->name('payment.success');
    Route::match(['get', 'post'], '/fail', [App\Http\Controllers\PaymentController::class, 'fail'])->name('payment.fail');
    Route::match(['get', 'post'], '/cancel', [App\Http\Controllers\PaymentController::class, 'cancel'])->name('payment.cancel');
    Route::match(['get', 'post'], '/ipn', [App\Http\Controllers\PaymentController::class, 'ipn'])->name('payment.ipn');



    Route::get('/pay', [App\Http\Controllers\PaymentController::class, 'pay']);
    Route::match(['get', 'post'], '/payment/success', [App\Http\Controllers\PaymentController::class, 'success']);
    Route::match(['get', 'post'], '/success', [App\Http\Controllers\PaymentController::class, 'success']);

    Route::match(['get', 'post'], '/payment/fail', [App\Http\Controllers\PaymentController::class, 'fail']);
    Route::match(['get', 'post'], '/payment/cancel', [App\Http\Controllers\PaymentController::class, 'cancel']);
    Route::match(['get', 'post'], '/payment/ipn', [App\Http\Controllers\PaymentController::class, 'ipn']);
    Route::get('/payment/ssl', [App\Http\Controllers\PaymentController::class, 'sslPayment'])->name('payment.ssl');
    Route::match(['get', 'post'], '/success', [App\Http\Controllers\PaymentController::class, 'success']);
    Route::match(['get', 'post'], '/payment/success', [App\Http\Controllers\PaymentController::class, 'success']);




/*Backend*/
Route::group(['prefix' => 'admin', 'middleware' => ['auth'], 'as' => 'admin.'], function () {

    Route::get('dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('category', App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('slider', App\Http\Controllers\Admin\SliderController::class);
    Route::resource('special-offer', App\Http\Controllers\Admin\SpecialOfferController::class);
    Route::resource('product', App\Http\Controllers\Admin\ProductController::class);

    Route::get('order/{id}/confirm', [App\Http\Controllers\Admin\OrderController::class, 'confirm'])
    ->name('admin.order.confirm');
    Route::get('order/{id}/view', [App\Http\Controllers\Admin\OrderController::class, 'view'])->name('admin.order.view');
    Route::resource('order', App\Http\Controllers\Admin\OrderController::class);

    Route::post('admin/brand/store-ajax', [App\Http\Controllers\Admin\BrandController::class, 'storeAjax']);


    Route::resource('user', App\Http\Controllers\Admin\UserController::class);
    

});

Route::get('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');



