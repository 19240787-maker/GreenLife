<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ServiceManagementController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ServiceRequestManagementController;
use App\Http\Controllers\Admin\ContactManagementController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ProfileController;

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/{slug}', [ProductController::class, 'show'])->name('show');
});

Route::prefix('services')->name('services.')->group(function () {
    Route::get('/', [ServiceController::class, 'index'])->name('index');
    Route::get('/{slug}', [ServiceController::class, 'show'])->name('show');
});

Route::post('/service-requests', [ServiceRequestController::class, 'store'])->name('service-requests.store');

// Cart Routes
Route::get('/cart/count', [App\Http\Controllers\CartController::class, 'getCartCount'])->name('cart.count');
Route::prefix('cart')->name('cart.')->middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\CartController::class, 'index'])->name('index');
    Route::post('/add', [App\Http\Controllers\CartController::class, 'add'])->name('add');
    Route::post('/update', [App\Http\Controllers\CartController::class, 'update'])->name('update');
    Route::post('/remove', [App\Http\Controllers\CartController::class, 'remove'])->name('remove');
    Route::post('/clear', [App\Http\Controllers\CartController::class, 'clear'])->name('clear');
});

// Checkout Routes
Route::prefix('checkout')->name('checkout.')->middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\CheckoutController::class, 'index'])->name('index');
    Route::post('/process', [App\Http\Controllers\CheckoutController::class, 'process'])->name('process');
    Route::get('/success/{orderNumber}', [App\Http\Controllers\CheckoutController::class, 'success'])->name('success');
});

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::prefix('contact')->name('contact.')->group(function () {
    Route::get('/', [ContactController::class, 'index'])->name('index');
    Route::post('/', [ContactController::class, 'store'])->name('store');
});

// Receipt Routes
Route::prefix('receipts')->name('receipts.')->group(function () {
    Route::get('/order/{orderNumber}', [ReceiptController::class, 'orderReceipt'])->name('order');
    Route::get('/service-request/{requestNumber}', [ReceiptController::class, 'serviceRequestReceipt'])->name('service-request');
    Route::get('/order/{orderNumber}/download', [ReceiptController::class, 'downloadOrderReceipt'])->name('order.download');
    Route::get('/service-request/{requestNumber}/download', [ReceiptController::class, 'downloadServiceRequestReceipt'])->name('service-request.download');
});

// Authentication Routes (Admin/Pemilik)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/admin/otp/verify', [LoginController::class, 'verifyOtp'])->name('admin.otp.verify');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// User Authentication Routes (Frontend)
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [\App\Http\Controllers\Auth\UserAuthController::class, 'showRegister'])->name('user.register');
    Route::post('/daftar', [\App\Http\Controllers\Auth\UserAuthController::class, 'register']);
    Route::get('/masuk', [\App\Http\Controllers\Auth\UserAuthController::class, 'showLogin'])->name('user.login');
    Route::post('/masuk', [\App\Http\Controllers\Auth\UserAuthController::class, 'login']);
    Route::post('/masuk/otp', [\App\Http\Controllers\Auth\UserAuthController::class, 'verifyLoginOtp'])->name('user.verify-otp');
});
Route::post('/keluar', [\App\Http\Controllers\Auth\UserAuthController::class, 'logout'])->name('user.logout');

// Profile Routes (user login)
Route::middleware('auth')->group(function () {
    Route::get('/profil', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profil/info', [\App\Http\Controllers\ProfileController::class, 'updateInfo'])->name('profile.update-info');
    Route::patch('/profil/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.update-password');
    // Pesanan customer
    Route::get('/pesanan', [\App\Http\Controllers\OrderTrackingController::class, 'index'])->name('orders.tracking');
    Route::get('/pesanan/{orderNumber}', [\App\Http\Controllers\OrderTrackingController::class, 'show'])->name('orders.tracking.show');
});

// OTP Customer - ganti password via OTP (tidak butuh auth)
Route::get('/lupa-password', [\App\Http\Controllers\Auth\UserAuthController::class, 'showForgotPassword'])->name('user.forgot-password');
Route::post('/lupa-password', [\App\Http\Controllers\Auth\UserAuthController::class, 'sendResetOtp'])->name('user.send-reset-otp');
Route::get('/reset-password', [\App\Http\Controllers\Auth\UserAuthController::class, 'showResetPassword'])->name('user.reset-password');
Route::post('/reset-password', [\App\Http\Controllers\Auth\UserAuthController::class, 'resetPassword'])->name('user.reset-password.submit');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,pemilik'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('products', AdminProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('services', ServiceManagementController::class);
    Route::resource('galleries', GalleryController::class);
    
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{order}', [OrderController::class, 'show'])->name('show');
        Route::patch('/{order}/status', [OrderController::class, 'updateStatus'])->name('update-status');
    });
    
    Route::prefix('service-requests')->name('service-requests.')->group(function () {
        Route::get('/', [ServiceRequestManagementController::class, 'index'])->name('index');
        Route::get('/{serviceRequest}', [ServiceRequestManagementController::class, 'show'])->name('show');
        Route::patch('/{serviceRequest}/status', [ServiceRequestManagementController::class, 'updateStatus'])->name('update-status');
    });

    Route::prefix('contacts')->name('contacts.')->group(function () {
        Route::get('/', [ContactManagementController::class, 'index'])->name('index');
        Route::get('/{contact}', [ContactManagementController::class, 'show'])->name('show');
        Route::patch('/{contact}/status', [ContactManagementController::class, 'updateStatus'])->name('update-status');
        Route::delete('/{contact}', [ContactManagementController::class, 'destroy'])->name('destroy');
    });

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/send', [ReportController::class, 'sendReport'])->name('reports.send');

    // Hanya pemilik yang bisa manage users admin
    Route::middleware('role:pemilik')->group(function () {
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\UserManagementController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\UserManagementController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [\App\Http\Controllers\Admin\UserManagementController::class, 'edit'])->name('edit');
            Route::put('/{user}', [\App\Http\Controllers\Admin\UserManagementController::class, 'update'])->name('update');
            Route::delete('/{user}', [\App\Http\Controllers\Admin\UserManagementController::class, 'destroy'])->name('destroy');
        });
    });

    // Admin & pemilik bisa kelola customer
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\CustomerManagementController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\CustomerManagementController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\CustomerManagementController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [\App\Http\Controllers\Admin\CustomerManagementController::class, 'edit'])->name('edit');
        Route::put('/{user}', [\App\Http\Controllers\Admin\CustomerManagementController::class, 'update'])->name('update');
        Route::delete('/{user}', [\App\Http\Controllers\Admin\CustomerManagementController::class, 'destroy'])->name('destroy');
    });
});

// Test Email Route (Temporary)
Route::get('/test-email', function () {
    try {
        \Illuminate\Support\Facades\Mail::to('rayan050205@gmail.com')->send(new App\Mail\OrderReceiptMail(App\Models\Order::first()));
        return 'Test email sent successfully!';
    } catch (\Exception $e) {
        return 'Error sending test email: ' . $e->getMessage();
    }
});

// Debug Route (Temporary - remove in production)
Route::get('/debug-order', function () {
    if (app()->environment('production')) abort(404);

    $results = [];

    // DB check
    try {
        $results['db'] = \DB::connection()->getDatabaseName();
        $results['orders'] = \App\Models\Order::count();
        $results['products'] = \App\Models\Product::count();
    } catch (\Exception $e) {
        $results['db_error'] = $e->getMessage();
    }

    // Session check
    $results['session_driver'] = config('session.driver');
    $results['session_id'] = session()->getId();
    $results['cart'] = session('cart', []);

    // Create test order
    try {
        $product = \App\Models\Product::where('stock', '>', 0)->first();
        if ($product) {
            $order = \App\Models\Order::create([
                'customer_name'    => 'Debug Test',
                'customer_email'   => 'debug@test.com',
                'customer_phone'   => '08000000000',
                'shipping_address' => 'Debug Address',
                'subtotal'         => $product->price,
                'tax'              => $product->price * 0.08,
                'total'            => $product->price * 1.08,
                'status'           => 'pending',
                'notes'            => 'Payment method: credit_card',
            ]);
            \App\Models\OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $product->id,
                'quantity'   => 1,
                'price'      => $product->price,
                'subtotal'   => $product->price,
            ]);
            $results['test_order'] = 'CREATED: ' . $order->order_number;
            $results['total_orders_now'] = \App\Models\Order::count();
        }
    } catch (\Exception $e) {
        $results['order_error'] = $e->getMessage();
    }

    return response()->json($results, 200, [], JSON_PRETTY_PRINT);
});
