<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\BonController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductDiscountController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PurchaseReturnController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SaleReturnController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SupplierBillController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'ensure-attended'])
    ->name('dashboard');

Route::middleware(['auth', 'ensure-attended'])->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Master Data - Admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('categories', CategoryController::class)->except('show');
        Route::post('/categories/{category}/toggle-active', [CategoryController::class, 'toggleActive'])->name('categories.toggle-active');
        Route::get('/products/template', [ProductController::class, 'downloadTemplate'])->name('products.template');
        Route::get('/products/export', [ProductController::class, 'exportCsv'])->name('products.export');
        Route::post('/products/import', [ProductController::class, 'importCsv'])->name('products.import');
        Route::get('/products/generate-sku', [ProductController::class, 'generateSku'])->name('products.generate-sku');
        Route::resource('products', ProductController::class);
        Route::resource('product-discounts', ProductDiscountController::class)->except(['show']);
        Route::post('/product-discounts/{productDiscount}/toggle-active', [ProductDiscountController::class, 'toggleActive'])->name('product-discounts.toggle-active');
        Route::resource('shifts', App\Http\Controllers\ShiftController::class)->except('show');
        Route::get('/holidays', [\App\Http\Controllers\HolidayController::class, 'index'])->name('holidays.index');
        Route::post('/holidays/weekly', [\App\Http\Controllers\HolidayController::class, 'updateWeekly'])->name('holidays.update-weekly');
        Route::post('/holidays', [\App\Http\Controllers\HolidayController::class, 'store'])->name('holidays.store');
        Route::delete('/holidays/{holiday}', [\App\Http\Controllers\HolidayController::class, 'destroy'])->name('holidays.destroy');
        Route::resource('suppliers', SupplierController::class)->except('show');
        Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
        Route::patch('/customers/{customer}', [CustomerController::class, 'update']);
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
        Route::post('/customers/{customer}/toggle-active', [CustomerController::class, 'toggleActive'])->name('customers.toggle-active');
        Route::resource('employees', EmployeeController::class)->except('show');
        Route::post('/employees/{employee}/toggle-active', [EmployeeController::class, 'toggleActive'])->name('employees.toggle-active');

        // Purchases (Barang Masuk)
        Route::resource('purchases', PurchaseController::class)->only(['index', 'create', 'store', 'show']);

        // Purchase Returns (Retur Pembelian ke Supplier)
        Route::get('/purchase-returns', [PurchaseReturnController::class, 'index'])->name('purchase-returns.index');
        Route::get('/purchases/{purchase}/returns/create', [PurchaseReturnController::class, 'create'])->name('purchase-returns.create');
        Route::post('/purchases/{purchase}/returns', [PurchaseReturnController::class, 'store'])->name('purchase-returns.store');
        Route::get('/purchase-returns/{purchaseReturn}', [PurchaseReturnController::class, 'show'])->name('purchase-returns.show');

        // Supplier Bills (Tagihan & Hutang Pembelian Supplier)
        Route::get('/supplier-bills', [SupplierBillController::class, 'index'])->name('supplier-bills.index');
        Route::get('/supplier-bills/{purchase}', [SupplierBillController::class, 'show'])->name('supplier-bills.show');
        Route::post('/supplier-bills/{purchase}/payments', [SupplierBillController::class, 'storePayment'])->name('supplier-bills.payments.store');

        // Stock
        Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
        Route::get('/stock/export/pdf', [StockController::class, 'exportPdf'])->name('stock.export.pdf');
        Route::get('/stock/export/csv', [StockController::class, 'exportCsv'])->name('stock.export.csv');
        Route::post('/stock/adjust', [StockController::class, 'adjust'])->name('stock.adjust');

        // Sale Returns
        Route::get('/sale-returns', [SaleReturnController::class, 'index'])->name('sale-returns.index');
        Route::get('/sale-returns/create/{sale}', [SaleReturnController::class, 'create'])->name('sale-returns.create');
        Route::post('/sale-returns/{sale}', [SaleReturnController::class, 'store'])->name('sale-returns.store');
        Route::get('/sale-returns/{saleReturn}', [SaleReturnController::class, 'show'])->name('sale-returns.show');

        // Attendance Admin
        Route::get('/attendance/admin', [AttendanceController::class, 'adminIndex'])->name('attendance.admin');

        // Settings
        Route::get('/settings/store', [\App\Http\Controllers\SettingController::class, 'storeIndex'])->name('settings.store');
        Route::post('/settings/store', [\App\Http\Controllers\SettingController::class, 'updateStore'])->name('settings.store.update');
        Route::get('/settings/database', [\App\Http\Controllers\SettingController::class, 'databaseIndex'])->name('settings.database');
        Route::get('/settings/database/backup', [\App\Http\Controllers\SettingController::class, 'backupDatabase'])->name('settings.database.backup');
        Route::post('/settings/database/restore', [\App\Http\Controllers\SettingController::class, 'restoreDatabase'])->name('settings.database.restore');

        // Activity Logs
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    });

    // POS, Customers, Bons & Stock Alerts - Admin & Kasir
    Route::middleware('role:admin|kasir')->group(function () {
        Route::get('/pos', [SaleController::class, 'pos'])->name('pos');
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
        Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
        Route::get('/bons', [BonController::class, 'index'])->name('bons.index');
        Route::get('/bons/{sale}', [BonController::class, 'show'])->name('bons.show');
        Route::post('/bons/{sale}/payments', [BonController::class, 'storePayment'])->name('bons.payments.store');
        Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
        Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
        Route::get('/sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');
        Route::get('/stock/monitor', [StockController::class, 'monitor'])->name('stock.monitor');
        Route::get('/stock/monitor/export/pdf', [StockController::class, 'exportMonitorPdf'])->name('stock.monitor.export.pdf');
        Route::get('/stock/monitor/export/csv', [StockController::class, 'exportMonitorCsv'])->name('stock.monitor.export.csv');
        Route::get('/stock/low', [StockController::class, 'lowStock'])->name('stock.low');
    });

    // Attendance - All authenticated users with employee data
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/clock', [AttendanceController::class, 'clock'])->name('attendance.clock');
    Route::post('/attendance/clock-in', [AttendanceController::class, 'clockIn'])->name('attendance.clock-in');
    Route::post('/attendance/clock-out', [AttendanceController::class, 'clockOut'])->name('attendance.clock-out');

    // Leave Requests
    Route::get('/leave-requests', [LeaveRequestController::class, 'index'])->name('leave-requests.index');
    Route::get('/leave-requests/create', [LeaveRequestController::class, 'create'])->name('leave-requests.create');
    Route::post('/leave-requests', [LeaveRequestController::class, 'store'])->name('leave-requests.store');
    Route::post('/leave-requests/{leaveRequest}/cancel', [LeaveRequestController::class, 'cancel'])->name('leave-requests.cancel');
    Route::post('/leave-requests/{leaveRequest}/approve', [LeaveRequestController::class, 'approve'])->name('leave-requests.approve')->middleware('role:admin|manager');
    Route::post('/leave-requests/{leaveRequest}/reject', [LeaveRequestController::class, 'reject'])->name('leave-requests.reject')->middleware('role:admin|manager');

    // Reports - Admin & Manager & Kasir (Kasir only sees their own sales)
    Route::middleware('role:admin|manager|kasir')->prefix('reports')->group(function () {
        Route::get('/sales', [ReportController::class, 'sales'])->name('reports.sales');
    });

    Route::middleware('role:admin|manager')->prefix('reports')->group(function () {
        Route::get('/profit-loss', [ReportController::class, 'profitLoss'])->name('reports.profit-loss');
        Route::get('/stock', [ReportController::class, 'stock'])->name('reports.stock');
        Route::get('/attendance', [ReportController::class, 'attendance'])->name('reports.attendance');
        Route::get('/attendance/{employee}', [ReportController::class, 'attendanceDetail'])->name('reports.attendance.detail');
        Route::get('/price-change', [ReportController::class, 'priceChange'])->name('reports.price-change');
        Route::post('/price-change/sync-master', [ReportController::class, 'syncMasterPrice'])->name('reports.sync-master-price');
    });
});

require __DIR__.'/auth.php';
