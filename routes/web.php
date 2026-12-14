<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Customer\CustomerAddressController;
use App\Http\Controllers\Customer\CustomerProfileController;
use App\Http\Controllers\Employee\DeliveryController;
use App\Http\Controllers\Employee\EmployeeController;
use App\Http\Controllers\Employee\EmployeeOrderController;
use App\Http\Controllers\Kitchen\KitchenController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Owner\OwnerCatalogController;
use App\Http\Controllers\Owner\OwnerDashboardController;
use App\Http\Controllers\Owner\OwnerOperationsController;
use App\Http\Controllers\Owner\OwnerOrderController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

// Public Customer Storefront Routes (browsing & tracking only)
Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/menu', [StorefrontController::class, 'menu'])->name('menu.index');
Route::get('/menu/{slug}', [StorefrontController::class, 'showProduct'])->name('menu.show');
Route::get('/tracking', [StorefrontController::class, 'tracking'])->name('tracking.index');

// Authenticated Customer Ordering, Cart, Checkout & Payment Routes
Route::middleware('auth')->group(function () {
    Route::get('/cart', [StorefrontController::class, 'cart'])->name('cart.index');
    Route::post('/cart/add', [StorefrontController::class, 'addToCart'])->name('cart.add');
    Route::put('/cart/update', [StorefrontController::class, 'updateCart'])->name('cart.update');
    Route::delete('/cart/{productId}', [StorefrontController::class, 'removeFromCart'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'stepMenu'])->name('checkout.index');
    Route::post('/checkout/menu', [CheckoutController::class, 'storeMenu'])->name('checkout.menu.store');
    Route::get('/checkout/schedule', [CheckoutController::class, 'stepSchedule'])->name('checkout.schedule');
    Route::get('/checkout/calendar-availability', [CheckoutController::class, 'calendarAvailability'])->name('checkout.calendar-availability');
    Route::post('/checkout/schedule', [CheckoutController::class, 'storeSchedule'])->name('checkout.schedule.store');
    Route::get('/checkout/address', [CheckoutController::class, 'stepAddress'])->name('checkout.address');
    Route::post('/checkout/address', [CheckoutController::class, 'storeAddress'])->name('checkout.address.store');
    Route::get('/checkout/payment', [CheckoutController::class, 'stepPayment'])->name('checkout.payment');
    Route::post('/checkout/confirm', [CheckoutController::class, 'confirmOrder'])->middleware('throttle:20,1')->name('checkout.confirm');
    Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::get('/checkout/capacity', [StorefrontController::class, 'checkCapacity'])->name('checkout.capacity');
    Route::post('/checkout', [StorefrontController::class, 'storeCheckout'])->middleware('throttle:30,1')->name('checkout.store');

    Route::get('/payment/{orderNumber}', [StorefrontController::class, 'showPayment'])->name('payment.show');
    Route::post('/payment/{orderNumber}', [StorefrontController::class, 'submitPayment'])->middleware('throttle:20,1')->name('payment.submit');

    Route::get('/orders/{orderNumber}/invoice', [StorefrontController::class, 'downloadInvoice'])->name('customer.orders.invoice');
    Route::post('/orders/{order}/cancel', [StorefrontController::class, 'cancelCustomerOrder'])->name('customer.orders.cancel');
});

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:15,1')->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/dashboard', [AuthController::class, 'redirectDashboard'])->middleware('auth')->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('user.notifications');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('user.notifications.read');
});

// Authenticated Customer Order History
Route::middleware('auth')->group(function () {
    Route::get('/my-orders', [StorefrontController::class, 'customerOrders'])->name('customer.orders.index');
});

Route::middleware(['auth', 'role:pelanggan'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/profile', [CustomerProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/photo', [CustomerProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::put('/profile/password', [CustomerProfileController::class, 'updatePassword'])->name('profile.password.update');

    Route::get('/addresses', [CustomerAddressController::class, 'index'])->name('addresses.index');
    Route::post('/addresses', [CustomerAddressController::class, 'store'])->name('addresses.store');
    Route::put('/addresses/{address}', [CustomerAddressController::class, 'update'])->name('addresses.update');
    Route::post('/addresses/{address}/default', [CustomerAddressController::class, 'setDefault'])->name('addresses.default');
    Route::delete('/addresses/{address}', [CustomerAddressController::class, 'destroy'])->name('addresses.destroy');
});

// Owner Role Routes
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');

    // Orders Management
    Route::get('/orders', [OwnerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OwnerOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/confirm', [OwnerOrderController::class, 'confirm'])->name('orders.confirm');
    Route::post('/orders/{order}/reject', [OwnerOrderController::class, 'reject'])->name('orders.reject');
    Route::post('/orders/{order}/status', [OwnerOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{order}/payments', [OwnerOrderController::class, 'recordPayment'])->name('orders.payments.store');
    Route::post('/orders/{order}/cancel', [OwnerOrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/orders/{order}/invoice', [OwnerOrderController::class, 'invoice'])->name('orders.invoice');
    Route::post('/payments/{payment}/verify', [OwnerOrderController::class, 'verifyPayment'])->name('payments.verify');
    Route::post('/refunds/{refund}/process', [OwnerOrderController::class, 'processRefund'])->name('refunds.process');

    // Products & Recipes
    Route::get('/products', [OwnerCatalogController::class, 'products'])->name('products.index');
    Route::post('/products', [OwnerCatalogController::class, 'storeProduct'])->name('products.store');
    Route::put('/products/{product}', [OwnerCatalogController::class, 'updateProduct'])->name('products.update');

    Route::get('/recipes', [OwnerCatalogController::class, 'recipes'])->name('recipes.index');
    Route::put('/recipes/{product}', [OwnerCatalogController::class, 'updateRecipe'])->name('recipes.update');
    Route::post('/recipes/proposals/{proposal}/review', [OwnerCatalogController::class, 'reviewRecipeProposal'])->name('recipes.proposals.review');
    Route::post('/recipes/{product}/toggle', [OwnerCatalogController::class, 'toggleRecipe'])->name('recipes.toggle');
    Route::delete('/recipes/{product}', [OwnerCatalogController::class, 'deleteRecipe'])->name('recipes.destroy');

    // Calendar & Production & Ingredient Recap
    Route::get('/calendar', [OwnerOperationsController::class, 'calendar'])->name('calendar.index');
    Route::get('/production', [OwnerOperationsController::class, 'production'])->name('production.index');
    Route::post('/production/tasks/{task}/toggle', [OwnerOperationsController::class, 'toggleProductionTask'])->name('production.tasks.toggle');
    Route::post('/production/checklists/{checklist}/toggle', [OwnerOperationsController::class, 'toggleIngredientChecklist'])->name('production.checklists.toggle');
    Route::post('/production/assign-shopping', [OwnerOperationsController::class, 'assignShopping'])->name('production.assign-shopping');

    // Inventory, Suppliers & Purchases
    Route::get('/inventory', [OwnerOperationsController::class, 'inventory'])->name('inventory.index');
    Route::post('/inventory/ingredients', [OwnerOperationsController::class, 'storeIngredient'])->name('inventory.ingredients.store');
    Route::post('/inventory/movements', [OwnerOperationsController::class, 'recordStockMovement'])->name('inventory.movements.store');
    Route::post('/suppliers', [OwnerOperationsController::class, 'storeSupplier'])->name('suppliers.store');

    Route::get('/purchases', [OwnerOperationsController::class, 'purchases'])->name('purchases.index');
    Route::post('/purchases', [OwnerOperationsController::class, 'storePurchase'])->name('purchases.store');

    // Expenses & Finance & Reports
    Route::get('/expenses', [OwnerOperationsController::class, 'expenses'])->name('expenses.index');
    Route::post('/expenses', [OwnerOperationsController::class, 'storeExpense'])->name('expenses.store');
    Route::get('/finance', [OwnerOperationsController::class, 'finance'])->name('finance.index');
    Route::get('/reports', [OwnerOperationsController::class, 'reports'])->name('reports.index');

    // Employees, Customers & Settings
    Route::get('/employees', [OwnerOperationsController::class, 'employees'])->name('employees.index');
    Route::post('/employees', [OwnerOperationsController::class, 'storeEmployee'])->name('employees.store');
    Route::put('/employees/{user}/specialization', [OwnerOperationsController::class, 'updateEmployeeSpecialization'])->name('employees.specialization.update');
    Route::post('/employees/{user}/toggle', [OwnerOperationsController::class, 'toggleEmployeeStatus'])->name('employees.toggle');
    Route::post('/employees/{user}/reset-password', [OwnerOperationsController::class, 'resetEmployeePassword'])->name('employees.reset-password');
    Route::post('/tasks', [OwnerOperationsController::class, 'storeTask'])->name('tasks.store');

    Route::get('/customers', [OwnerOperationsController::class, 'customers'])->name('customers.index');
    Route::get('/settings', [OwnerOperationsController::class, 'settings'])->name('settings.index');
    Route::put('/settings', [OwnerOperationsController::class, 'updateSettings'])->name('settings.update');
});

// Kitchen (Juru Masak) Role Routes
Route::middleware(['auth', 'role:juru_masak|owner'])->prefix('kitchen')->name('kitchen.')->group(function () {
    Route::get('/dashboard', [KitchenController::class, 'dashboard'])->name('dashboard');
    Route::get('/ingredients', [KitchenController::class, 'ingredients'])->name('ingredients');
    Route::get('/stock', [KitchenController::class, 'stock'])->name('stock');
    Route::get('/recipes', [KitchenController::class, 'recipes'])->name('recipes');
    Route::post('/recipes/{product}/proposals', [KitchenController::class, 'submitRecipeProposal'])
        ->middleware('role:juru_masak')
        ->name('recipes.proposals.store');
    Route::post('/tasks/{task}/toggle', [KitchenController::class, 'toggleStage'])->name('tasks.toggle');
    Route::post('/checklists/{checklist}/toggle', [KitchenController::class, 'toggleIngredient'])->name('checklists.toggle');
    Route::post('/checklists/{checklist}/approve', [KitchenController::class, 'approveIngredientRequest'])->name('checklists.approve');
    Route::post('/purchases/{purchase}/receive', [KitchenController::class, 'receivePurchase'])->name('purchases.receive');
    Route::post('/notes', [KitchenController::class, 'updateKitchenNotes'])->name('notes.update');
    Route::post('/orders/{order}/status', [KitchenController::class, 'updateOrderStatus'])->name('orders.status');
});

// Employee (Karyawan) Role Routes
Route::middleware(['auth', 'role:karyawan|owner'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [EmployeeController::class, 'dashboard'])->name('dashboard');
    Route::post('/tasks/{task}/status', [EmployeeController::class, 'updateTaskStatus'])->name('tasks.status');
});

Route::middleware(['auth', 'employee_type:packing_qc'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/quality-control', [EmployeeController::class, 'qualityControl'])->name('quality-control.index');
    Route::post('/orders/{order}/quality-control', [EmployeeController::class, 'storeQualityControl'])->name('quality-control.store');
});

Route::middleware(['auth', 'employee_type:pengadaan'])->prefix('employee')->name('employee.')->group(function () {
    Route::post('/purchases', [EmployeeController::class, 'storePurchase'])->name('purchases.store');
});

Route::middleware(['auth', 'employee_type:pengiriman'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/deliveries', [DeliveryController::class, 'index'])->name('deliveries.index');
});

Route::middleware(['auth', 'employee_type:admin_pesanan'])->prefix('employee/admin')->name('employee.admin.')->group(function () {
    Route::get('/orders', [EmployeeOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [EmployeeOrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [EmployeeOrderController::class, 'store'])->name('orders.store');
    Route::get('/capacity', [EmployeeOrderController::class, 'capacity'])->name('capacity.index');
    Route::get('/orders/{order}', [EmployeeOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/confirm', [EmployeeOrderController::class, 'confirm'])->name('orders.confirm');
    Route::post('/orders/{order}/reject', [EmployeeOrderController::class, 'reject'])->name('orders.reject');
    Route::post('/orders/{order}/payments', [EmployeeOrderController::class, 'recordPayment'])->name('orders.payments.store');
    Route::get('/orders/{order}/invoice', [EmployeeOrderController::class, 'invoice'])->name('orders.invoice');
    Route::post('/payments/{payment}/verify', [EmployeeOrderController::class, 'verifyPayment'])->name('payments.verify');
});
