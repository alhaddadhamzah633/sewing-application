<?php

use Illuminate\Support\Facades\Route;

// ============================================
// Controllers Imports
// ============================================

// Authentication & Dashboard
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

// Sewing Management
use App\Http\Controllers\DetailInvoiceController;
use App\Http\Controllers\DetailTypeController;
use App\Http\Controllers\CutterController;
use App\Http\Controllers\TailorController;
use App\Http\Controllers\EmbroideryTypeController;
use App\Http\Controllers\ModelTypeController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\MeasurementEncodingController;
use App\Http\Controllers\LengthEncodingController;
use App\Http\Controllers\AccessoryTypeController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\OrderMeasurementController;
use App\Http\Controllers\OrderItemImageController;
use App\Http\Controllers\OrderAccessoryController;
use App\Http\Controllers\InvoicePaymentWebController;
use App\Http\Controllers\SalesInvoiceController;
use App\Http\Controllers\SalesInvoicePostingController;
use App\Http\Controllers\SalesInvoiceStockController;
use App\Http\Controllers\SalesStockIssueController;

// Inventory Management
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\ItemGroupController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PurchaseInvoiceController;
use App\Http\Controllers\InventoryTransactionController;
use App\Http\Controllers\InventoryBalanceController;
use App\Http\Controllers\InventoryReportController;
use App\Http\Controllers\StockTransferController;
use App\Http\Controllers\StockCountController;
use App\Http\Controllers\ProductionMaterialIssueController;
use App\Http\Controllers\ProductionReceiptController;
use App\Http\Controllers\Inventory\OpeningBalanceController as InventoryOpeningBalanceController;

// Accounting Management
use App\Http\Controllers\AccountTypeController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CashBoxController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ExpenseTypeController;
use App\Http\Controllers\OperationTypeController;
use App\Http\Controllers\CostCenterController;
use App\Http\Controllers\FiscalYearController;
use App\Http\Controllers\JournalEntryController;
use App\Http\Controllers\OpeningBalanceController;
use App\Http\Controllers\SettingController;

// System Management
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\AuditTrailController;

// Reports & Print
use App\Http\Controllers\PrintController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\FinancialReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ============================================
// مُساعِد لبناء CRUD مع صلاحيات perm:module.action
// ============================================
$crud = function (string $uri, string $name, string $controller, string $perm, string $param) {
    Route::get($uri, [$controller, 'index'])->name("$name.index")->middleware("perm:$perm.read");
    Route::get("$uri/create", [$controller, 'create'])->name("$name.create")->middleware("perm:$perm.create");
    Route::post($uri, [$controller, 'store'])->name("$name.store")->middleware("perm:$perm.create");
    Route::get("$uri/{" . $param . "}", [$controller, 'show'])->name("$name.show")->middleware("perm:$perm.read");
    Route::get("$uri/{" . $param . "}/edit", [$controller, 'edit'])->name("$name.edit")->middleware("perm:$perm.update");
    Route::match(['put', 'patch'], "$uri/{" . $param . "}", [$controller, 'update'])
        ->name("$name.update")
        ->middleware("perm:$perm.update");
    Route::delete("$uri/{" . $param . "}", [$controller, 'destroy'])->name("$name.destroy")->middleware("perm:$perm.delete");
};

// ============================================
// طباعة وتقارير PDF
// ============================================
Route::get('/prints/measurements/pdf/{id}', [PrintController::class, 'measurementsPdf'])
    ->whereNumber('id')
    ->name('prints.measurements.pdf');

Route::get('/prints/measurements-mpdf/{id}', [PdfController::class, 'measurementsPdf'])
    ->whereNumber('id')
    ->name('prints.measurements.mpdf');

Route::get('/prints/detail-invoice/pdf/{id}', [PdfController::class, 'detailInvoicePdf'])
    ->whereNumber('id')
    ->name('prints.detail-invoice.pdf')
    ->middleware('auth');

Route::view('/prints/measurements/view', 'prints.measurements')
    ->name('prints.measurements.view');

// ============================================
// المصادقة (Authentication)
// ============================================
Route::get('/', function () {
    return view('auth.login');
})->name('home');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ============================================
// Routes المحمية (بعد تسجيل الدخول)
// ============================================
Route::middleware(['auth'])->group(function () use ($crud) {

    // ============================================
    // لوحة التحكم والملف الشخصي
    // ============================================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // ============================================
    // إعدادات النظام
    // ============================================
    Route::get('/settings/accounts', [SettingController::class, 'index'])
        ->name('settings.accounts.index')
        ->middleware('perm:settings.read');

    Route::post('/settings/accounts', [SettingController::class, 'update'])
        ->name('settings.accounts.update')
        ->middleware('perm:settings.update');

    // ============================================
    // إدارة الخياطة
    // ============================================
    
    // فواتير التفصيل
    $crud('detail-invoices', 'detail-invoices', DetailInvoiceController::class, 'detail_invoices', 'detail_invoice');

    // تحويل فاتورة التفصيل إلى فاتورة بيع
    Route::post('detail-invoices/{detail_invoice}/generate-sales-invoice', [SalesInvoiceController::class, 'generateFromDetailInvoice'])
        ->name('detail-invoices.generate-sales-invoice')
        ->middleware('perm:detail_invoices.update');

    // تحويل محاسبي لفاتورة التفصيل
    Route::post('detail-invoices/{detail_invoice}/transfer-accounting', [SalesInvoicePostingController::class, 'transfer'])
        ->name('detail-invoices.transfer-accounting')
        ->middleware('perm:detail_invoices.update');

    // مدفوعات فواتير التفصيل
    Route::prefix('detail-invoices/{invoice}/payments')->name('detail-invoices.payments.')->group(function () {
        Route::get('/', [InvoicePaymentWebController::class, 'index'])
            ->name('index')
            ->middleware('perm:detail_invoices.read');
        Route::post('/', [InvoicePaymentWebController::class, 'store'])
            ->name('store')
            ->middleware('perm:detail_invoices.update');
        Route::put('/{payment}', [InvoicePaymentWebController::class, 'update'])
            ->name('update')
            ->middleware('perm:detail_invoices.update');
        Route::post('/{payment}/cancel', [InvoicePaymentWebController::class, 'cancel'])
            ->name('cancel')
            ->middleware('perm:detail_invoices.update');
        Route::delete('/{payment}', [InvoicePaymentWebController::class, 'destroy'])
            ->name('destroy')
            ->middleware('perm:detail_invoices.delete');
    });

    // فواتير البيع
    Route::get('sales-invoices', [SalesInvoiceController::class, 'index'])
        ->name('sales-invoices.index')
        ->middleware('perm:sales_invoices.read');
    Route::get('sales-invoices/{sales_invoice}', [SalesInvoiceController::class, 'show'])
        ->name('sales-invoices.show')
        ->middleware('perm:sales_invoices.read');
    Route::post('sales-invoices/{sales_invoice}/transfer-accounting', [SalesInvoiceController::class, 'transferAccounting'])
        ->name('sales-invoices.transfer-accounting')
        ->middleware('perm:journal_entries.create');
    Route::post('sales-invoices/{sales_invoice}/issue-stock', [SalesInvoiceStockController::class, 'issue'])
        ->name('sales-invoices.issue-stock')
        ->middleware('perm:inventory_transactions.create');

    // أنواع التفصيل
    $crud('detail-types', 'detail-types', DetailTypeController::class, 'detail_types', 'detailType');
    Route::post('detail-types/{id}/restore', [DetailTypeController::class, 'restore'])
        ->name('detail-types.restore')
        ->middleware('perm:detail_types.update');

    // القصاصين
    $crud('cutters', 'cutters', CutterController::class, 'cutters', 'cutter');
    Route::post('cutters/{id}/restore', [CutterController::class, 'restore'])
        ->name('cutters.restore')
        ->middleware('perm:cutters.update');

    // الخياطين
    $crud('tailors', 'tailors', TailorController::class, 'tailors', 'tailor');
    Route::post('tailors/{id}/restore', [TailorController::class, 'restore'])
        ->name('tailors.restore')
        ->middleware('perm:tailors.update');

    // أنواع التطريز
    $crud('embroidery-types', 'embroidery-types', EmbroideryTypeController::class, 'embroidery_types', 'embroideryType');
    Route::post('embroidery-types/{id}/restore', [EmbroideryTypeController::class, 'restore'])
        ->name('embroidery-types.restore')
        ->middleware('perm:embroidery_types.update');

    // أنواع الموديلات
    $crud('model-types', 'model-types', ModelTypeController::class, 'model_types', 'modelType');
    Route::post('model-types/{id}/restore', [ModelTypeController::class, 'restore'])
        ->name('model-types.restore')
        ->middleware('perm:model_types.update');

    // صور الموديلات
    $crud('model-images', 'model-images', ImageController::class, 'images', 'image');
    Route::post('model-images/{id}/restore', [ImageController::class, 'restore'])
        ->name('model-images.restore')
        ->middleware('perm:images.update');

    // ترميز القياسات
    $crud('measurement-encodings', 'measurement-encodings', MeasurementEncodingController::class, 'measurement_encodings', 'measurementEncoding');
    Route::post('measurement-encodings/{id}/restore', [MeasurementEncodingController::class, 'restore'])
        ->name('measurement-encodings.restore')
        ->middleware('perm:measurement_encodings.update');

    // ترميز الأطوال
    $crud('length-encodings', 'length-encodings', LengthEncodingController::class, 'length_encodings', 'lengthEncoding');
    Route::post('length-encodings/{id}/restore', [LengthEncodingController::class, 'restore'])
        ->name('length-encodings.restore')
        ->middleware('perm:length_encodings.update');

    // أنواع الإكسسوارات
    $crud('accessory-types', 'accessory-types', AccessoryTypeController::class, 'accessory_types', 'accessoryType');
    Route::patch('accessory-types/{accessoryType}/toggle', [AccessoryTypeController::class, 'toggle'])
        ->name('accessory-types.toggle')
        ->middleware('perm:accessory_types.update');
    Route::post('accessory-types/{id}/restore', [AccessoryTypeController::class, 'restore'])
        ->name('accessory-types.restore')
        ->middleware('perm:accessory_types.update');

    // عناصر الطلب (Order Items)
    Route::get('/order-items/create', [OrderItemController::class, 'create'])->name('order-items.create');
    Route::post('/order-items', [OrderItemController::class, 'store'])->name('order-items.store');
    Route::get('/order-items/{id}/edit', [OrderItemController::class, 'edit'])->name('order-items.edit');
    Route::put('/order-items/{id}', [OrderItemController::class, 'update'])->name('order-items.update');
    Route::get('/order-items/{id}', [OrderItemController::class, 'show'])->name('order-items.show');
    Route::delete('/order-items/{id}', [OrderItemController::class, 'destroy'])->name('order-items.destroy');
    Route::get('/order-items/get-next-number', [OrderItemController::class, 'getNextOrderNumberApi'])
        ->name('order-items.get-next-number');

    // إكسسوارات الطلب
    Route::get('order-items/{order}/accessories/create', [OrderAccessoryController::class, 'create'])
        ->name('order-items.accessories.create');
    Route::post('order-items/accessories/store', [OrderAccessoryController::class, 'store'])
        ->name('order-items.accessories.store');
    Route::get('order-items/accessories/{accessory}/edit', [OrderAccessoryController::class, 'editForm'])
        ->name('order-items.accessories.edit');
    Route::delete('order-items/accessories/{id}', [OrderAccessoryController::class, 'destroy'])
        ->name('order-items.accessories.destroy');

    // راوت AJAX للإكسسوارات
    Route::prefix('order-accessories')->name('order-accessories.')->group(function () {
        Route::post('/store', [OrderAccessoryController::class, 'store'])->name('store');
        Route::post('/update', [OrderAccessoryController::class, 'update'])->name('update');
        Route::get('/{id}/edit', [OrderAccessoryController::class, 'edit'])->name('edit');
        Route::delete('/{id}/delete', [OrderAccessoryController::class, 'destroy'])->name('delete');
    });

    // ============================================
    // إدارة المخزون
    // ============================================
    
    // المستودعات
    $crud('warehouses', 'warehouses', WarehouseController::class, 'warehouses', 'warehouse');

    // مجموعات الأصناف
    $crud('item-groups', 'item-groups', ItemGroupController::class, 'item_groups', 'itemGroup');
    Route::post('item-groups/{id}/restore', [ItemGroupController::class, 'restore'])
        ->name('item-groups.restore')
        ->middleware('perm:item_groups.update');

    // الأصناف
    $crud('items', 'items', ItemController::class, 'items', 'item');
    Route::post('items/{id}/restore', [ItemController::class, 'restore'])
        ->name('items.restore')
        ->middleware('perm:items.update');

    // الرصيد الافتتاحي للمخزون
    Route::prefix('inventory/opening-balance')->name('inventory.opening-balance.')->group(function () {
        Route::get('/', [InventoryOpeningBalanceController::class, 'index'])
            ->name('index')
            ->middleware('perm:inventory_opening_balance.read');
        Route::post('/', [InventoryOpeningBalanceController::class, 'store'])
            ->name('store')
            ->middleware('perm:inventory_opening_balance.create');
        Route::get('/report', [InventoryOpeningBalanceController::class, 'report'])
            ->name('report')
            ->middleware('perm:inventory_opening_balance.read');
        Route::delete('/', [InventoryOpeningBalanceController::class, 'destroy'])
            ->name('destroy')
            ->middleware('perm:inventory_opening_balance.delete');
        Route::get('/export', [InventoryOpeningBalanceController::class, 'export'])
            ->name('export')
            ->middleware('perm:inventory_opening_balance.read');
        Route::post('/import', [InventoryOpeningBalanceController::class, 'import'])
            ->name('import')
            ->middleware('perm:inventory_opening_balance.create');
    });

    // فواتير الشراء
    $crud('purchase-invoices', 'purchase-invoices', PurchaseInvoiceController::class, 'purchase_invoices', 'purchase_invoice');
    Route::post('purchase-invoices/{purchase_invoice}/approve', [PurchaseInvoiceController::class, 'approve'])
        ->name('purchase-invoices.approve')
        ->middleware('perm:purchase_invoices.update');
    Route::post('purchase-invoices/{purchase_invoice}/receive', [PurchaseInvoiceController::class, 'receive'])
        ->name('purchase-invoices.receive')
        ->middleware('perm:purchase_invoices.update');
    Route::post('purchase-invoices/{purchase_invoice}/cancel', [PurchaseInvoiceController::class, 'cancel'])
        ->name('purchase-invoices.cancel')
        ->middleware('perm:purchase_invoices.update');

    // حركات المخزون
    Route::get('inventory-transactions', [InventoryTransactionController::class, 'index'])
        ->name('inventory-transactions.index')
        ->middleware('perm:inventory_transactions.read');
    Route::get('inventory-transactions/{inventory_transaction}', [InventoryTransactionController::class, 'show'])
        ->name('inventory-transactions.show')
        ->middleware('perm:inventory_transactions.read');

    // أرصدة المخزون
    Route::get('inventory-balances', [InventoryBalanceController::class, 'index'])
        ->name('inventory-balances.index')
        ->middleware('perm:inventory_balances.read');
    Route::get('inventory-balances/{inventory_balance}', [InventoryBalanceController::class, 'show'])
        ->name('inventory-balances.show')
        ->middleware('perm:inventory_balances.read');
    Route::post('inventory-balances/{inventory_balance}/update-min-stock', [InventoryBalanceController::class, 'updateMinStock'])
        ->name('inventory-balances.update-min-stock')
        ->middleware('perm:inventory_balances.update');
    Route::get('inventory-balances/export', [InventoryBalanceController::class, 'export'])
        ->name('inventory-balances.export')
        ->middleware('perm:inventory_balances.export');

    // تحويلات المخزون
    Route::prefix('stock-transfers')->name('stock-transfers.')->group(function () {
        Route::get('/', [StockTransferController::class, 'index'])->name('index')
            ->middleware('perm:stock_transfers.read');
        Route::get('/create', [StockTransferController::class, 'create'])->name('create')
            ->middleware('perm:stock_transfers.create');
        Route::post('/', [StockTransferController::class, 'store'])->name('store')
            ->middleware('perm:stock_transfers.create');
        Route::get('/{stockTransfer}', [StockTransferController::class, 'show'])->name('show')
            ->middleware('perm:stock_transfers.read');
        Route::delete('/{stockTransfer}', [StockTransferController::class, 'cancel'])->name('cancel')
            ->middleware('perm:stock_transfers.delete');
    });

    // جرد المخزون
    Route::prefix('stock-count')->name('stock-count.')->group(function () {
        Route::get('/', [StockCountController::class, 'index'])->name('index')
            ->middleware('perm:stock_count.read');
        Route::post('/create-session', [StockCountController::class, 'createSession'])->name('create-session')
            ->middleware('perm:stock_count.create');
        Route::get('/session/{sessionId}', [StockCountController::class, 'session'])->name('session')
            ->middleware('perm:stock_count.read');
        Route::post('/{sessionId}/update', [StockCountController::class, 'updateCount'])->name('update-count')
            ->middleware('perm:stock_count.update');
        Route::get('/{sessionId}/finalize', [StockCountController::class, 'finalizeSession'])->name('finalize-session')
            ->middleware('perm:stock_count.update');
        Route::get('/{sessionId}/cancel', [StockCountController::class, 'cancelSession'])->name('cancel-session')
            ->middleware('perm:stock_count.delete');
        Route::get('/{sessionId}/report', [StockCountController::class, 'report'])->name('report')
            ->middleware('perm:stock_count.read');
    });

    // تقارير المخزون
    Route::prefix('inventory-reports')->name('inventory-reports.')->group(function () {
        Route::get('/', [InventoryReportController::class, 'index'])->name('index')
            ->middleware('perm:reports.inventory');
        Route::get('/low-stock', [InventoryReportController::class, 'lowStock'])->name('low-stock')
            ->middleware('perm:reports.inventory');
        Route::get('/valuation', [InventoryReportController::class, 'valuation'])->name('valuation')
            ->middleware('perm:reports.inventory');
        Route::get('/item-movement', [InventoryReportController::class, 'itemMovement'])->name('item-movement')
            ->middleware('perm:reports.inventory');
        Route::get('/summary', [InventoryReportController::class, 'summary'])->name('summary')
            ->middleware('perm:reports.inventory');
        Route::get('/export/{reportType}', [InventoryReportController::class, 'export'])->name('export')
            ->middleware('perm:reports.inventory');
    });

    // صرف المواد للإنتاج
    Route::prefix('production/material-issue')->name('production.material-issue.')->group(function () {
        Route::get('/order-item/{orderItem}/create', [ProductionMaterialIssueController::class, 'create'])
            ->name('create')->middleware('perm:inventory_transactions.create');
        Route::post('/order-item/{orderItem}', [ProductionMaterialIssueController::class, 'store'])
            ->name('store')->middleware('perm:inventory_transactions.create');
        Route::post('/order-item/{orderItem}/cancel', [ProductionMaterialIssueController::class, 'cancel'])
            ->name('cancel')->middleware('perm:inventory_transactions.update');
        Route::get('/report', [ProductionMaterialIssueController::class, 'report'])
            ->name('report')->middleware('perm:reports.inventory');
    });

    // استلام منتج نهائي من الإنتاج (إيصال إنتاج)
    Route::prefix('production/receipt')->name('production.receipt.')->group(function () {
        Route::get('/order-item/{orderItem}/create', [ProductionReceiptController::class, 'create'])
            ->name('create')->middleware('perm:inventory_transactions.create');
        Route::post('/order-item/{orderItem}', [ProductionReceiptController::class, 'store'])
            ->name('store')->middleware('perm:inventory_transactions.create');
    });

    // صرف المنتجات النهائية للمبيعات
    Route::prefix('sales/stock-issue')->name('sales.stock-issue.')->group(function () {
        Route::get('/detail-invoice/{detailInvoice}/create', [SalesStockIssueController::class, 'create'])
            ->name('create')->middleware('perm:inventory_transactions.create');
        Route::post('/detail-invoice/{detailInvoice}', [SalesStockIssueController::class, 'store'])
            ->name('store')->middleware('perm:inventory_transactions.create');
        Route::post('/detail-invoice/{detailInvoice}/cancel', [SalesStockIssueController::class, 'cancel'])
            ->name('cancel')->middleware('perm:inventory_transactions.update');
        Route::get('/report', [SalesStockIssueController::class, 'report'])
            ->name('report')->middleware('perm:reports.inventory');
        Route::get('/report/export', [SalesStockIssueController::class, 'export'])
            ->name('export')->middleware('perm:reports.inventory');
    });

    // ============================================
    // إدارة الحسابات
    // ============================================
    
    // أنواع الحسابات
    $crud('account-types', 'account-types', AccountTypeController::class, 'account_types', 'accountType');
    Route::post('account-types/{id}/restore', [AccountTypeController::class, 'restore'])
        ->name('account-types.restore')
        ->middleware('perm:account_types.update');

    // دليل الحسابات
    Route::get('accounts/next-code', [AccountController::class, 'nextCode'])
        ->name('accounts.next-code')
        ->middleware('perm:accounts.create');
    Route::get('accounts/export', [AccountController::class, 'export'])
        ->name('accounts.export')
        ->middleware('perm:accounts.read');
    Route::post('accounts/import', [AccountController::class, 'import'])
        ->name('accounts.import')
        ->middleware('perm:accounts.create');
    $crud('accounts', 'accounts', AccountController::class, 'accounts', 'account');
    Route::post('accounts/{id}/restore', [AccountController::class, 'restore'])
        ->name('accounts.restore')
        ->middleware('perm:accounts.update');

    // الصناديق/البنوك
    $crud('cashboxes', 'cashboxes', CashBoxController::class, 'cashboxes', 'cashbox');
    Route::post('cashboxes/{id}/restore', [CashBoxController::class, 'restore'])
        ->name('cashboxes.restore')
        ->middleware('perm:cashboxes.update');

    // العملات
    $crud('currencies', 'currencies', CurrencyController::class, 'currencies', 'currency');
    Route::post('currencies/{id}/restore', [CurrencyController::class, 'restore'])
        ->name('currencies.restore')
        ->middleware('perm:currencies.update');

    // طرق الدفع
    $crud('payment-methods', 'payment-methods', PaymentMethodController::class, 'payment_methods', 'paymentMethod');
    Route::post('payment-methods/{id}/restore', [PaymentMethodController::class, 'restore'])
        ->name('payment-methods.restore')
        ->middleware('perm:payment_methods.update');

    // العملاء
    $crud('customers', 'customers', CustomerController::class, 'customers', 'customer');
    Route::post('customers/{id}/restore', [CustomerController::class, 'restore'])
        ->name('customers.restore')
        ->middleware('perm:customers.update');

    // الموردين
    $crud('suppliers', 'suppliers', SupplierController::class, 'suppliers', 'supplier');
    Route::post('suppliers/{id}/restore', [SupplierController::class, 'restore'])
        ->name('suppliers.restore')
        ->middleware('perm:suppliers.update');

    // الموظفين
    $crud('employees', 'employees', EmployeeController::class, 'employees', 'employee');
    Route::post('employees/{id}/restore', [EmployeeController::class, 'restore'])
        ->name('employees.restore')
        ->middleware('perm:employees.update');

    // أنواع المصروفات
    $crud('expense-types', 'expense-types', ExpenseTypeController::class, 'expense_types', 'expenseType');
    Route::post('expense-types/{id}/restore', [ExpenseTypeController::class, 'restore'])
        ->name('expense-types.restore')
        ->middleware('perm:expense_types.update');

    // أنواع العمليات المحاسبية
    $crud('operation-types', 'operation-types', OperationTypeController::class, 'operation_types', 'operationType');
    Route::post('operation-types/{id}/restore', [OperationTypeController::class, 'restore'])
        ->name('operation-types.restore')
        ->middleware('perm:operation_types.update');

    // مراكز التكلفة
    $crud('cost-centers', 'cost-centers', CostCenterController::class, 'cost_centers', 'costCenter');
    Route::post('cost-centers/{id}/restore', [CostCenterController::class, 'restore'])
        ->name('cost-centers.restore')
        ->middleware('perm:cost_centers.update');

    // السنوات المالية
    $crud('fiscal-years', 'fiscal-years', FiscalYearController::class, 'fiscal_years', 'fiscalYear');
    Route::post('fiscal-years/{fiscalYear}/activate', [FiscalYearController::class, 'activate'])
        ->name('fiscal-years.activate')
        ->middleware('perm:fiscal_years.update');
    Route::post('fiscal-years/{fiscalYear}/close', [FiscalYearController::class, 'close'])
        ->name('fiscal-years.close')
        ->middleware('perm:fiscal_years.update');

    // قيود اليومية
    $crud('journal-entries', 'journal-entries', JournalEntryController::class, 'journal_entries', 'journalEntry');
    Route::post('journal-entries/{id}/restore', [JournalEntryController::class, 'restore'])
        ->name('journal-entries.restore')
        ->middleware('perm:journal_entries.update');
    Route::post('journal-entries/{id}/post', [JournalEntryController::class, 'post'])
        ->name('journal-entries.post')
        ->middleware('perm:journal_entries.post');
    Route::post('journal-entries/{id}/unpost', [JournalEntryController::class, 'unpost'])
        ->name('journal-entries.unpost')
        ->middleware('perm:journal_entries.unpost');

    // الرصيد الافتتاحي المحاسبي
    Route::get('opening-balance', [OpeningBalanceController::class, 'create'])
        ->name('opening_balance.create')
        ->middleware('perm:opening_balance.read');
    Route::post('opening-balance', [OpeningBalanceController::class, 'store'])
        ->name('opening_balance.store')
        ->middleware('perm:opening_balance.create');
    Route::get('opening-balance/export', [OpeningBalanceController::class, 'export'])
        ->name('opening_balance.export')
        ->middleware('perm:opening_balance.read');
    Route::post('opening-balance/import', [OpeningBalanceController::class, 'import'])
        ->name('opening_balance.import')
        ->middleware('perm:opening_balance.create');
    Route::get('opening-balance/{id}', [OpeningBalanceController::class, 'show'])
        ->name('opening_balance.show')
        ->whereNumber('id')
        ->middleware('perm:opening_balance.read');
    Route::post('opening-balance/{id}/post', [OpeningBalanceController::class, 'post'])
        ->name('opening_balance.post')
        ->whereNumber('id')
        ->middleware('perm:opening_balance.create');

    // التقارير المالية (المحاسبية)
    Route::get('reports/financial', [FinancialReportController::class, 'index'])
        ->name('reports.financial')
        ->middleware('perm:reports.accounting');
    Route::get('reports/financial/sales-cost-margin', [FinancialReportController::class, 'salesCostMargin'])
        ->name('reports.financial.sales-cost-margin')
        ->middleware('perm:reports.accounting');

    // ============================================
    // إدارة النظام والصلاحيات
    // ============================================
    
    // المستخدمون
    $crud('users', 'users', UserController::class, 'users', 'user');

    // الأدوار
    $crud('roles', 'roles', RoleController::class, 'roles', 'role');
    Route::patch('roles/{role}/activate', [RoleController::class, 'activate'])
        ->name('roles.activate')
        ->middleware('perm:roles.update');
    Route::patch('roles/{role}/deactivate', [RoleController::class, 'deactivate'])
        ->name('roles.deactivate')
        ->middleware('perm:roles.update');
    Route::patch('roles/{role}/permissions', [RoleController::class, 'updatePermissions'])
        ->name('roles.permissions.update')
        ->middleware('perm:roles.update');

    // الصلاحيات
    $crud('permissions', 'permissions', PermissionController::class, 'permissions', 'permission');
    Route::patch('permissions/{permission}/activate', [PermissionController::class, 'activate'])
        ->name('permissions.activate')
        ->middleware('perm:permissions.update');
    Route::patch('permissions/{permission}/deactivate', [PermissionController::class, 'deactivate'])
        ->name('permissions.deactivate')
        ->middleware('perm:permissions.update');

    // الفروع
    $crud('branches', 'branches', BranchController::class, 'branches', 'branch');
    Route::post('branches/{id}/restore', [BranchController::class, 'restore'])
        ->name('branches.restore')
        ->middleware('perm:branches.update');

    // الشركات
    $crud('companies', 'companies', CompanyController::class, 'companies', 'company');
    Route::post('companies/{id}/restore', [CompanyController::class, 'restore'])
        ->name('companies.restore')
        ->middleware('perm:companies.update');

    // سجلات التدقيق
    Route::get('audit-trails', [AuditTrailController::class, 'index'])
        ->name('audit-trails.index')
        ->middleware('perm:audit_trails.read');
    Route::get('audit-trails/{auditTrail}', [AuditTrailController::class, 'show'])
        ->name('audit-trails.show')
        ->middleware('perm:audit_trails.read');
    Route::delete('audit-trails/{auditTrail}', [AuditTrailController::class, 'destroy'])
        ->name('audit-trails.destroy')
        ->middleware('perm:audit_trails.delete');
    Route::get('audit-trails-export', [AuditTrailController::class, 'export'])
        ->name('audit-trails.export')
        ->middleware('perm:audit_trails.read');
    Route::post('audit-trails-clean', [AuditTrailController::class, 'cleanup'])
        ->name('audit-trails.cleanup')
        ->middleware('perm:audit_trails.delete');

}); // ← إغلاق مجموعة auth middleware

// ============================================
// Routes خارج المصادقة (API / موبايل)
// ============================================

// حفظ القياسات
Route::post('/order-measurements', [OrderMeasurementController::class, 'store'])
    ->name('order-measurements.store');

// حفظ صور الموديل
Route::post('/order-model-images', [OrderItemImageController::class, 'store'])
    ->name('order-model-images.store');

// عرض الصور من التخزين
Route::get('images/file/{filename}', [ImageController::class, 'show'])
    ->name('images.show');

Route::get('/uploads/{filename}', [ImageController::class, 'show'])
    ->where('filename', '[^/]+');