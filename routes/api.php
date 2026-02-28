<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\CompanyController;
use App\Http\Controllers\API\CurrencyController;
use App\Http\Controllers\API\CustomerController;
use App\Http\Controllers\API\DetailTypeController;
use App\Http\Controllers\API\SupplierController;
use App\Http\Controllers\API\ModelController;
use App\Http\Controllers\API\ImageController;
use App\Http\Controllers\API\CashBoxController;
use App\Http\Controllers\API\TailorController;
use App\Http\Controllers\API\CutterController;
use App\Http\Controllers\API\BranchController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\InvoicePaymentController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PaymentMethodController;
use App\Http\Controllers\API\LengthEncodingController;
use App\Http\Controllers\API\ItemGroupController;
use App\Http\Controllers\API\ItemController;
use App\Http\Controllers\API\EmployeeController;
use App\Http\Controllers\API\ExpenseTypeController;
use App\Http\Controllers\API\MeasurementEncodingController;
use App\Http\Controllers\API\EmbroideryTypeController;
use App\Http\Controllers\API\AccessoryTypeController;
use App\Http\Controllers\API\DetailInvoiceController;
use App\Http\Controllers\API\OrderItemController;
use App\Http\Controllers\API\OrderMeasurementController;
use App\Http\Controllers\API\OrderItemImageController;
use App\Http\Controllers\API\OrderAccessoryController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::apiResource('users',UserController::class);
Route::get('/company', [CompanyController::class, 'show']);
Route::post('/company', [CompanyController::class, 'store']);
Route::post('/company/{id}', [CompanyController::class, 'update']);
// مسارات العملات
    Route::get('/currencies', [CurrencyController::class, 'index']);
    Route::post('/currencies', [CurrencyController::class, 'store']);
    Route::get('/currencies/{currency}', [CurrencyController::class, 'show']);
    Route::put('/currencies/{currency}', [CurrencyController::class, 'update']);
    Route::delete('/currencies/{currency}', [CurrencyController::class, 'destroy']);
    Route::get('/currencies/local/active', [CurrencyController::class, 'getLocalActive']);

    Route::apiResource('customers', CustomerController::class);
    Route::apiResource('detail-types', DetailTypeController::class);
    Route::apiResource('suppliers', SupplierController::class);
    Route::apiResource('models', ModelController::class);
    Route::get('getmodels', [ImageController::class, 'getModelsForSelect']);
    Route::apiResource('images', ImageController::class)->except(['index','update']);
    Route::post('/images/{id}', [ImageController::class, 'update']);
    Route::apiResource('cash-boxes', CashBoxController::class);
    Route::apiResource('tailors', TailorController::class);
    Route::apiResource('cutters', CutterController::class);
    Route::apiResource('branches',BranchController::class)->except(['update']);
    Route::post('/branches/{id}', [BranchController::class, 'update']);
    Route::post('login', [AuthController::class, 'login']);
        Route::post('/change-password', [AuthController::class, 'changePassword'])->middleware('auth:sanctum');  
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('user', [AuthController::class, 'user'])->middleware('auth:sanctum');
Route::apiResource('payment-methods', PaymentMethodController::class);
Route::get('active-payment-methods', [PaymentMethodController::class, 'getActiveMethods']);
Route::apiResource('length-encodings', LengthEncodingController::class);
Route::get('length-encodings/by-detail-type/{detailTypeId}', [LengthEncodingController::class, 'getByDetailType']);
Route::apiResource('item-groups', ItemGroupController::class);
Route::apiResource('items', ItemController::class);
Route::apiResource('employees', EmployeeController::class);
Route::apiResource('expense-types', ExpenseTypeController::class);
Route::apiResource('measurement-encodings', MeasurementEncodingController::class);
Route::post('measurement-encodings/update-order', [MeasurementEncodingController::class,'updateOrder']);
// Embroidery Types Routes
Route::apiResource('embroidery-types', EmbroideryTypeController::class);

 // إنشاء فاتورة تفصيل جديدة
    Route::post('detailInvoice', [DetailInvoiceController::class, 'store']); // بدون سلاش
    
// Accessory Types Routes
Route::apiResource('accessory-types', AccessoryTypeController::class);


Route::prefix('detail-invoices')->group(function () {

    // الحصول على جميع فواتير التفصيل
    Route::get('/', [DetailInvoiceController::class, 'index']);
    

    // الحصول على فاتورة تفصيل معينة
   Route::get('/{detailInvoice}', [DetailInvoiceController::class, 'show'])
     ->where('detailInvoice', '[0-9]+');
    // تحديث فاتورة تفصيل
    Route::put('/{detailInvoice}', [DetailInvoiceController::class, 'update']);
    
    // حذف فاتورة تفصيل (soft delete)
    Route::delete('/{detailInvoice}', [DetailInvoiceController::class, 'destroy']);
    // الحصول على الفواتير حسب حالة الدفع
    Route::get('/payment-status/{status}', [DetailInvoiceController::class, 'getByPaymentStatus']);
    
    // الحصول على الفواتير حسب الحالة
    Route::get('/status/{status}', [DetailInvoiceController::class, 'getByStatus']);
    
    // الحصول على فواتير عميل معين
    Route::get('/customer/{customerId}', [DetailInvoiceController::class, 'getByCustomer']);
    
    // الحصول على الفواتير المحذوفة (soft deleted)
    Route::get('/trashed', [DetailInvoiceController::class, 'getTrashed']);
    
    // استعادة فاتورة محذوفة
    Route::post('/{detailInvoice}/restore', [DetailInvoiceController::class, 'restore']);
          Route::get('/next-invoice-number', [DetailInvoiceController::class, 'getNextInvoiceNumber']);
    // حذف فاتورة نهائياً
    Route::delete('/{detailInvoice}/force-delete', [DetailInvoiceController::class, 'forceDelete']);
  
});
// خارج مجموعة order-items prefix
Route::get('/order-items-next-number', [OrderItemController::class, 'getNextOrderNumber']);
// Order Items Routes
Route::prefix('order-items')->group(function () {
    Route::get('/', [OrderItemController::class, 'index']);
    Route::post('/', [OrderItemController::class, 'store']);
    Route::get('/{orderItem}', [OrderItemController::class, 'show']);
    Route::put('/{orderItem}', [OrderItemController::class, 'update']);
    Route::delete('/{orderItem}', [OrderItemController::class, 'destroy']);
    
    // Custom routes
    Route::get('/by-invoice/{detailInvoiceId}', [OrderItemController::class, 'getByDetailInvoice']);
    Route::get('/by-status/{status}', [OrderItemController::class, 'getByOrderStatus']);
    Route::get('/by-invoice/{detailInvoiceId}/status/{status}', [OrderItemController::class, 'getByInvoiceAndStatus']);
    Route::patch('/{id}/status', [OrderItemController::class, 'updateOrderStatus']);
    Route::get('/status-stats', [OrderItemController::class, 'getOrderStatusStats']);
    
    // Trashed routes
    Route::get('/trashed/list', [OrderItemController::class, 'getTrashed']);
    Route::post('/trashed/{id}/restore', [OrderItemController::class, 'restore']);
    Route::delete('/trashed/{id}/force', [OrderItemController::class, 'forceDelete']);
});

// routes/api.php
 Route::get('order-measurements/search', [OrderMeasurementController::class, 'searchMeasurements']);
// routes لـ OrderMeasurement
Route::apiResource('order-measurements', OrderMeasurementController::class);
Route::get('order-measurements/order-item/{orderItemId}', [OrderMeasurementController::class, 'getByOrderItem']);
Route::get('order-measurements/with-names/{orderItemId}', [OrderMeasurementController::class, 'getMeasurementsWithNames']);
Route::get('order-measurements/active/{orderItemId}', [OrderMeasurementController::class, 'getActiveMeasurements']);
Route::delete('order-measurements/order-item/{orderItemId}', [OrderMeasurementController::class, 'destroyByOrderItem']);
Route::post('order-measurements/import', [OrderMeasurementController::class, 'importFromOrder']);
Route::get('order-measurements/stats', [OrderMeasurementController::class, 'getStats']);
Route::get('order-measurements/order-item/{orderItemId}/exists', [OrderMeasurementController::class, 'checkExists']);

Route::prefix('order-item-images')->group(function () {
    
    // جلب صور عنصر طلب محدد
    Route::get('order-item/{orderItemId}', [OrderItemImageController::class, 'getOrderItemImages']);
    
    // إضافة صورة جديدة
    Route::post('', [OrderItemImageController::class, 'store']);
    
    // تعديل صورة
    Route::put('{id}', [OrderItemImageController::class, 'update']);
    
    // حذف صورة
    Route::delete('{id}', [OrderItemImageController::class, 'destroy']);
});


// routes for order accessories
Route::prefix('order-accessories')->group(function () {
    Route::get('/', [OrderAccessoryController::class, 'index']);
    Route::get('/trashed', [OrderAccessoryController::class, 'getTrashed']);
    Route::get('/order-item/{orderItemId}', [OrderAccessoryController::class, 'getByOrderItem']);
    Route::post('/', [OrderAccessoryController::class, 'store']);
    Route::get('/{orderAccessory}', [OrderAccessoryController::class, 'show']);
    Route::put('/{orderAccessory}', [OrderAccessoryController::class, 'update']);
    Route::delete('/{orderAccessory}', [OrderAccessoryController::class, 'destroy']);
    Route::post('/restore/{id}', [OrderAccessoryController::class, 'restore']);
    Route::delete('/force-delete/{id}', [OrderAccessoryController::class, 'forceDelete']);
});
Route::get('invoice-payments/next-payment-number', [InvoicePaymentController::class, 'getNextPaymentNumber']);
Route::apiResource('invoice-payments', InvoicePaymentController::class);
Route::get('invoice-payments/invoice/{invoiceId}', [InvoicePaymentController::class, 'getByInvoice']);
Route::post('invoice-payments/{invoicePayment}/cancel', [InvoicePaymentController::class, 'cancelPayment']);
Route::get('invoice-payments/stats', [InvoicePaymentController::class, 'getPaymentStats']);
Route::get('invoice-payments/by-date', [InvoicePaymentController::class, 'getPaymentsByDate']);
Route::post('invoice-payments/update-invoice-status/{invoiceId}', [InvoicePaymentController::class, 'updateInvoiceStatus']);
// تحديث حالة الفاتورة
Route::post('invoice-payments/update-invoice-statu
s/{invoiceId}', [InvoicePaymentController::class, 'updateInvoicePaymentStatus']);

// إلغاء دفعة
Route::post('invoice-payments/{paymentId}/cancel', [InvoicePaymentController::class, 'cancelPayment']);

// حذف دفعة
Route::delete('invoice-payments/{paymentId}', [InvoicePaymentController::class, 'destroy']);

Route::prefix('invoices')->group(function () {
    Route::get('{id}', [DetailInvoiceController::class, 'getInvoiceDetails']);
});

Route::get('images', [ImageController::class, 'index']);
// Route::get('images/file/{filename}', [ImageController::class, 'show'])->name('images.show');

Route::get('/uploads/{filename}', [ImageController::class, 'show'])
    ->where('filename', '[^/]+')
    ->name('images.show');

Route::group(['prefix' => 'dashboard'], function () {
    Route::get('stats', [DashboardController::class, 'getDashboardStats']);
    Route::get('notifications', [DashboardController::class, 'getNotifications']);
});