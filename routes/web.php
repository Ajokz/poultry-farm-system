<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Auth;

// DEBUG ROUTE - Check if admin user exists
Route::get('/debug', function() {
    try {
        $count = \App\Models\User::count();
        echo "Users table exists. Total users: " . $count . "\n\n";
        
        $admin = \App\Models\User::where('email', 'admin@poultryfarm.com')->first();
        if ($admin) {
            echo "Admin user FOUND!\n";
            echo "Name: " . $admin->name . "\n";
            echo "Email: " . $admin->email . "\n";
            echo "Role: " . $admin->role . "\n";
            echo "isAdmin(): " . ($admin->isAdmin() ? 'YES' : 'NO') . "\n";
        } else {
            echo "Admin user NOT FOUND!\n\n";
            echo "All users in database:\n";
            $users = \App\Models\User::all();
            foreach ($users as $u) {
                echo "- " . $u->email . " (role: " . $u->role . ")\n";
            }
        }
    } catch (\Exception $e) {
        echo "ERROR: " . $e->getMessage() . "\n";
        echo "Users table might not exist. Run: php artisan migrate:fresh --seed";
    }
    return "";
});

// DEBUG ROUTE - Create admin user if missing
Route::get('/fix-admin', function() {
    try {
        $admin = \App\Models\User::where('email', 'admin@poultryfarm.com')->first();
        
        if (!$admin) {
            \App\Models\User::create([
                'name' => 'Farm Admin',
                'email' => 'admin@poultryfarm.com',
                'phone' => '+234 123 456 7890',
                'address' => '123 Farm Road',
                'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                'role' => 'admin',
            ]);
            return "Admin user CREATED! Email: admin@poultryfarm.com, Password: password123";
        }
        
        if ($admin->role !== 'admin') {
            $admin->update(['role' => 'admin']);
            return "Admin user role FIXED!";
        }
        
        return "Admin user already exists and is correct!";
    } catch (\Exception $e) {
        return "ERROR: " . $e->getMessage();
    }
});

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('product.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Customer Routes (Requires Auth)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [OrderController::class, 'myOrders'])->name('orders');
    Route::get('/orders/create/{product}', [OrderController::class, 'create'])->name('order.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('order.store');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('order.show');
    Route::post('/cart/add', [OrderController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [OrderController::class, 'cart'])->name('cart');
    Route::post('/cart/remove', [OrderController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/cart/checkout', [OrderController::class, 'checkout'])->name('cart.checkout');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{id}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{id}', [AdminController::class, 'destroyProduct'])->name('products.destroy');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [AdminController::class, 'orderDetail'])->name('orders.show');
    Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
    Route::get('/messages', [AdminController::class, 'messages'])->name('messages');
    Route::get('/messages/{id}', [AdminController::class, 'messageDetail'])->name('messages.show');
    Route::post('/messages/{id}/reply', [AdminController::class, 'replyMessage'])->name('messages.reply');
    Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
});