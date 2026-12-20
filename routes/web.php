<?php
use App\Http\Controllers\Admin;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// Publik (guest boleh melihat produk)
Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/produk', [ShopController::class, 'products'])->name('products.index');
Route::get('/produk/{product}', [ShopController::class, 'show'])->name('products.show');

// Setelah login Breeze mengarah ke "dashboard"
Route::get('/dashboard', fn () => auth()->user()->role === 'admin'
    ? redirect()->route('admin.dashboard')
    : redirect()->route('home'))->middleware('auth')->name('dashboard');

// Pelanggan
Route::middleware('auth')->group(function () {
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/{product}', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/item/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/item/{item}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/{order}/struk', [OrderController::class, 'receipt'])->name('orders.receipt');
    Route::patch('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/pesanan/{order}/pengembalian', [OrderController::class, 'refund'])->name('orders.refund');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/pesanan/{order}/bukti-pembayaran',[OrderController::class, 'uploadPaymentProof'])->name('orders.payment-proof');
    });

// Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('laporan/pdf', [Admin\ReportController::class, 'pdf'])->name('reports.pdf');
    Route::resource('products', Admin\ProductController::class)->except('show');
    Route::patch('products/{product}/stok', [Admin\ProductController::class, 'updateStock'])->name('products.stock');
    Route::resource('categories', Admin\CategoryController::class)->only(['index', 'store', 'destroy']);
    Route::get('orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::patch('orders/{order}', [Admin\OrderController::class, 'update'])->name('orders.update');
    Route::patch('orders/{order}/lunas', [Admin\OrderController::class, 'markPaid'])->name('orders.paid');
    Route::patch('orders/{order}/pengembalian', [Admin\OrderController::class, 'refund'])->name('orders.refund');
    Route::resource('expenses', ExpenseController::class)
    ->only(['index', 'create', 'store', 'destroy']);
    Route::get('orders/{order}/bukti-pembayaran', [Admin\OrderController::class, 'paymentProof']
    )->name('orders.payment-proof');
    Route::get(
    'orders/{order}/bukti-kerusakan',
    [Admin\OrderController::class, 'damageProof']
    )->name('orders.damage-proof');
});

require __DIR__ . '/auth.php';