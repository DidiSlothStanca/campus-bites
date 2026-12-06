<?php

use App\Http\Controllers\CanteenOwnerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Beranda & Keranjang
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/canteens/{canteen:slug}', [HomeController::class, 'showCanteen'])->name('canteens.show');
Route::post('/order-type', [HomeController::class, 'setOrderType'])->name('order-type.set');
Route::post('/cart/add', [HomeController::class, 'addToCart'])->name('cart.add');
Route::patch('/cart/{menuId}', [HomeController::class, 'updateCartQty'])->name('cart.update');
Route::delete('/cart/clear', [HomeController::class, 'clearCart'])->name('cart.clear');
Route::post('/menus/{menu}/rate', [HomeController::class, 'rateMenu'])->middleware('throttle:30,1')->name('menus.rate');
Route::post('/menus/{menu}/review', [HomeController::class, 'submitReview'])->middleware('throttle:8,1')->name('menus.review');
Route::post('/menus/{menu}/favorite', [HomeController::class, 'toggleFavorite'])->middleware('throttle:40,1')->name('menus.favorite');

// Login Mahasiswa, Checkout & Order History
Route::get('/student/login', [OrderController::class, 'studentLoginForm'])->name('student.login');
Route::post('/student/login', [OrderController::class, 'studentLogin'])->middleware('throttle:10,1')->name('student.login.submit');
Route::post('/student/logout', [OrderController::class, 'studentLogout'])->name('student.logout');

Route::get('/checkout', [OrderController::class, 'checkoutForm'])->name('checkout.index');
Route::post('/checkout', [OrderController::class, 'placeOrder'])->middleware('throttle:12,1')->name('checkout.place');
Route::get('/orders', [OrderController::class, 'orderHistory'])->name('orders.history');
Route::get('/orders/feed', [OrderController::class, 'statusFeed'])->name('orders.feed');
Route::post('/orders/{order}/reorder', [OrderController::class, 'reorder'])->name('orders.reorder');
Route::post('/orders/{order}/payment-proof', [OrderController::class, 'uploadPaymentProof'])->middleware('throttle:10,1')->name('orders.payment-proof');

// Login & Dashboard Khusus Pemilik Kantin
Route::get('/owner/login', [CanteenOwnerController::class, 'loginForm'])->name('owner.login');
Route::post('/owner/login', [CanteenOwnerController::class, 'login'])->middleware('throttle:8,1')->name('owner.login.submit');
Route::post('/owner/logout', [CanteenOwnerController::class, 'logout'])->name('owner.logout');
Route::get('/owner/dashboard', [CanteenOwnerController::class, 'dashboard'])->name('owner.dashboard');
Route::patch('/owner/canteen', [CanteenOwnerController::class, 'updateCanteen'])->name('owner.canteen.update');

Route::post('/owner/menus', [CanteenOwnerController::class, 'storeMenu'])->name('owner.menus.store');
Route::delete('/owner/menus', [CanteenOwnerController::class, 'bulkDestroyMenus'])->name('owner.menus.bulk-destroy');
Route::post('/owner/menus/trash/restore', [CanteenOwnerController::class, 'bulkRestoreMenus'])->name('owner.menus.bulk-restore');
Route::delete('/owner/menus/trash', [CanteenOwnerController::class, 'bulkForceDeleteMenus'])->name('owner.menus.bulk-force-delete');
Route::get('/owner/menus/{menuId}/edit', [CanteenOwnerController::class, 'editMenu'])->name('owner.menus.edit');
Route::patch('/owner/menus/{menuId}/details', [CanteenOwnerController::class, 'updateMenuDetails'])->name('owner.menus.details');
Route::post('/owner/menus/{menuId}/duplicate', [CanteenOwnerController::class, 'duplicateMenu'])->name('owner.menus.duplicate');
Route::post('/owner/menus/{menuId}/restore', [CanteenOwnerController::class, 'restoreMenu'])->name('owner.menus.restore');
Route::delete('/owner/menus/{menuId}/force', [CanteenOwnerController::class, 'forceDeleteMenu'])->name('owner.menus.force-delete');
Route::delete('/owner/menus/{menuId}', [CanteenOwnerController::class, 'destroyMenu'])->name('owner.menus.destroy');
Route::patch('/owner/menus/{menuId}', [CanteenOwnerController::class, 'updateMenu'])->name('owner.menus.update');

Route::patch('/owner/orders/{orderId}/status', [CanteenOwnerController::class, 'updateOrderStatus'])->name('owner.orders.status');
Route::patch('/owner/orders/{orderId}/payment', [CanteenOwnerController::class, 'updatePaymentStatus'])->name('owner.orders.payment');
Route::get('/owner/orders/feed', [CanteenOwnerController::class, 'ordersFeed'])->name('owner.orders.feed');

Route::get('/owner/reports', [CanteenOwnerController::class, 'reports'])->name('owner.reports');
Route::get('/owner/reports/export', [CanteenOwnerController::class, 'exportReport'])->name('owner.reports.export');

Route::patch('/owner/reviews/{rating}', [CanteenOwnerController::class, 'updateReview'])->name('owner.reviews.update');
Route::delete('/owner/reviews/{rating}', [CanteenOwnerController::class, 'destroyReview'])->name('owner.reviews.destroy');
