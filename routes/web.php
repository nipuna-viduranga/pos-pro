<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\RefundController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\CashSessionController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

require __DIR__.'/auth.php';

Route::post('logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/switch-branch', [DashboardController::class, 'switchBranch'])->name('dashboard.switchBranch');

    // POS
    Route::get('/pos', [SaleController::class, 'pos'])->name('pos');
    Route::post('/pos/products/search', [ProductController::class, 'search'])->name('pos.search');

    // Cash Sessions
    Route::get('/cash-sessions/check', [CashSessionController::class, 'check'])->name('cash-sessions.check');
    Route::get('/cash-sessions/stats', [CashSessionController::class, 'stats'])->name('cash-sessions.stats');
    Route::post('/cash-sessions/start', [CashSessionController::class, 'start'])->name('cash-sessions.start');
    Route::post('/cash-sessions/end', [CashSessionController::class, 'end'])->name('cash-sessions.end');

    // Products
    Route::resource('products', ProductController::class);
    Route::post('/products/{product}/adjust-stock', [ProductController::class, 'adjustStock'])->name('products.adjustStock');
    Route::get('/products/{product}/barcode', [ProductController::class, 'barcode'])->name('products.barcode');

    // Categories
    Route::resource('categories', CategoryController::class)->except(['show', 'edit', 'create']);

    // Suppliers
    Route::resource('suppliers', SupplierController::class)->except(['show', 'edit', 'create']);

    // Sales
    Route::resource('sales', SaleController::class)->except(['edit', 'update', 'destroy']);
    Route::get('/sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');
    Route::get('/sales/{sale}/json', [SaleController::class, 'receiptJson'])->name('sales.json');
    Route::get('/sales/{sale}/pdf', [SaleController::class, 'downloadPdf'])->name('sales.pdf');
    Route::get('/sales/{sale}/reprint', [SaleController::class, 'reprint'])->name('sales.reprint');

    // Purchases (GRN)
    Route::resource('purchases', PurchaseController::class)->except(['edit', 'update', 'destroy']);

    // Refunds
    Route::get('/refunds', [RefundController::class, 'index'])->name('refunds.index');
    Route::get('/refunds/create', [RefundController::class, 'create'])->name('refunds.create');
    Route::post('/refunds', [RefundController::class, 'store'])->name('refunds.store');
    Route::get('/refunds/{refund}', [RefundController::class, 'show'])->name('refunds.show');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
    Route::get('/reports/profit', [ReportController::class, 'profit'])->name('reports.profit');
    Route::get('/reports/daily/pdf', [ReportController::class, 'exportPdf'])->name('reports.daily.pdf');

    // Branches (admin only)
    Route::resource('branches', BranchController::class)->except(['show']);
    Route::get('/branches/{branch}/settings', [BranchController::class, 'settings'])->name('branches.settings');
    Route::put('/branches/{branch}/settings', [BranchController::class, 'updateSettings'])->name('branches.settings.update');

    // Users (admin only)
    Route::resource('users', UserController::class)->except('show');

    // Profile
    Route::view('profile', 'profile')->name('profile.edit');

    // Language Switcher
    Route::get('/lang/{locale}', function ($locale) {
        if (in_array($locale, ['en', 'si', 'ta'])) {
            session()->put('locale', $locale);
        }
        return back();
    })->name('lang.switch');
});
