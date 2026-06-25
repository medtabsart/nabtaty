<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/trainings', [TrainingController::class, 'index'])->name('trainings.index');
Route::get('/trainings/{id}/watch', [TrainingController::class, 'watch'])->name('trainings.watch');

Route::get('/diagnosis', [\App\Http\Controllers\DiagnosisController::class, 'index'])->name('diagnosis.index');
Route::post('/diagnosis', [\App\Http\Controllers\DiagnosisController::class, 'analyze'])->name('diagnosis.analyze');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/password/reset', [ResetPasswordController::class, 'showResetForm'])->name('password.request');
Route::post('/password/email', [ResetPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

/*
|--------------------------------------------------------------------------
| Client Routes (Authenticated + role:client)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:client'])->prefix('client')->group(function () {
    Route::get('/dashboard', [ClientController::class, 'dashboard'])->name('client.dashboard');
    Route::get('/profile', [ClientController::class, 'profile'])->name('client.profile');
    Route::put('/profile', [ClientController::class, 'updateProfile'])->name('client.profile.update');
    Route::get('/orders', [ClientController::class, 'orders'])->name('client.orders');
    Route::get('/orders/{id}', [ClientController::class, 'viewOrder'])->name('client.order.show');
    Route::post('/orders/{id}/cancel', [ClientController::class, 'cancelOrder'])->name('client.order.cancel');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('client.wishlist');
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('client.complaints.store');
});

/*
|--------------------------------------------------------------------------
| Cart Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:client'])->prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::post('/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::put('/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
});

/*
|--------------------------------------------------------------------------
| Wishlist Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:client'])->prefix('wishlist')->group(function () {
    Route::post('/add/{product}', [WishlistController::class, 'add'])->name('wishlist.add');
    Route::delete('/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');
});

/*
|--------------------------------------------------------------------------
| Order & Checkout Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:client'])->group(function () {
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
});

/*
|--------------------------------------------------------------------------
| Job Application Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::post('/jobs/{job}/apply', [JobController::class, 'apply'])->name('jobs.apply');
});

/*
|--------------------------------------------------------------------------
| Seller Routes (Authenticated + role:seller)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:seller'])->prefix('seller')->group(function () {
    Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('seller.dashboard');
    Route::get('/products', [SellerController::class, 'products'])->name('seller.products');
    Route::get('/products/create', [SellerController::class, 'createProduct'])->name('seller.products.create');
    Route::post('/products', [SellerController::class, 'storeProduct'])->name('seller.products.store');
    Route::get('/products/{id}/edit', [SellerController::class, 'editProduct'])->name('seller.products.edit');
    Route::put('/products/{id}', [SellerController::class, 'updateProduct'])->name('seller.products.update');
    Route::delete('/products/{id}', [SellerController::class, 'destroyProduct'])->name('seller.products.destroy');
    Route::delete('/products/image/{image}', [SellerController::class, 'deleteProductImage'])->name('seller.products.delete-image');
    Route::get('/orders', [SellerController::class, 'orders'])->name('seller.orders');
});

/*
|--------------------------------------------------------------------------
| Employee Routes (Authenticated + role:employee)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:employee'])->prefix('employee')->group(function () {
    Route::get('/dashboard', [EmployeeController::class, 'dashboard'])->name('employee.dashboard');
    Route::get('/profile', [EmployeeController::class, 'profile'])->name('employee.profile');
    Route::put('/profile', [EmployeeController::class, 'updateProfile'])->name('employee.profile.update');
    Route::get('/applications', [EmployeeController::class, 'applications'])->name('employee.applications');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Authenticated + role:admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::put('/users/{id}/role', [AdminController::class, 'updateUserRole'])->name('admin.users.update-role');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    
    // Product Management
    Route::get('/products/pending', [AdminController::class, 'pendingProducts'])->name('admin.products.pending');
    Route::post('/products/{id}/approve', [AdminController::class, 'approveProduct'])->name('admin.products.approve');
    Route::post('/products/{id}/reject', [AdminController::class, 'rejectProduct'])->name('admin.products.reject');
    
    // Training Management
    Route::get('/trainings', [AdminController::class, 'trainings'])->name('admin.trainings');
    Route::get('/trainings/create', [AdminController::class, 'createTraining'])->name('admin.trainings.create');
    Route::post('/trainings', [AdminController::class, 'storeTraining'])->name('admin.trainings.store');
    Route::delete('/trainings/{id}', [AdminController::class, 'deleteTraining'])->name('admin.trainings.delete');
    
    // Complaint Management
    Route::get('/complaints', [AdminController::class, 'complaints'])->name('admin.complaints');
    Route::post('/complaints/{id}/resolve', [AdminController::class, 'resolveComplaint'])->name('admin.complaints.resolve');
});

/*
|--------------------------------------------------------------------------
| Complaint Routes
|--------------------------------------------------------------------------

Route::middleware(['auth'])->group(function () {
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
});*/