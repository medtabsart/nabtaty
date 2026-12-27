<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DiagnosisController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/trainings', [TrainingController::class, 'index'])->name('trainings.index');
Route::get('/trainings/{training}/watch', [TrainingController::class, 'watch'])->name('trainings.watch');

Route::get('/diagnosis', [DiagnosisController::class, 'index'])->name('diagnosis.index');
Route::post('/diagnosis', [DiagnosisController::class, 'analyze'])->middleware('throttle:10,1')->name('diagnosis.analyze');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::get('/password/reset', [ResetPasswordController::class, 'showResetForm'])->name('password.request');
Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showNewPasswordForm'])->name('password.reset');

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/register', [RegisterController::class, 'register']);
    Route::post('/password/email', [ResetPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Client Routes (Authenticated + role:client)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', [ClientController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ClientController::class, 'profile'])->name('profile');
    Route::put('/profile', [ClientController::class, 'updateProfile'])->name('profile.update');
    Route::get('/orders', [ClientController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [ClientController::class, 'viewOrder'])->name('order.show');
    Route::post('/orders/{order}/cancel', [ClientController::class, 'cancelOrder'])->name('order.cancel');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
});

/*
|--------------------------------------------------------------------------
| Cart Routes (Authenticated + role:client)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:client'])->prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
    Route::put('/update/{id}', [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{id}', [CartController::class, 'remove'])->name('remove');
});

/*
|--------------------------------------------------------------------------
| Wishlist Routes (Authenticated + role:client)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:client'])->prefix('wishlist')->name('wishlist.')->group(function () {
    Route::post('/add/{product}', [WishlistController::class, 'add'])->name('add');
    Route::delete('/remove/{id}', [WishlistController::class, 'remove'])->name('remove');
});

/*
|--------------------------------------------------------------------------
| Order & Checkout Routes (Authenticated + role:client)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:client'])->group(function () {
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
});

/*
|--------------------------------------------------------------------------
| Job Application Routes (Authenticated)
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
Route::middleware(['auth', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [SellerController::class, 'products'])->name('products');
    Route::get('/products/create', [SellerController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [SellerController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{product}/edit', [SellerController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{product}', [SellerController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [SellerController::class, 'destroyProduct'])->name('products.destroy');
    Route::delete('/products/image/{image}', [SellerController::class, 'deleteProductImage'])->name('products.delete-image');
    Route::get('/orders', [SellerController::class, 'orders'])->name('orders');
});

/*
|--------------------------------------------------------------------------
| Employee Routes (Authenticated + role:employee)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:employee'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [EmployeeController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [EmployeeController::class, 'profile'])->name('profile');
    Route::put('/profile', [EmployeeController::class, 'updateProfile'])->name('profile.update');
    Route::get('/applications', [EmployeeController::class, 'applications'])->name('applications');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Authenticated + role:admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::put('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.update-role');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');

    Route::get('/products/pending', [AdminController::class, 'pendingProducts'])->name('products.pending');
    Route::post('/products/{product}/approve', [AdminController::class, 'approveProduct'])->name('products.approve');
    Route::post('/products/{product}/reject', [AdminController::class, 'rejectProduct'])->name('products.reject');

    Route::get('/trainings', [AdminController::class, 'trainings'])->name('trainings');
    Route::get('/trainings/create', [AdminController::class, 'createTraining'])->name('trainings.create');
    Route::post('/trainings', [AdminController::class, 'storeTraining'])->name('trainings.store');
    Route::delete('/trainings/{training}', [AdminController::class, 'deleteTraining'])->name('trainings.delete');

    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.delete');

    Route::get('/jobs', [AdminController::class, 'jobs'])->name('jobs');
    Route::post('/jobs', [AdminController::class, 'storeJob'])->name('jobs.store');
    Route::put('/jobs/{job}/toggle', [AdminController::class, 'toggleJob'])->name('jobs.toggle');
    Route::delete('/jobs/{job}', [AdminController::class, 'deleteJob'])->name('jobs.delete');
    Route::put('/applications/{application}', [AdminController::class, 'updateApplication'])->name('applications.update');

    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::put('/orders/{order}', [AdminController::class, 'updateOrderStatus'])->name('orders.update');

    Route::get('/complaints', [AdminController::class, 'complaints'])->name('complaints');
    Route::post('/complaints/{complaint}/resolve', [AdminController::class, 'resolveComplaint'])->name('complaints.resolve');
});
