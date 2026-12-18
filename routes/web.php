<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\CouponController;
use Illuminate\Support\Facades\Route;

// ---------- Public storefront ----------
Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/product/{product:slug}', [ShopController::class, 'show'])->name('product.show');

// ---------- Static pages ----------
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactStore'])->name('contact.store');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/returns', [PageController::class, 'returns'])->name('returns');

// ---------- Cart (guest allowed) ----------
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/coupon/apply', [CouponController::class, 'apply'])->name('coupon.apply');
Route::post('/coupon/remove', [CouponController::class, 'remove'])->name('coupon.remove');

// ---------- Checkout (LOGIN REQUIRED) ----------
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'placeOrder'])->name('checkout.store');
    Route::get('/order/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/my-orders', [CheckoutController::class, 'history'])->name('orders.history');
    Route::get('/my-orders/{order}/invoice', [CheckoutController::class, 'invoice'])->name('orders.invoice');
    Route::patch('/my-orders/{order}/cancel', [CheckoutController::class, 'cancel'])->name('orders.cancel');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    Route::post('/product/{product:slug}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

// ---------- Dashboard: redirect based on role ----------
Route::get('/dashboard', function () {
    $user = auth()->user();
    // Admins go straight to their working panel — no interstitial, they log
    // in constantly and need the dashboard immediately. Buyers and sellers
    // (including right after signing up) see a brief animated "Thank You"
    // page instead, which then carries them on to the shop's home page.
    if ($user->isAdmin()) return redirect()->route('admin.dashboard');
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ---------- Profile (settings + delete account, from Breeze) ----------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ---------- Seller area ----------
Route::middleware(['auth', 'verified', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::resource('products', SellerProductController::class)->except(['show']);
    Route::delete('/products/images/{image}', [SellerProductController::class, 'destroyImage'])->name('products.images.destroy');
});

// ---------- Admin area ----------
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    Route::resource('categories', AdminCategoryController::class)->except(['show'])
        ->middleware('permission:manage_categories');
    Route::resource('products', AdminProductController::class)->except(['show'])
        ->middleware('permission:manage_products');
    Route::delete('/products/images/{image}', [AdminProductController::class, 'destroyImage'])
        ->name('products.images.destroy')
        ->middleware('permission:manage_products');

    Route::middleware('permission:manage_orders')->group(function () {
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    });
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');

    Route::middleware('permission:manage_messages')->group(function () {
        Route::get('/messages', [AdminMessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}', [AdminMessageController::class, 'show'])->name('messages.show');
        Route::delete('/messages/{message}', [AdminMessageController::class, 'destroy'])->name('messages.destroy');
    });

    Route::resource('coupons', AdminCouponController::class)->except(['show'])
        ->middleware('permission:manage_coupons');

    Route::middleware('permission:manage_reviews')->group(function () {
        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::patch('/reviews/{review}/approve', [AdminReviewController::class, 'approve'])->name('reviews.approve');
        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
    });

    // Staff & permissions — super_admin only (also enforced in the controller).
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::put('/staff/{user}', [StaffController::class, 'update'])->name('staff.update');
});

require __DIR__.'/auth.php';